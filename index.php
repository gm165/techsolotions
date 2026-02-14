<?php
session_start();
include ('database.php');

// Handle form submission
if(isset($_POST['save'])){
    $name = mysqli_real_escape_string($cn, $_POST['name']);
    $city = mysqli_real_escape_string($cn, $_POST['city']);    
    $comnt = mysqli_real_escape_string($cn, $_POST['comnt']);
    
    if(empty($name) || empty($city) || empty($comnt)){
        echo '<script>window.alert("All Fields are mandatory")</script>';
    } else {
        $sql2 = "INSERT INTO coments (id, name, city, coment, date) 
                VALUES ('', '$name', '$city', '$comnt', now())";
         
        $run = mysqli_query($cn, $sql2);
        
        if(false === $run){
            echo '<script>window.alert("Error: ' . mysqli_error($cn) . '")</script>';
        } else {
            echo '<script>window.alert("Thanks for your valuable comment")</script>';
            // Refresh to show the new comment
            echo '<script>window.location.href = "index.php";</script>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eden Academy - Paper Setting System</title>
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
        
        .header-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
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
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }
        
        .comment-card {
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-color);
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .comment-author {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .comment-city {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .comment-date {
            color: #6c757d;
            font-size: 0.85rem;
        }
        
        .comment-text {
            line-height: 1.6;
        }
        
        .welcome-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--dark-text);
        }
        
        .footer {
            background-color: var(--primary-color);
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .header-image {
                height: 150px;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .welcome-text {
                font-size: 1rem;
            }
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .required-field::after {
            content: " *";
            color: #e74a3b;
        }
        
        .comments-section {
            max-height: 400px;
            overflow-y: auto;
        }
        
        /* Custom scrollbar for comments */
        .comments-section::-webkit-scrollbar {
            width: 8px;
        }
        
        .comments-section::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .comments-section::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }
        
        .comments-section::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Header Image -->
    <div class="header-image">
        <?php include('menu.php'); ?>
    </div>
    
    <div class="container main-container">
        <div class="page-header">
            <h1 class="text-center mb-0"><i class="fas fa-graduation-cap me-2"></i>Welcome to Online Paper Setting System</h1>
        </div>
        
        <div class="row">
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><i class="fas fa-info-circle me-2"></i>About the System</h4>
                        <p class="welcome-text">
                            In this application you are able to set your own paper chapter wise. 
                            But now we need to improve the question bank.
                            <br><br>
                            <strong>آپ تمام سے گزارش ہے کہ اپنے اپنے سبجیکٹ کا ایک ایک سوال انٹر ضرور کریں۔ شکریہ۔</strong>
                            <br><br>
                            Please share your feedback and suggestions to help us improve this system.
                        </p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><i class="fas fa-comments me-2"></i>Share Your Feedback</h4>
                        <form method="post" action="index.php">
                            <div class="mb-3">
                                <label for="name" class="form-label required-field">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name">
                            </div>
                            
                            <div class="mb-3">
                                <label for="city" class="form-label required-field">City</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="Enter your city">
                            </div>
                            
                            <div class="mb-3">
                                <label for="comnt" class="form-label required-field">Comments</label>
                                <textarea class="form-control" id="comnt" name="comnt" rows="4" placeholder="Enter your comments"></textarea>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-secondary me-md-2">Reset</button>
                                <button type="submit" name="save" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4"><i class="fas fa-history me-2"></i>Recent Comments</h4>
                        
                        <div class="comments-section">
                            <?php
                            $comnts = mysqli_query($cn, "SELECT * FROM coments ORDER BY id DESC LIMIT 5");
                            $result = $comnts;
                            
                            if(false === $result){
                                echo '<div class="alert alert-danger">Error: ' . mysqli_error($cn) . '</div>';
                            } else {
                                if(mysqli_num_rows($result) > 0) {
                                    while($row = mysqli_fetch_array($result)) {
                                        $date = new DateTime($row['date']);
                                        $formattedDate = $date->format('M j, Y \a\t g:i A');
                            ?>
                                        <div class="card comment-card">
                                            <div class="card-body">
                                                <div class="comment-header">
                                                    <div>
                                                        <span class="comment-author"><?php echo htmlspecialchars($row['name']); ?></span>
                                                        <span class="comment-city">from <?php echo htmlspecialchars($row['city']); ?></span>
                                                    </div>
                                                    <div class="comment-date"><?php echo $formattedDate; ?></div>
                                                </div>
                                                <p class="comment-text"><?php echo htmlspecialchars($row['coment']); ?></p>
                                            </div>
                                        </div>
                            <?php
                                    }
                                } else {
                                    echo '<div class="text-center py-4">';
                                    echo '<i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>';
                                    echo '<p class="text-muted">No comments yet. Be the first to share your feedback!</p>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div class="container">
            <p class="mb-0">Designed By: GM MUHGAL | Contact: +923336283082 | Email: gm.it165@gmail.com</p>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php
    include('counter.php');
    ?>
</body>
</html>