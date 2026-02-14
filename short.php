<?php
include('database.php');

// Handle multiple question submission
if(isset($_POST['save'])){
    
    $sub  = mysqli_real_escape_string($cn, $_POST['sub_name']);
    $class = mysqli_real_escape_string($cn, $_POST['clas']);    
    $med   = mysqli_real_escape_string($cn, $_POST['med']);
    $chap  = mysqli_real_escape_string($cn, $_POST['chap']);    
    $type  = mysqli_real_escape_string($cn, $_POST['type']);

    // Questions array
    $questions = $_POST['ques'];

    if(empty($sub) || empty($class) || empty($med) || empty($chap)){
        echo '<script>window.alert("All Fields are mandatory")</script>';
    } else {

        foreach($questions as $q){
            if(trim($q) == "") continue;

            $q2 = mysqli_real_escape_string($cn, $q);

            $sql2 = "INSERT INTO long_quz (`sub_name`, `clas`, `chap_no`, `q_urd`, `type`) 
                     VALUES ('$sub', '$class', '$chap', '$q2', '$type')";

            $run = mysqli_query($cn, $sql2);
        }

        echo '<script>window.alert("All Questions Successfully Added.")</script>';
        echo '<script>window.location.href="short.php";</script>';
    }
}

// Handle file upload (CSV or plain text with one question per line)
if (isset($_POST['upload'])) {
    if (!isset($_FILES['upload_file']) || $_FILES['upload_file']['error'] !== UPLOAD_ERR_OK) {
        echo '<script>window.alert("File upload failed. Please try again.")</script>';
    } else {
        $file = $_FILES['upload_file']['tmp_name'];

        $sub  = mysqli_real_escape_string($cn, $_POST['sub_name']);
        $class = mysqli_real_escape_string($cn, $_POST['clas']);    
        $med   = mysqli_real_escape_string($cn, $_POST['med']);
        $chap  = mysqli_real_escape_string($cn, $_POST['chap']);    
        $type  = mysqli_real_escape_string($cn, $_POST['type']);

        if(empty($sub) || empty($class) || empty($med) || empty($chap)){
            echo '<script>window.alert("Please select Subject, Class, Medium and Chapter before uploading")</script>';
        } else {
            $inserted = 0;
            $skipped = 0;

            // Try CSV parse first
            if (($handle = fopen($file, 'r')) !== false) {
                $first = true;
                while (($data = fgetcsv($handle, 10000, ",")) !== false) {
                    // skip empty lines
                    if (count($data) == 0) continue;
                    // If first row looks like header containing 'question', skip it
                    if ($first) {
                        $first = false;
                        $hdr = array_map('strtolower', $data);
                        if (in_array('question', $hdr) || in_array('q', $hdr) || in_array('q_urd', $hdr)) {
                            continue;
                        }
                        // otherwise fall through and treat row as question
                    }

                    // Use first column as question text
                    $q = trim($data[0]);
                    if ($q === '') { $skipped++; continue; }

                    $q2 = mysqli_real_escape_string($cn, $q);
                    $sql2 = "INSERT INTO long_quz (`sub_name`, `clas`, `chap_no`, `q_urd`, `type`) 
                             VALUES ('$sub', '$class', '$chap', '$q2', '$type')";
                    $run = mysqli_query($cn, $sql2);
                    if ($run) $inserted++; else $skipped++;
                }
                fclose($handle);
            }

            echo "<script>window.alert('Upload finished. Inserted: {$inserted}; Skipped: {$skipped}');</script>";
            echo '<script>window.location.href="short.php";</script>';
            exit();
        }
    }
}

// Fetch dropdown data
$subjects = mysqli_query($cn, "SELECT * FROM tbl_subject");
$classes  = mysqli_query($cn, "SELECT * FROM tbl_classes");
$chapters = mysqli_query($cn, "SELECT * FROM tbl_chapter");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Short Questions Entry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
#addBtn{
    margin-top:30px;
}
.q-box{
    border-left:4px solid #4e73df;
    background:#f8f9fc;
    padding:15px;
    margin-bottom:10px;
    border-radius:7px;
}
.remove-btn{
    float:right;
}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container mt-4">

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Add Multiple Short Questions</h4>
        </div>

        <div class="card-body">
        
            <form method="POST" action="" enctype="multipart/form-data">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Subject</label>
                        <select name="sub_name" class="form-select" required>
                            <option value="">Select</option>
                            <?php while($row = mysqli_fetch_assoc($subjects)){ ?>
                                <option value="<?= $row['sub_name']; ?>"><?= $row['sub_name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Medium</label>
                        <select name="med" class="form-select" required>
                            <option value="Urdu">Urdu</option>
                            <option value="English">English</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Class</label>
                        <select name="clas" class="form-select" required>
                            <option value="">Select</option>
                            <?php while($row = mysqli_fetch_assoc($classes)){ ?>
                                <option value="<?= $row['class_name']; ?>"><?= $row['class_name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label>Chapter</label>
                        <select name="chap" class="form-select" required>
                            <option value="">Select</option>
                            <?php while($row = mysqli_fetch_assoc($chapters)){ ?>
                                <option value="<?= $row['value']; ?>"><?= $row['value']; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Type</label>
                        <input type="text" class="form-control" value="Short Question" disabled>
                        <input type="hidden" name="type" value="short">
                    </div>
                </div>

                <!-- MULTIPLE QUESTIONS AREA -->
                <h5>Add Questions</h5>

                <div class="mb-4">
                    <label class="form-label">Or upload questions from file (CSV / TXT)</label>
                    <input type="file" name="upload_file" class="form-control" accept=".csv,.txt">
                    <div class="form-text">CSV: question in first column. TXT: one question per line.</div>
                    <div class="mt-2">
                        <button type="submit" name="upload" class="btn btn-secondary" formnovalidate>Upload File</button>
                        <a href="short_questions_sample.csv" download class="btn btn-link">Download sample CSV</a>
                        <a href="short_questions_sample.txt" download class="btn btn-link">Download sample TXT</a>
                    </div>
                </div>

                <div id="questionArea">
                    <div class="q-box">
                        <button type="button" class="btn btn-danger btn-sm remove-btn" onclick="removeBox(this)">X</button>
                        <textarea name="ques[]" class="form-control" rows="3" placeholder="Write question here..." required></textarea>
                    </div>
                </div>

                <button type="button" id="addBtn" class="btn btn-success" onclick="addMore()">+ Add More Question</button>

                <hr>

                <button type="submit" name="save" class="btn btn-primary float-end">Save All Questions</button>

            </form>
        </div>
    </div>

</div>

<script>
function addMore(){
    let box = `
        <div class="q-box">
            <button type="button" class="btn btn-danger btn-sm remove-btn" onclick="removeBox(this)">X</button>
            <textarea name="ques[]" class="form-control" rows="3" placeholder="Write question here..." required></textarea>
        </div>
    `;
    document.getElementById('questionArea').insertAdjacentHTML('beforeend', box);
}

function removeBox(btn){
    btn.parentElement.remove();
}
</script>

</body>
</html>
