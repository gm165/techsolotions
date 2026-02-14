<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eden Academy - Navigation</title>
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
            --menu-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 0.8rem 1rem;
            box-shadow: var(--menu-shadow);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            margin-right: 10px;
        }
        
        .navbar-toggler {
            border: none;
            color: white !important;
        }
        
        .navbar-nav {
            margin-left: auto;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            padding: 0.8rem 1rem !important;
            border-radius: 6px;
            margin: 0 2px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }
        
        .dropdown-menu {
            border: none;
            border-radius: 8px;
            box-shadow: var(--menu-shadow);
            padding: 0.5rem 0;
            margin-top: 0.5rem;
        }
        
        .dropdown-item {
            padding: 0.7rem 1.5rem;
            color: var(--dark-text);
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        
        .dropdown-item i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .dropdown-item:hover {
            background-color: rgba(78, 115, 223, 0.1);
            color: var(--primary-color);
        }
        
        .dropdown-divider {
            margin: 0.4rem 0;
        }
        
        /* Mobile responsiveness */
        @media (max-width: 992px) {
            .navbar-nav {
                margin-left: 0;
                padding: 1rem 0;
            }
            
            .nav-link {
                padding: 0.7rem 1rem !important;
            }
            
            .dropdown-menu {
                box-shadow: none;
                border-left: 3px solid var(--primary-color);
                border-radius: 0;
                margin-top: 0;
            }
        }
        
        /* Badge for notifications */
        .badge-notification {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #e74a3b;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* User profile section */
        .user-profile {
            display: flex;
            align-items: center;
            color: white;
            padding: 0.5rem 1rem;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
        
        /* Demo content */
        .demo-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: var(--menu-shadow);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i>GHS 175/9L Chichawatni
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home"></i>Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="sub_reg.php">
                            <i class="fas fa-home"></i>Register New Subject/Class
                        </a>
                    </li>
                    <!--
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="subjectDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-book"></i>Subject Registration
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="subjectDropdown">
                            <li><a class="dropdown-item" href="sub_reg.php"><i class="fas fa-plus-circle"></i>Register New Subject</a></li>
                        </ul>
                    </li>
    -->
                    <li class="nav-it   em dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="questionsDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-question-circle"></i>Question Entry
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="questionsDropdown">
                            <li><a class="dropdown-item" href="mcq.php"><i class="fas fa-check-square"></i>MCQ's Entry</a></li>
                            <li><a class="dropdown-item" href="short.php"><i class="fas fa-align-left"></i>Short Question Entry</a></li>
                            <li><a class="dropdown-item" href="long.php"><i class="fas fa-file-alt"></i>Long Question Entry</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="test_setter.php">
                            <i class="fas fa-file-pdf"></i>Paper Setting
                        </a>
                    </li>
                    
                </ul>
                
                <!-- User profile section -->
                <div class="user-profile d-none d-lg-flex">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div>Welcome, Teacher</div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</body>
</html>