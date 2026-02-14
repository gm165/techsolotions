<?php
session_start();
include('database.php');

// Initialize variables
$limit = $short = $long = $sub = $clas = $med = $chapters = $skol = '';

if(isset($_POST['submit'])){
    $limit = mysqli_real_escape_string($cn, $_POST['mcq']);
    $short = mysqli_real_escape_string($cn, $_POST['short']);
    $long = mysqli_real_escape_string($cn, $_POST['long']);
    $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);        
    $clas = mysqli_real_escape_string($cn, $_POST['clas']);
    $med = mysqli_real_escape_string($cn, $_POST['med']);
    // Handle multiple chapters
    $chapters_array = isset($_POST['chap']) && is_array($_POST['chap']) ? $_POST['chap'] : [];
    $chapters = !empty($chapters_array) ? implode(',', array_map(function($ch) use ($cn) {
        return mysqli_real_escape_string($cn, $ch);
    }, $chapters_array)) : '';
    $skol = mysqli_real_escape_string($cn, $_POST['skol']);
    
    if(empty($sub) || empty($clas) || empty($med) || empty($limit) || empty($short) || empty($long) || empty($chapters) || empty($skol)){
        echo '<script>window.alert("Please fill all fields")</script>';
    } else {
        // Store values in session for the next page
        $_SESSION['paper_settings'] = [
            'mcq' => $limit,
            'short' => $short,
            'long' => $long,
            'sub_name' => $sub,
            'clas' => $clas,
            'med' => $med,
            'chapters' => $chapters_array,
            'skol' => $skol
        ];
        
        // Redirect to paper generation page
        echo '<script>window.location.href = "paper.php";</script>';
        exit();
    }
}

// Fetch data for dropdowns
$subjects = mysqli_query($cn, "SELECT * FROM tbl_subject");
$classes = mysqli_query($cn, "SELECT * FROM tbl_classes");
$chapters = mysqli_query($cn, "SELECT * FROM tbl_chapter");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Setting System - Eden Academy</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #2e59d9;
            --accent-color: #36b9cc;
            --light-bg: #f8f9fc;
            --dark-text: #5a5c69;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            color: var(--dark-text);
            margin: 0;
            padding: 0;
        }
        
        .main-container {
            margin-top: 30px;
            padding-bottom: 30px;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease;
            margin-bottom: 25px;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .question-counter {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .counter-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .counter-input {
            flex: 1;
        }
        
        .institute-header {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .main-container {
                margin-top: 20px;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .question-counter {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .counter-icon {
                margin-bottom: 10px;
            }
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 30px;
        }
        
        .required-field::after {
            content: " *";
            color: #e74a3b;
        }
        
        .multiple-chapters-container {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 12px;
            background-color: #fff;
            max-height: 250px;
            overflow-y: auto;
        }
        
        .chapter-checkbox {
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .chapter-checkbox:last-child {
            border-bottom: none;
        }
        
        .chapter-checkbox input[type="checkbox"] {
            margin-right: 10px;
            cursor: pointer;
        }
        
        .chapter-checkbox label {
            margin: 0;
            cursor: pointer;
            flex: 1;
        }
        
        .chapter-checkbox input[type="checkbox"]:checked {
            accent-color: var(--primary-color);
        }
        
        .selected-chapters {
            margin-top: 10px;
            padding: 10px;
            background-color: #e7f3ff;
            border-radius: 6px;
            display: none;
        }
        
        .selected-chapters.show {
            display: block;
        }
        
        .selected-chapters-list {
            margin: 5px 0 0 0;
            padding-left: 20px;
        }
        
        .selected-chapters-list li {
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="container main-container">
        <div class="page-header">
            <h1 class="text-center mb-0"><i class="fas fa-file-alt me-2"></i>Paper Setting System</h1>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Configure Your Paper</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <!-- Institute Information -->
                            <div class="institute-header">
                                <h5><i class="fas fa-school me-2"></i>Institute Information</h5>
                                <div class="mb-3">
                                    <label class="form-label required-field">Institute Name</label>
                                    <input type="text" class="form-control" name="skol" placeholder="Enter institute name" value="<?php echo htmlspecialchars($skol); ?>" required>
                                </div>
                            </div>
                            
                            <!-- Paper Details -->
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Paper Details</h5>
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label required-field">Subject</label>
                                    <select name="sub_name" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        <?php
                                        if($subjects && mysqli_num_rows($subjects) > 0) {
                                            while($row = mysqli_fetch_array($subjects)) {
                                                $selected = ($sub == $row[1]) ? 'selected' : '';
                                                echo "<option value='{$row[1]}' $selected>{$row[1]}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required-field">Medium</label>
                                    <select name="med" class="form-select" required>
                                        <option value="">Select Medium</option>
                                        <option value="Urdu" <?php echo ($med == 'Urdu') ? 'selected' : ''; ?>>Urdu</option>
                                        <option value="English" <?php echo ($med == 'English') ? 'selected' : ''; ?>>English</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required-field">Class</label>
                                    <select name="clas" class="form-select" required>
                                        <option value="">Select Class</option>
                                        <?php
                                        if($classes && mysqli_num_rows($classes) > 0) {
                                            while($row = mysqli_fetch_array($classes)) {
                                                $selected = ($clas == $row[1]) ? 'selected' : '';
                                                echo "<option value='{$row[1]}' $selected>{$row[1]}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label required-field">Chapters</label>
                                    <div class="multiple-chapters-container" id="chaptersContainer">
                                        <?php
                                        $chapters_list = mysqli_query($cn, "SELECT * FROM tbl_chapter");
                                        if($chapters_list && mysqli_num_rows($chapters_list) > 0) {
                                            while($row = mysqli_fetch_array($chapters_list)) {
                                                $chapter_name = $row[2];
                                                echo "<div class='chapter-checkbox'>
                                                    <input type='checkbox' id='chap_{$chapter_name}' name='chap[]' value='{$chapter_name}' class='chapter-select'>
                                                    <label for='chap_{$chapter_name}'>{$chapter_name}</label>
                                                </div>";
                                            }
                                        }
                                        ?>
                                    </div>
                                    <div class="selected-chapters" id="selectedChapters">
                                        <small><strong><i class="fas fa-check-circle me-1"></i>Selected Chapters:</strong></small>
                                        <ul class="selected-chapters-list" id="selectedList"></ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>Select one or more chapters for your paper
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Question Counters -->
                            <h5 class="mb-3"><i class="fas fa-question-circle me-2"></i>Question Distribution</h5>
                            
                            <div class="question-counter">
                                <div class="counter-icon">
                                    <i class="fas fa-check-square"></i>
                                </div>
                                <div class="counter-input">
                                    <label class="form-label required-field">Number of MCQ Questions</label>
                                    <input type="number" class="form-control" name="mcq" min="1" value="<?php echo htmlspecialchars($limit); ?>" required>
                                </div>
                            </div>
                            
                            <div class="question-counter">
                                <div class="counter-icon">
                                    <i class="fas fa-align-left"></i>
                                </div>
                                <div class="counter-input">
                                    <label class="form-label required-field">Number of Short Questions</label>
                                    <input type="number" class="form-control" name="short" min="1" value="<?php echo htmlspecialchars($short); ?>" required>
                                </div>
                            </div>
                            
                            <div class="question-counter">
                                <div class="counter-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="counter-input">
                                    <label class="form-label required-field">Number of Long Questions</label>
                                    <input type="number" class="form-control" name="long" min="1" value="<?php echo htmlspecialchars($long); ?>" required>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <button type="reset" class="btn btn-outline-secondary me-md-2">Reset</button>
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Generate Paper
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div class="container">
            <p class="mb-0">Designed By: GM MUHGAL | Contact: +92 333 6283082 | Email: gm.it165@gmail.com</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Handle multiple chapter selection
        const chapterCheckboxes = document.querySelectorAll('.chapter-select');
        const selectedChaptersDiv = document.getElementById('selectedChapters');
        const selectedList = document.getElementById('selectedList');
        
        function updateSelectedChapters() {
            const selected = Array.from(chapterCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
            
            if (selected.length > 0) {
                selectedList.innerHTML = selected.map(ch => '<li>' + ch + '</li>').join('');
                selectedChaptersDiv.classList.add('show');
            } else {
                selectedChaptersDiv.classList.remove('show');
            }
        }
        
        chapterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedChapters);
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            const selectedChapters = Array.from(chapterCheckboxes).filter(cb => cb.checked);
            
            // Check if at least one chapter is selected
            if (selectedChapters.length === 0) {
                alert('Please select at least one chapter');
                e.preventDefault();
                return;
            }
            
            // Check other required fields
            const requiredFields = this.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill all required fields');
            }
        });
    </script>
</body>
</html>