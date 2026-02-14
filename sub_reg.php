<?php
include('database.php');

// Handle subject registration
if(isset($_POST['sub_reg'])){
    $sub = mysqli_real_escape_string($cn, $_POST['sub_name']);
    if(empty($sub)){
        echo '<script>window.alert("Please Enter Subject Name")</script>';
    } else {
        // Check if subject already exists
        $check = "SELECT * FROM tbl_subject WHERE sub_name='$sub'";
        $res = mysqli_query($cn, $check);

        if(mysqli_num_rows($res) > 0){
            echo "<script>window.alert('Subject $sub Already Exists. Try another Subject...')</script>";
        } else {
            $sql2 = "INSERT INTO tbl_subject (sub_id, sub_name) VALUES ('', '$sub')";
            if(mysqli_query($cn, $sql2)){
                echo "<script>window.alert('Subject $sub Registered successfully')</script>";
                echo "<script>window.location.href = 'sub_reg.php';</script>";
            } else {
                echo "<script>window.alert('Error registering subject $sub')</script>";
            }
        }
    }
}

// Handle class registration
if(isset($_POST['clas_reg'])){
    $class = mysqli_real_escape_string($cn, $_POST['clas']);    
    if(empty($class)){
        echo '<script>window.alert("Please Enter Class")</script>';
    } else {
        $query = "SELECT * FROM tbl_classes WHERE class_name='$class'";
        $sn = mysqli_query($cn, $query);
                    
        if(mysqli_num_rows($sn) > 0){
            echo "<script>window.alert('Class $class Already Exists. Try another Class...')</script>";
        } else {
            $insert = "INSERT INTO tbl_classes (clas_id, class_name) VALUES ('', '$class')";
            $run1 = mysqli_query($cn, $insert);
            echo "<script>window.alert('Class $class Registered successfully')</script>";
            echo "<script>window.location.href = 'sub_reg.php';</script>";
        }                            
    }
}

// Fetch registered subjects and classes
$subjects_result = mysqli_query($cn, "SELECT * FROM tbl_subject");
$classes_result = mysqli_query($cn, "SELECT * FROM tbl_classes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject & Class Registration</title>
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
        
        .form-control:focus {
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
        
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .main-container {
                margin-top: 20px;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .stats-card {
                padding: 15px;
            }
            
            .stats-number {
                font-size: 1.5rem;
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
        
        .input-icon input {
            padding-left: 40px;
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 30px;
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
            <h1 class="text-center mb-0"><i class="fas fa-book me-2"></i>Subject & Class Registration</h1>
        </div>
        
        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                        $subject_count = mysqli_num_rows($subjects_result);
                        echo $subject_count;
                        ?>
                    </div>
                    <div class="stats-label">Registered Subjects</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                        $class_count = mysqli_num_rows($classes_result);
                        echo $class_count;
                        ?>
                    </div>
                    <div class="stats-label">Registered Classes</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="card stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="stats-number">2</div>
                    <div class="stats-label">Registration Types</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Subject Registration Form -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-book me-2"></i>Register New Subject</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3 input-icon">
                                <i class="fas fa-book"></i>
                                <input type="text" class="form-control" name="sub_name" placeholder="Enter Subject Name" required>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-primary me-md-2">Reset</button>
                                <button type="submit" name="sub_reg" class="btn btn-primary">Register Subject</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Class Registration Form -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Register New Class</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3 input-icon">
                                <i class="fas fa-graduation-cap"></i>
                                <input type="text" class="form-control" name="clas" placeholder="Enter Class" required>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-primary me-md-2">Reset</button>
                                <button type="submit" name="clas_reg" class="btn btn-primary">Register Class</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Registered Subjects Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Registered Subjects</h5>
                        <div>
                            <button class="btn btn-sm btn-outline-primary" id="refreshSubjects">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="subjectsTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Subject Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($subjects_result && mysqli_num_rows($subjects_result) > 0) {
                                        $sr_no = 1;
                                        mysqli_data_seek($subjects_result, 0); // Reset pointer
                                        while($row = mysqli_fetch_array($subjects_result)) {
                                            echo "<tr>";
                                            echo "<td>$sr_no</td>";
                                            echo "<td>$row[1]</td>";
                                            echo "<td>
                                                    <button class='btn btn-sm btn-outline-primary edit-subject' data-id='{$row[0]}' data-name='{$row[1]}'><i class='fas fa-edit'></i> Edit</button>
                                                    <button class='btn btn-sm btn-outline-danger delete-subject' data-id='{$row[0]}' data-name='{$row[1]}'><i class='fas fa-trash'></i> Delete</button>
                                                  </td>";
                                            echo "</tr>";
                                            $sr_no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>No subjects registered yet</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Registered Classes Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Registered Classes</h5>
                        <div>
                            <button class="btn btn-sm btn-outline-primary" id="refreshClasses">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="classesTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Class Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($classes_result && mysqli_num_rows($classes_result) > 0) {
                                        $sr_no = 1;
                                        mysqli_data_seek($classes_result, 0); // Reset pointer
                                        while($row = mysqli_fetch_array($classes_result)) {
                                            echo "<tr>";
                                            echo "<td>$sr_no</td>";
                                            echo "<td>$row[1]</td>";
                                            echo "<td>
                                                    <button class='btn btn-sm btn-outline-primary edit-class' data-id='{$row[0]}' data-name='{$row[1]}'><i class='fas fa-edit'></i> Edit</button>
                                                    <button class='btn btn-sm btn-outline-danger delete-class' data-id='{$row[0]}' data-name='{$row[1]}'><i class='fas fa-trash'></i> Delete</button>
                                                  </td>";
                                            echo "</tr>";
                                            $sr_no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>No classes registered yet</td></tr>";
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
    
    <!-- Edit Subject Modal -->
    <div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editSubjectModalLabel">Edit Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editSubjectForm">
                        <input type="hidden" id="editSubjectId" name="id">
                        <div class="mb-3">
                            <label for="editSubjectName" class="form-label">Subject Name</label>
                            <input type="text" class="form-control" id="editSubjectName" name="name" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveSubjectChanges">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Edit Class Modal -->
    <div class="modal fade" id="editClassModal" tabindex="-1" aria-labelledby="editClassModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editClassModalLabel">Edit Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editClassForm">
                        <input type="hidden" id="editClassId" name="id">
                        <div class="mb-3">
                            <label for="editClassName" class="form-label">Class Name</label>
                            <input type="text" class="form-control" id="editClassName" name="name" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveClassChanges">Save Changes</button>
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
            // Initialize DataTables
            var subjectsTable = $('#subjectsTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                "responsive": true,
                "order": [[0, 'asc']],
                "language": {
                    "search": "Filter subjects:",
                    "lengthMenu": "Show _MENU_ subjects",
                    "info": "Showing _START_ to _END_ of _TOTAL_ subjects",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
            
            var classesTable = $('#classesTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                "responsive": true,
                "order": [[0, 'asc']],
                "language": {
                    "search": "Filter classes:",
                    "lengthMenu": "Show _MENU_ classes",
                    "info": "Showing _START_ to _END_ of _TOTAL_ classes",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
            
            // Refresh buttons
            $('#refreshSubjects').click(function() {
                subjectsTable.ajax.reload();
                location.reload(); // Simple reload for demo purposes
            });
            
            $('#refreshClasses').click(function() {
                classesTable.ajax.reload();
                location.reload(); // Simple reload for demo purposes
            });
            
            // Edit subject button
            $('#subjectsTable').on('click', '.edit-subject', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                
                $('#editSubjectId').val(id);
                $('#editSubjectName').val(name);
                
                var editSubjectModal = new bootstrap.Modal(document.getElementById('editSubjectModal'));
                editSubjectModal.show();
            });
            
            // Edit class button
            $('#classesTable').on('click', '.edit-class', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                
                $('#editClassId').val(id);
                $('#editClassName').val(name);
                
                var editClassModal = new bootstrap.Modal(document.getElementById('editClassModal'));
                editClassModal.show();
            });
            
            // Save subject changes
            $('#saveSubjectChanges').click(function() {
                var id = $('#editSubjectId').val();
                var name = $('#editSubjectName').val();
                
                // In a real implementation, you would make an AJAX call to update the subject
                alert('Subject update functionality would save changes for ID: ' + id + ' with name: ' + name);
                
                // Close the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById('editSubjectModal'));
                modal.hide();
            });
            
            // Save class changes
            $('#saveClassChanges').click(function() {
                var id = $('#editClassId').val();
                var name = $('#editClassName').val();
                
                // In a real implementation, you would make an AJAX call to update the class
                alert('Class update functionality would save changes for ID: ' + id + ' with name: ' + name);
                
                // Close the modal
                var modal = bootstrap.Modal.getInstance(document.getElementById('editClassModal'));
                modal.hide();
            });
            
            // Delete subject button
            $('#subjectsTable').on('click', '.delete-subject', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                
                if(confirm('Are you sure you want to delete the subject "' + name + '"?')) {
                    // In a real implementation, you would make an AJAX call to delete the subject
                    alert('Delete functionality would remove subject ID: ' + id);
                }
            });
            
            // Delete class button
            $('#classesTable').on('click', '.delete-class', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                
                if(confirm('Are you sure you want to delete the class "' + name + '"?')) {
                    // In a real implementation, you would make an AJAX call to delete the class
                    alert('Delete functionality would remove class ID: ' + id);
                }
            });
        });
    </script>
</body>
</html>