<?php
include('database.php');

// Handle form submission
if(isset($_POST['save'])){
    $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);
    $class = mysqli_real_escape_string($cn, $_POST['clas']);    
    $med = mysqli_real_escape_string($cn, $_POST['med']);
    $chap = mysqli_real_escape_string($cn, $_POST['chap']);    
    $qest = mysqli_real_escape_string($cn, $_POST['ques']);
    $a = mysqli_real_escape_string($cn, $_POST['a']);    
    $b = mysqli_real_escape_string($cn, $_POST['b']);
    $c = mysqli_real_escape_string($cn, $_POST['c']);    
    $d = mysqli_real_escape_string($cn, $_POST['d']);
    $true_ans = mysqli_real_escape_string($cn, $_POST['t_ans']);    

    if(empty($sub) || empty($class) || empty($med) || empty($chap) || empty($qest) || empty($a) || empty($b) || empty($c) || empty($d) || empty($true_ans)){
        echo '<script>window.alert("All Fields are mandatory")</script>';
    } else {
        $sql2 = "INSERT INTO mcq_ques (que_id, sub_name, medium, class, chapter, que_desc, ans1, ans2, ans3, ans4, true_ans) 
                 VALUES ('', '$sub', '$med', '$class', '$chap', '$qest', '$a', '$b', '$c', '$d', '$true_ans')";
 
        $run = mysqli_query($cn, $sql2);
        
        if(false == $run){
            echo '<script>window.alert("Error: ' . mysqli_error($cn) . '")</script>';
        } else {
            echo '<script>window.alert("Question Successfully Added.")</script>';
            echo '<script>window.location.href = "mcq.php";</script>';
        }
    }
}

// Fetch data for dropdowns
$subjects = mysqli_query($cn, "SELECT * FROM tbl_subject");
$classes = mysqli_query($cn, "SELECT * FROM tbl_classes");
$chapters = mysqli_query($cn, "SELECT * FROM tbl_chapter");
$mcq_questions = mysqli_query($cn, "SELECT * FROM mcq_ques");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCQ Entry System - Eden Academy</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
        
        .table th {
            background-color: var(--primary-color);
            color: white;
        }
        
        .option-label {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .answer-option {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .correct-answer {
            border-left: 4px solid #1cc88a;
        }
        
        @media (max-width: 768px) {
            .main-container {
                margin-top: 20px;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .answer-option {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .option-label {
                margin-bottom: 5px;
            }
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #6c757d;
        }
        
        .input-icon input, .input-icon select, .input-icon textarea {
            padding-left: 40px;
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 30px;
        }
        
        .question-preview {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .badge-success {
            background-color: #1cc88a;
        }
        
        /* DataTable custom styles */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin: 15px;
        }
        
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d3e2;
            border-radius: 4px;
            padding: 5px 10px;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 5px 10px;
            border: 1px solid #d1d3e2;
            border-radius: 4px;
            margin-left: 2px;
            color: var(--primary-color);
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-color);
            color: white !important;
            border: 1px solid var(--primary-color);
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--secondary-color);
            color: white !important;
            border: 1px solid var(--secondary-color);
        }
        
        table.dataTable thead th {
            position: relative;
            background-image: none !important;
        }
        
        table.dataTable thead th.sorting:after,
        table.dataTable thead th.sorting_asc:after,
        table.dataTable thead th.sorting_desc:after {
            position: absolute;
            top: 12px;
            right: 8px;
            display: block;
            font-family: FontAwesome;
        }
        
        table.dataTable thead th.sorting:after {
            content: "\f0dc";
            color: #ddd;
            font-size: 0.8em;
        }
        
        table.dataTable thead th.sorting_asc:after {
            content: "\f0de";
            color: white;
        }
        
        table.dataTable thead th.sorting_desc:after {
            content: "\f0dd";
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    
    <div class="container main-container">
        <div class="page-header">
            <h1 class="text-center mb-0"><i class="fas fa-question-circle me-2"></i>MCQ Question Entry</h1>
        </div>
        
        <div class="row">
            <!-- MCQ Entry Form -->
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New MCQ Question</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <select name="sub_name" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        <?php
                                        if($subjects && mysqli_num_rows($subjects) > 0) {
                                            while($row = mysqli_fetch_array($subjects)) {
                                                echo "<option value='{$row[1]}'>{$row[1]}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Medium</label>
                                    <select name="med" class="form-select" required>
                                        <option value="Urdu">Urdu</option>
                                        <option value="English">English</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Class</label>
                                    <select name="clas" class="form-select" required>
                                        <option value="">Select Class</option>
                                        <?php
                                        if($classes && mysqli_num_rows($classes) > 0) {
                                            while($row = mysqli_fetch_array($classes)) {
                                                echo "<option value='{$row[1]}'>{$row[1]}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Chapter</label>
                                    <select name="chap" class="form-select" required>
                                        <option value="">Select Chapter</option>
                                        <?php
                                        if($chapters && mysqli_num_rows($chapters) > 0) {
                                            while($row = mysqli_fetch_array($chapters)) {
                                                echo "<option value='{$row[2]}'>{$row[2]}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Question Description</label>
                                <textarea name="ques" class="form-control" rows="3" placeholder="Enter your question here..." required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Options</label>
                                <div class="answer-option">
                                    <span class="option-label">A</span>
                                    <input type="text" name="a" class="form-control" placeholder="Option A" required>
                                </div>
                                <div class="answer-option">
                                    <span class="option-label">B</span>
                                    <input type="text" name="b" class="form-control" placeholder="Option B" required>
                                </div>
                                <div class="answer-option">
                                    <span class="option-label">C</span>
                                    <input type="text" name="c" class="form-control" placeholder="Option C" required>
                                </div>
                                <div class="answer-option">
                                    <span class="option-label">D</span>
                                    <input type="text" name="d" class="form-control" placeholder="Option D" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Correct Answer</label>
                                <select name="t_ans" class="form-select" required>
                                    <option value="">Select Correct Answer</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-secondary me-md-2">Reset</button>
                                <button type="submit" name="save" class="btn btn-primary">Save Question</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Questions List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>MCQ Questions</h5>
                        <div>
                            <button class="btn btn-sm btn-outline-primary" id="refreshTable">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="questionsTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Subject</th>
                                        <th>Class</th>
                                        <th>Medium</th>
                                        <th>Chapter</th>
                                        <th>Question</th>
                                        <th>Correct Answer</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($mcq_questions && mysqli_num_rows($mcq_questions) > 0) {
                                        $sr_no = 1;
                                        while($row = mysqli_fetch_array($mcq_questions)) {
                                            echo "<tr>";
                                            echo "<td>$sr_no</td>";
                                            echo "<td>{$row['sub_name']}</td>";
                                            echo "<td>{$row['class']}</td>";
                                            echo "<td>{$row['medium']}</td>";
                                            echo "<td>{$row['chapter']}</td>";
                                            echo "<td>" . substr($row['que_desc'], 0, 50) . "...</td>";
                                            echo "<td><span class='badge bg-success p-2'>{$row['true_ans']}</span></td>";
                                            echo "<td>
                                                    <button class='btn btn-sm btn-outline-primary edit-btn' data-id='{$row['que_id']}'><i class='fas fa-edit'></i></button>
                                                    <button class='btn btn-sm btn-outline-danger delete-btn' data-id='{$row['que_id']}'><i class='fas fa-trash'></i></button>
                                                  </td>";
                                            echo "</tr>";
                                            $sr_no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='8' class='text-center'>No questions added yet</td></tr>";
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
        <div class="container">
            <p class="mb-0">Designed By: GM MUHGAL | Contact: +92 333 6283082 | Email: gm.it165@gmail.com</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#questionsTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                "responsive": true,
                "order": [[0, 'asc']],
                "language": {
                    "search": "Filter:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
            
            // Refresh table button
            $('#refreshTable').click(function() {
                table.ajax.reload();
            });
            
            // Edit button functionality
            $('#questionsTable').on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                alert('Edit functionality would open for question ID: ' + id);
                // In a real implementation, you would open a modal or redirect to an edit page
            });
            
            // Delete button functionality
            $('#questionsTable').on('click', '.delete-btn', function() {
                var id = $(this).data('id');
                if(confirm('Are you sure you want to delete this question?')) {
                    // In a real implementation, you would make an AJAX call to delete the question
                    alert('Delete functionality would remove question ID: ' + id);
                }
            });
        });
    </script>
</body>
</html>