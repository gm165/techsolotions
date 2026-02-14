<?php
session_start();
include('database.php');

// Handle saving of edited questions (from the print/edit UI)
if (isset($_POST['save_edits'])) {
    $edited = [];
    if (isset($_POST['edit_text']) && is_array($_POST['edit_text'])) {
        foreach ($_POST['edit_text'] as $type => $items) {
            foreach ($items as $id => $fields) {
                foreach ($fields as $k => $v) {
                    // sanitize lightly for display; session will hold plain text
                    $edited[$type][$id][$k] = trim(strip_tags($v));
                }
            }
        }
    }
    // Save edited questions in session to be used when rendering/printing
    $_SESSION['edited_questions'] = $edited;
    // fall through to rendering the page with edits applied
}

// Initialize variables with default values
$limit = $short = $long = $sub = $clas = $med = $chapters_array = $institute = '';
$result = $result2 = $result3 = null;
$qn = $sq = $lq = 0;

// Check if form was submitted or if we have session data
if(isset($_POST['submit'])) {
    // Get the form data
    $limit = mysqli_real_escape_string($cn, $_POST['mcq']);
    $short = mysqli_real_escape_string($cn, $_POST['short']);
    $long = mysqli_real_escape_string($cn, $_POST['long']);
    $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);
    $clas = mysqli_real_escape_string($cn, $_POST['clas']);
    $med = mysqli_real_escape_string($cn, $_POST['med']);
    
    // Handle chapters - can be array from test_setter or comma-separated string from regenerate form
    if (isset($_POST['chap']) && is_array($_POST['chap'])) {
        $chapters_array = $_POST['chap'];
    } elseif (isset($_POST['chapters']) && !empty($_POST['chapters'])) {
        $chapters_array = array_map('trim', explode(',', $_POST['chapters']));
    } else {
        $chapters_array = [];
    }
    
    $institute = mysqli_real_escape_string($cn, $_POST['skol']);
    
    // Store in session for potential reuse
    $_SESSION['paper_data'] = [
        'limit' => $limit,
        'short' => $short,
        'long' => $long,
        'sub' => $sub,
        'clas' => $clas,
        'med' => $med,
        'chapters' => $chapters_array,
        'institute' => $institute
    ];
    
    // Redirect to the paper display page
    header("Location: paper.php");
    exit();  // Make sure to stop further script execution
} elseif (isset($_SESSION['paper_settings'])) {
    // Use session data if available
    $paper_data = $_SESSION['paper_settings'];
    $limit = $paper_data['mcq'];
    $short = $paper_data['short'];
    $long = $paper_data['long'];
    $sub = $paper_data['sub_name'];
    $clas = $paper_data['clas'];
    $med = $paper_data['med'];
    $chapters_array = isset($paper_data['chapters']) ? (is_array($paper_data['chapters']) ? $paper_data['chapters'] : [$paper_data['chapters']]) : [];
    $institute = $paper_data['skol'];
    
    // Build chapter filter for queries
    if (!empty($chapters_array)) {
        $chapter_list = implode("','", array_map(function($ch) use ($cn) {
            return mysqli_real_escape_string($cn, $ch);
        }, $chapters_array));
        $chapter_filter = "chapter IN ('$chapter_list')";
        $chapter_filter_long = "chap_no IN ('$chapter_list')";
    } else {
        $chapter_filter = "1=0";
        $chapter_filter_long = "1=0";
    }
    
    // Re-run the queries with session data if available
    $sql1 = "SELECT * FROM mcq_ques where sub_name='$sub' and class='$clas' and $chapter_filter ORDER BY RAND() limit $limit";
    $result = mysqli_query($cn, $sql1);
    
    $sql2 = "SELECT * FROM long_quz where clas='$clas' and $chapter_filter_long ORDER BY RAND() limit $short";
    $result2 = mysqli_query($cn, $sql2);
    
    $sql3 = "SELECT * FROM long_quz where clas='$clas' and $chapter_filter_long ORDER BY RAND() limit $long";
    $result3 = mysqli_query($cn, $sql3);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generated Paper - <?php echo htmlspecialchars($sub); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Jameel Noori Nastaliq Font -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #7f8c8d;
            --light-bg: #f9f9f9;
            --dark-text: #2c3e50;
            --border-color: #bdc3c7;
        }
        
        body {
            font-family: 'Noto Serif', serif;
            color: var(--dark-text);
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            line-height: 1.6;
        }
        
        /* Urdu Font Classes */
        .urdu-text {
            font-family: 'Noto Nastaliq Urdu', serif;
            font-size: 18px;
            line-height: 1.8;
            direction: rtl;
            text-align: right;
        }
        
        .institute-name-urdu {
            font-family: 'Noto Nastaliq Urdu', serif;
            font-size: 24px;
            line-height: 1.8;
            direction: rtl;
            text-align: center;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .question-text-urdu {
            font-family: 'Noto Nastaliq Urdu', serif;
            font-size: 16px;
            line-height: 1.8;
            direction: rtl;
            text-align: right;
            display: inline-block;
            width: 100%;
        }
        
        .option-text-urdu {
            font-family: 'Noto Nastaliq Urdu', serif;
            font-size: 14px;
            line-height: 1.6;
            direction: rtl;
            text-align: right;
        }
        
        @media print {
            body {
                padding: 0;
                background-color: white;
            }
            
            .no-print {
                display: none !important;
            }
            
            .container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .question-paper {
                box-shadow: none !important;
                border: none !important;
                padding: 15px !important;
            }
            
            .urdu-text {
                font-size: 16px;
            }
            
            .institute-name-urdu {
                font-size: 22px;
            }
            
            .question-text-urdu {
                font-size: 15px;
            }
        }
        
        .question-paper {
            background-color: white;
            padding: 40px;
            margin: 20px auto;
            width: 21cm;
            min-height: 29.7cm;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            direction: rtl;
            text-align: right;
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
            direction: rtl;
        }
        
        .institute-name {
            font-family: 'Noto Serif', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .paper-title {
            font-size: 18px;
            font-weight: 600;
            margin: 10px 0;
            color: var(--secondary-color);
        }
        
        .paper-details {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 15px 0;
            font-family: 'Roboto', sans-serif;
            direction: rtl;
        }
        
        .detail-item {
            background-color: #f0f3f5;
            padding: 5px 12px;
            border-radius: 3px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #e4e7ea;
            direction: rtl;
            text-align: right;
        }
        
        .section-title {
            background-color: #f0f3f5;
            color: var(--primary-color);
            padding: 8px 15px;
            border-left: 4px solid var(--primary-color);
            margin: 25px 0 15px 0;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Roboto', sans-serif;
        }
        
        .section-title-urdu {
            background-color: #f0f3f5;
            color: var(--primary-color);
            padding: 8px 15px;
            border-right: 4px solid var(--primary-color);
            border-left: none;
            margin: 25px 0 15px 0;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Noto Nastaliq Urdu', serif;
            direction: rtl;
            text-align: right;
        }
        
        .instructions {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #2c3e50;
            font-size: 14px;
        }
        
        .instructions-urdu {
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            border-right: 4px solid #2c3e50;
            border-left: none;
            font-size: 14px;
            direction: rtl;
            text-align: right;
            font-family: 'Noto Nastaliq Urdu', serif;
        }
        
        .instructions h5 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 600;
        }
        
        .instructions-urdu h5 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Noto Nastaliq Urdu', serif;
            direction: rtl;
            text-align: right;
        }
        
        .instructions ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        
        .instructions-urdu ul {
            margin-bottom: 0;
            padding-right: 20px;
            padding-left: 0;
            direction: rtl;
            text-align: right;
        }
        
        .instructions li {
            margin-bottom: 5px;
        }
        
        .instructions-urdu li {
            margin-bottom: 5px;
            direction: rtl;
            text-align: right;
        }
        
        .question-container {
            margin-bottom: 20px;
            padding: 10px 0;
            page-break-inside: avoid;
        }
        
        .question-container-urdu {
            margin-bottom: 20px;
            padding: 10px 0;
            page-break-inside: avoid;
            direction: rtl;
            text-align: right;
        }
        
        .question-number {
            font-weight: 600;
            color: var(--primary-color);
            margin-right: 5px;
            min-width: 30px;
            display: inline-block;
        }
        
        .question-number-urdu {
            font-weight: 600;
            color: var(--primary-color);
            margin-left: 5px;
            margin-right: 0;
            min-width: 30px;
            display: inline-block;
            font-family: 'Noto Nastaliq Urdu', serif;
            direction: rtl;
        }
        
        .question-text {
            display: inline;
        }
        
        .mcq-options {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 10px 0 0 30px;
            font-family: 'Roboto', sans-serif;
        }
        
        .mcq-options-urdu {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 10px 30px 0 0;
            font-family: 'Noto Nastaliq Urdu', serif;
            direction: rtl;
            justify-content: flex-end;
        }
        
        .option {
            display: flex;
            align-items: flex-start;
            white-space: nowrap;
        }
        
        .option-urdu {
            display: flex;
            align-items: flex-start;
            white-space: nowrap;
            direction: rtl;
        }
        
        .option-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-right: 5px;
        }
        
        .option-label-urdu {
            font-weight: 600;
            color: var(--primary-color);
            margin-left: 5px;
            margin-right: 0;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 14px;
            border-top: 1px solid var(--border-color);
            direction: rtl;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 30px auto;
            width: 21cm;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dddfeb;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .marks-info {
            font-size: 12px;
            color: var(--accent-color);
            margin-top: 5px;
            font-style: italic;
        }
        
        .alert {
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 4px;
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #f5c6cb;
        }

        .alert-urdu {
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 4px;
            background-color: #f8d7da;
            color: #721c24;
            border-right: 4px solid #f5c6cb;
            border-left: none;
            direction: rtl;
            text-align: right;
            font-family: 'Noto Nastaliq Urdu', serif;
        }

        /* Edit mode fields - hidden by default */
        .edit-area {
            display: none;
            width: 100%;
            min-height: 44px;
            padding: 6px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            margin-top: 6px;
            font-family: inherit;
            font-size: 14px;
            direction: rtl;
            text-align: right;
        }

        .display-text { display: inline; }
    </style>
</head>
<body>
    <div class="container">
        <form method="post" id="paperForm">
            <!-- Hidden fields for regenerate/save actions -->
            <input type="hidden" name="mcq" value="<?php echo htmlspecialchars($limit); ?>">
            <input type="hidden" name="short" value="<?php echo htmlspecialchars($short); ?>">
            <input type="hidden" name="long" value="<?php echo htmlspecialchars($long); ?>">
            <input type="hidden" name="sub_name" value="<?php echo htmlspecialchars($sub); ?>">
            <input type="hidden" name="clas" value="<?php echo htmlspecialchars($clas); ?>">
            <input type="hidden" name="med" value="<?php echo htmlspecialchars($med); ?>">
            <input type="hidden" name="chapters" value="<?php echo htmlspecialchars(!empty($chapters_array) ? implode(',', $chapters_array) : ''); ?>">
            <input type="hidden" name="skol" value="<?php echo htmlspecialchars($institute); ?>">
        <?php if(empty($sub)): ?>
        <!-- Empty state when no paper has been generated -->
        <div class="question-paper">
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h3>No Paper Generated</h3>
                <p>Please go to the paper settings page to generate a question paper.</p>
                <a href="test_setter.php" class="btn btn-primary mt-3">
                    <i class="fas fa-cog me-1"></i> Go to Settings
                </a>
            </div>
        </div>
        <?php else: ?>
        <!-- Question Paper -->
        <div class="question-paper">
            <!-- Header Section -->
            <div class="header-section">
                <!-- Urdu Institute Name -->
                <div class="institute-name-urdu" style="font-family: 'Jameel Noori Nastaleeq', 'Nastaleeq', serif;
    direction: rtl; text-align: center;"><?php echo htmlspecialchars($institute); ?></div>
                
                <div class="paper-details">
                    <div class="detail-item">
                        <i class="fas fa-book me-1"></i> Subject: <?php echo htmlspecialchars($sub); ?>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-graduation-cap me-1"></i> Class: <?php echo htmlspecialchars($clas); ?>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-language me-1"></i> Medium: <?php echo htmlspecialchars($med); ?>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-list-ol me-1"></i> Chapters: <?php echo htmlspecialchars(!empty($chapters_array) ? implode(', ', $chapters_array) : 'N/A'); ?>
                    </div>
                </div>
            </div>
            
            <!-- Instructions in Urdu -->
            <div class="instructions-urdu">
                <ul class="mb-0">
                    <li>نام طالب علم: ______________________________________________رول نمبر_________________سیکشن: __________</li>
                </ul>
            </div>
            
            <!-- MCQ Questions Section -->
<?php if($result && mysqli_num_rows($result) > 0): ?>
<div class="section-title-urdu">
    <i class="fas fa-check-square me-2"></i>حصہ اول: کثیر الانتخابی سوالات (ایک نمبر فی سوال)
</div>

<?php 
$qn = 0;
while($row = mysqli_fetch_array($result)): 
    $qn++;
    $isUrdu = preg_match('/[اأ-ي]/', $row[5]);
    $qid = isset($row[0]) ? $row[0] : $qn; // fallback id
    // use edited value if present in session
    $edited = isset($_SESSION['edited_questions']['mcq'][$qid]) ? $_SESSION['edited_questions']['mcq'][$qid] : [];
    $qtext = isset($edited['q']) && $edited['q'] !== '' ? $edited['q'] : $row[5];
    $optA = isset($edited['a']) && $edited['a'] !== '' ? $edited['a'] : $row[6];
    $optB = isset($edited['b']) && $edited['b'] !== '' ? $edited['b'] : $row[7];
    $optC = isset($edited['c']) && $edited['c'] !== '' ? $edited['c'] : $row[8];
    $optD = isset($edited['d']) && $edited['d'] !== '' ? $edited['d'] : $row[9];
?>
<div style="margin:0; padding:0;">  <!-- removed extra margin/padding -->

    <!-- Question Line -->
    <div style="
        display:flex; 
        align-items:center; 
        flex-wrap:wrap; 
        direction:<?= $isUrdu ? 'rtl' : 'ltr'; ?>; 
        font-family:<?= $isUrdu ? "'Jameel Noori Nastaleeq','Nastaleeq',serif" : "inherit"; ?>;
        margin:0; 
        padding:0;">
        
        <span style="font-weight:bold; margin:0 5px 0 0;">
            Q<?= $qn ?>.
        </span>

        <span class="display-text" style="font-weight:bold; margin:0;">
            <?= htmlspecialchars($qtext); ?>
        </span>
        <textarea class="edit-area" name="edit_text[mcq][<?= $qid ?>][q]"><?= htmlspecialchars($qtext); ?></textarea>
    </div>

    <?php if($isUrdu): ?>
    <!-- MCQ Options Table -->
    <table style="
        width:100%;
        font-family:'Jameel Noori Nastaleeq','Nastaleeq',serif;
        direction:rtl; 
        text-align:right; 
        margin:2px 0 0 0 !important; 
        padding:0;
        border-collapse:collapse;">  <!-- removes all extra space -->

        <tr style="margin:0; padding:0; border:1px solid;">
            <td style="padding:0;">
                <div style="width:26px; height:26px; border:1px solid #000; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:bold; font-size:13px;">A</div>
            </td>
                <td style="padding:1px;">
                    <span class="display-text"><?= htmlspecialchars($optA); ?></span>
                    <textarea class="edit-area" name="edit_text[mcq][<?= $qid ?>][a]"><?= htmlspecialchars($optA); ?></textarea>
                </td>

            <td style="padding:0;">
                <div style="width:26px; height:26px; border:1px solid #000; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:bold; font-size:13px;">B</div>
            </td>
            <td style="padding:1px;">
                <span class="display-text"><?= htmlspecialchars($optB); ?></span>
                <textarea class="edit-area" name="edit_text[mcq][<?= $qid ?>][b]"><?= htmlspecialchars($optB); ?></textarea>
            </td>

            <td style="padding:0;">
                <div style="width:26px; height:26px; border:1px solid #000; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:bold; font-size:13px;">C</div>
            </td>
            <td style="padding:1px;">
                <span class="display-text"><?= htmlspecialchars($optC); ?></span>
                <textarea class="edit-area" name="edit_text[mcq][<?= $qid ?>][c]"><?= htmlspecialchars($optC); ?></textarea>
            </td>

            <td style="padding:0;">
                <div style="width:26px; height:26px; border:1px solid #000; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:bold; font-size:13px;">D</div>
            </td>
            <td style="padding:1px;">
                <span class="display-text"><?= htmlspecialchars($optD); ?></span>
                <textarea class="edit-area" name="edit_text[mcq][<?= $qid ?>][d]"><?= htmlspecialchars($optD); ?></textarea>
            </td>
        </tr>
    </table>
    <?php endif; ?>

</div>
<?php endwhile; ?>

<?php else: ?>
<div class="alert-urdu">
    <i class="fas fa-exclamation-triangle me-2"></i>منتخب کردہ معیار کے مطابق کوئی کثیر الانتخابی سوالات دستیاب نہیں ہیں۔
</div>
<?php endif; ?>

            
            <!-- Short Questions Section -->
<?php if($result2 && mysqli_num_rows($result2) > 0): ?>
<div class="section-title-urdu" style="text-align:right;">
    <i class="fas fa-align-left me-2"></i>حصہ دوم: مختصر جوابات والے سوالات (دو نمبر فی سوال)
</div>

<?php 
$sq = 0;
$questions = [];
while($row = mysqli_fetch_array($result2)){ 
    $sq++;
    $sid = isset($row[0]) ? $row[0] : $sq;
    $editedShort = isset($_SESSION['edited_questions']['short'][$sid]) ? $_SESSION['edited_questions']['short'][$sid] : [];
    $stext = isset($editedShort['q']) && $editedShort['q'] !== '' ? $editedShort['q'] : $row[5];
    $questions[] = [
        'id' => $sid,
        'text' => htmlspecialchars($stext),
        'isUrdu' => preg_match('/[اأ-ي]/', $stext)
    ];
}

// Display questions in 2 per row, right-aligned
$total = count($questions);
for($i = 0; $i < $total; $i += 2):
?>
<table style="width:100%; margin:0 0 5px 0; border-collapse: collapse; direction:rtl; text-align:right;">
<tr>
    <!-- First Question -->
    <td style="width:50%; padding:2px; vertical-align: top;">
        <span style="font-weight:bold; font-family:'Jameel Noori Nastaleeq',serif;">
            Q<?= $i + 1 ?>: <span class="display-text"><?= $questions[$i]['text'] ?></span>
        </span>
        <textarea class="edit-area" name="edit_text[short][<?= $questions[$i]['id'] ?>][q]"><?= $questions[$i]['text'] ?></textarea>
    </td>

    <!-- Second Question if exists -->
    <?php if(isset($questions[$i+1])): ?>
    <td style="width:50%; padding:2px; vertical-align: top;">
        <span style="font-weight:bold; font-family:'Jameel Noori Nastaleeq',serif;">
            Q<?= $i + 2 ?>: <span class="display-text"><?= $questions[$i+1]['text'] ?></span>
        </span>
        <textarea class="edit-area" name="edit_text[short][<?= $questions[$i+1]['id'] ?>][q]"><?= $questions[$i+1]['text'] ?></textarea>
    </td>
    <?php else: ?>
    <td style="width:50%; padding:2px;"></td>
    <?php endif; ?>
</tr>
</table>
<?php endfor; ?>

<?php else: ?>
<div class="alert-urdu">
    <i class="fas fa-exclamation-triangle me-2"></i>منتخب کردہ معیار کے مطابق کوئی مختصر سوالات دستیاب نہیں ہیں۔
</div>
<div class="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>No short questions available for the selected criteria.
</div>
<?php endif; ?>

            
            <!-- Long Questions Section -->
            <?php if($result3 && mysqli_num_rows($result3) > 0): ?>
            <div class="section-title-urdu">
                <i class="fas fa-align-left me-2"></i>حصہ سوئم: وضاحتی جوابات والے سوالات (چار نمبر فی سوال)
            </div>
            
            <?php 
            $lq = 0;
            while($row = mysqli_fetch_array($result3)): 
                $lq++;
                $isUrdu = preg_match('/[اأ-ي]/', $row[5]);
                $lid = isset($row[0]) ? $row[0] : $lq;
                $editedLong = isset($_SESSION['edited_questions']['long'][$lid]) ? $_SESSION['edited_questions']['long'][$lid] : [];
                $ltext = isset($editedLong['q']) && $editedLong['q'] !== '' ? $editedLong['q'] : $row[5];
            ?>
            <div class="<?php echo $isUrdu ? 'question-container-urdu' : 'question-container'; ?>">
                <div>
                    <span class="<?php echo $isUrdu ? 'question-number-urdu' : 'question-number'; ?>">Q<?php echo $qn + $sq + $lq; ?>.</span>
                    <span class="<?php echo $isUrdu ? 'question-text-urdu' : 'question-text'; ?> display-text"><?php echo htmlspecialchars($ltext); ?></span>
                    <textarea class="edit-area" name="edit_text[long][<?= $lid ?>][q]"><?php echo htmlspecialchars($ltext); ?></textarea>
                </div>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <div class="alert-urdu">
                <i class="fas fa-exclamation-triangle me-2"></i>منتخب کردہ معیار کے مطابق کوئی تفصیلی سوالات دستیاب نہیں ہیں۔
            </div>
            <div class="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>No long questions available for the selected criteria.
            </div>
            <?php endif; ?>
            
            
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons no-print">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print me-1"></i> Print Paper
            </button>
            <a href="test_setter.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Settings
            </a>
            <button type="button" id="toggleEdit" class="btn btn-outline-warning">
                <i class="fas fa-edit me-1"></i> Edit Questions
            </button>
            <button type="submit" name="save_edits" class="btn btn-success">
                <i class="fas fa-save me-1"></i> Save Edits
            </button>
            <button type="submit" name="submit" class="btn btn-outline-secondary">
                <i class="fas fa-sync me-1"></i> Regenerate
            </button>
        </form>
        </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle edit mode: show/hide edit fields
        (function(){
            const toggleBtn = document.getElementById('toggleEdit');
            if (!toggleBtn) return;
            let editMode = false;
            toggleBtn.addEventListener('click', function(){
                editMode = !editMode;
                document.querySelectorAll('.edit-area').forEach(el => {
                    el.style.display = editMode ? 'block' : 'none';
                });
                document.querySelectorAll('.display-text').forEach(el => {
                    el.style.display = editMode ? 'none' : 'inline';
                });
                toggleBtn.innerHTML = editMode ? '<i class="fas fa-times me-1"></i> Cancel Edit' : '<i class="fas fa-edit me-1"></i> Edit Questions';
            });
        })();
    </script>
</body>
</html>