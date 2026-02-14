<?php
include('database.php');

// Handle form submission
if(isset($_POST['save'])){
    $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);
    $class = mysqli_real_escape_string($cn, $_POST['clas']);
    $med = mysqli_real_escape_string($cn, $_POST['med']);
    $chap = mysqli_real_escape_string($cn, $_POST['chap']);
    
    if(isset($_POST['questions']) && is_array($_POST['questions'])){
        $errors = [];
        foreach($_POST['questions'] as $index => $question){
            $q_en = mysqli_real_escape_string($cn, $question['ques_en']);
            $q_ur = mysqli_real_escape_string($cn, $question['ques_ur']);
            
            if(empty($sub) || empty($class) || empty($med) || empty($chap) || empty($q_en) || empty($q_ur)){
                $errors[] = "All fields are required for question #" . ($index + 1);
                continue;
            }
            
                $sql = "INSERT INTO long_quz (sub_name, clas, chap_no, q_eng, q_urd) 
                    VALUES ('$sub','$class','$chap','$q_en','$q_ur')";
            $run = mysqli_query($cn, $sql);
            if(!$run){
                $errors[] = "Error saving question #" . ($index + 1) . ": " . mysqli_error($cn);
            }
        }

        if(empty($errors)){
            echo '<script>alert("All questions successfully added.");window.location.href="long.php";</script>';
        } else {
            echo '<script>alert("'.implode("\\n",$errors).'");</script>';
        }
    } else {
        echo '<script>alert("No questions to save.");</script>';
    }
}

// Handle file upload (CSV or TXT) for long questions
if (isset($_POST['upload'])) {
    if (!isset($_FILES['upload_file']) || $_FILES['upload_file']['error'] !== UPLOAD_ERR_OK) {
        echo '<script>alert("File upload failed. Please try again.");</script>';
    } else {
        $file = $_FILES['upload_file']['tmp_name'];

        $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);
        $class = mysqli_real_escape_string($cn, $_POST['clas']);
        $med = mysqli_real_escape_string($cn, $_POST['med']);
        $chap = mysqli_real_escape_string($cn, $_POST['chap']);

        if(empty($sub) || empty($class) || empty($med) || empty($chap)){
            echo '<script>alert("Please select Subject, Class, Medium and Chapter before uploading");</script>';
        } else {
            $inserted = 0; $skipped = 0;
            if (($handle = fopen($file, 'r')) !== false) {
                $first = true;
                while (($data = fgetcsv($handle, 0, ',')) !== false) {
                    if (count($data) == 0) continue;
                    // detect header row
                    if ($first) {
                        $first = false;
                        $hdr = array_map('strtolower', $data);
                        if (in_array('q_eng', $hdr) || in_array('q_urd', $hdr) || in_array('english', $hdr) || in_array('urdu', $hdr) || in_array('question_en', $hdr) ) {
                            continue; // skip header
                        }
                    }

                    // Support: two columns (english, urdu) or one column
                    $q_en = isset($data[0]) ? trim($data[0]) : '';
                    $q_ur = isset($data[1]) ? trim($data[1]) : '';

                    if ($q_en === '' && $q_ur === '') { $skipped++; continue; }

                    // If only one column present, attribute to med
                    if ($q_ur === '' && $q_en !== '' && strtolower($med) == 'urdu') {
                        $q_ur = $q_en; $q_en = '';
                    }
                    if ($q_en === '' && $q_ur !== '' && strtolower($med) == 'english') {
                        $q_en = $q_ur; $q_ur = '';
                    }

                    $q_en_db = mysqli_real_escape_string($cn, $q_en);
                    $q_ur_db = mysqli_real_escape_string($cn, $q_ur);

                        $sql = "INSERT INTO long_quz (sub_name, clas, chap_no, q_eng, q_urd) 
                            VALUES ('$sub','$class','$chap','$q_en_db','$q_ur_db')";
                    $run = mysqli_query($cn, $sql);
                    if ($run) $inserted++; else $skipped++;
                }
                fclose($handle);
            }

            echo "<script>alert('Upload finished. Inserted: {$inserted}; Skipped: {$skipped}');window.location.href='long.php';</script>";
            exit();
        }
    }
}

// Fetch data for dropdowns
$subjects = mysqli_query($cn, "SELECT * FROM tbl_subject");
$classes = mysqli_query($cn, "SELECT * FROM tbl_classes");
$chapters = mysqli_query($cn, "SELECT * FROM tbl_chapter");
$long_questions = mysqli_query($cn, "SELECT * FROM long_quz ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Long Question Entry - Eden Academy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
:root {
    --primary-color: #4e73df;
    --secondary-color: #2e59d9;
    --light-bg: #f8f9fc;
    --dark-text: #5a5c69;
    --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
body {background-color: var(--light-bg); font-family: 'Poppins', sans-serif; color: var(--dark-text);}
.main-container {margin-top: 30px; padding-bottom: 30px;}
.page-header {background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color:white; padding:25px; border-radius:12px; margin-bottom:30px; box-shadow:var(--card-shadow);}
.card {border:none; border-radius:12px; box-shadow:var(--card-shadow); margin-bottom:25px; transition:0.3s;}
.card:hover {transform: translateY(-5px);}
.card-header {background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color:white; border-radius:12px 12px 0 0 !important; padding:15px 20px;}
.form-control:focus, .form-select:focus {border-color: var(--primary-color); box-shadow:0 0 0 0.25rem rgba(78,115,223,0.25);}
.btn-primary {background-color: var(--primary-color); border:none;}
.btn-primary:hover {background-color: var(--secondary-color);}
.btn-outline-primary {color: var(--primary-color); border-color: var(--primary-color);}
.btn-outline-primary:hover {background-color: var(--primary-color); color:white;}
.table th {background-color: var(--primary-color); color:white;}
.urdu-text {font-family:'Jameel Noori Nastaleeq','Urdu Typesetting','Noto Nastaliq Urdu',serif; direction:rtl; text-align:right;}
.footer {background-color: var(--primary-color); color:white; padding:15px; text-align:center; margin-top:30px;}
.question-card {margin-bottom:20px; border-left:4px solid #1cc88a; padding:15px; border-radius:8px; background-color:#f8f9fc;}
.remove-btn {float:right;}
</style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container main-container">
    <div class="page-header text-center">
        <h1><i class="fas fa-file-alt me-2"></i>Long Question Entry</h1>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header"><h5><i class="fas fa-plus-circle me-2"></i>Add Questions</h5></div>
                <div class="card-body">
                    <form method="post" action="" id="questionsForm" enctype="multipart/form-data">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label>Subject</label>
                                <select name="sub_name" class="form-select" required>
                                    <option value="">Select Subject</option>
                                    <?php while($row = mysqli_fetch_array($subjects)) echo "<option value='{$row[1]}'>{$row[1]}</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Class</label>
                                <select name="clas" class="form-select" required>
                                    <option value="">Select Class</option>
                                    <?php while($row = mysqli_fetch_array($classes)) echo "<option value='{$row[1]}'>{$row[1]}</option>"; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Chapter</label>
                                <select name="chap" class="form-select" required>
                                    <option value="">Select Chapter</option>
                                    <?php while($row = mysqli_fetch_array($chapters)) echo "<option value='{$row[2]}'>{$row[2]}</option>"; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label>Medium</label>
                                <select name="med" class="form-select">
                                    <option value="Urdu" selected>Urdu</option>
                                    <option value="English">English</option>
                                </select>
                            </div>
                        </div>

                        <div id="questionsContainer">
                            <div class="question-card">
                                <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeQuestion(this)"><i class="fas fa-times"></i></button>
                                <label>English Question</label>
                                <textarea name="questions[0][ques_en]" class="form-control mb-2" rows="2" placeholder="Enter English question" required></textarea>
                                <label>Urdu Question</label>
                                <textarea name="questions[0][ques_ur]" class="form-control urdu-text" rows="2" placeholder="سوال اردو میں درج کریں" required></textarea>
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-primary mb-3" id="addQuestionBtn"><i class="fas fa-plus"></i> Add More Question</button>

                        <hr>
                        <div class="mb-4">
                            <label class="form-label">Or upload questions from file (CSV / TXT)</label>
                            <input type="file" name="upload_file" class="form-control" accept=".csv,.txt">
                            <div class="form-text">CSV: first column = English question, second column = Urdu question (optional). TXT: one question per line.</div>
                            <div class="mt-2">
                                <button type="submit" name="upload" class="btn btn-secondary" formnovalidate>Upload File</button>
                                <a href="long_questions_sample.csv" download class="btn btn-link">Download sample CSV</a>
                                <a href="long_questions_sample.txt" download class="btn btn-link">Download sample TXT</a>
                            </div>
                        </div>
                        <div class="d-grid d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">Reset</button>
                            <button type="submit" name="save" class="btn btn-primary">Save Questions</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Questions List -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h5><i class="fas fa-list me-2"></i>Recent Long Questions</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="questionsTable" class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Chapter</th>
                                    <th>English Question</th>
                                    <th>Urdu Question</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if($long_questions && mysqli_num_rows($long_questions) > 0){
                                    $sr=1;
                                    while($row=mysqli_fetch_array($long_questions)){
                                        echo "<tr>";
                                        echo "<td>$sr</td>";
                                        echo "<td>{$row['sub_name']}</td>";
                                        echo "<td>{$row['clas']}</td>";
                                        echo "<td>{$row['chap_no']}</td>";
                                        echo "<td>".htmlspecialchars(substr($row['q_eng'],0,50))."...</td>";
                                        echo "<td class='urdu-text'>".htmlspecialchars(substr($row['q_urd'],0,50))."...</td>";
                                        echo "</tr>";
                                        $sr++;
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No questions added yet</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="footer">
    <p class="mb-0">Designed By: GM MUHGAL | Contact: +92 333 6283082 | Email: gm.it165@gmail.com</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function(){
    $('#questionsTable').DataTable({
        "pageLength":10,"responsive":true,
        "language":{"search":"_INPUT_","searchPlaceholder":"Search questions..."}
    });
});

let questionIndex = 1;
$('#addQuestionBtn').click(function(){
    let html = `<div class="question-card">
                    <button type="button" class="btn btn-sm btn-danger remove-btn" onclick="removeQuestion(this)"><i class="fas fa-times"></i></button>
                    <label>English Question</label>
                    <textarea name="questions[${questionIndex}][ques_en]" class="form-control mb-2" rows="2" placeholder="Enter English question" required></textarea>
                    <label>Urdu Question</label>
                    <textarea name="questions[${questionIndex}][ques_ur]" class="form-control urdu-text" rows="2" placeholder="سوال اردو میں درج کریں" required></textarea>
                </div>`;
    $('#questionsContainer').append(html);
    questionIndex++;
});

function removeQuestion(btn){
    $(btn).closest('.question-card').remove();
}
</script>
</body>
</html>
