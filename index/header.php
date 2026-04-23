<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Index</title>
    <link rel="stylesheet" href="/project/assets/css/global.css">
    <?php 
    // Check if we're on any authentication page
    $current_path = $_SERVER['REQUEST_URI'] ?? '';
    $is_auth_page = false;
    $current_file = $_SERVER['PHP_SELF'] ?? '';
    
    // Check for login page
    if (strpos($current_path, 'login.php') !== false) {
        $is_auth_page = true;
    }
    // Check for register page
    elseif (strpos($current_path, 'register.php') !== false) {
        $is_auth_page = true;
    }
    // Check for patient register page (from any directory)
    elseif (strpos($current_path, 'patient/register.php') !== false) {
        $is_auth_page = true;
    }
    // Check for doctor register pages
    elseif (strpos($current_path, 'doctor/register.php') !== false) {
        $is_auth_page = true;
    }
    elseif (strpos($current_path, 'doctor/register_step2.php') !== false) {
        $is_auth_page = true;
    }
    elseif (strpos($current_path, 'doctor/terms_conditions.php') !== false) {
        $is_auth_page = true;
    }
    // Check for terms and conditions page
    elseif (strpos($current_path, 'terms_conditions.php') !== false) {
        $is_auth_page = true;
    }
    // Check if we're directly accessing the patient register file
    elseif (basename($current_file) === 'register.php' &&
            strpos($current_file, 'patient') !== false) {
        $is_auth_page = true;
    }
    // Check if this is being included from patient directory
    elseif (strpos($current_file, 'patient') !== false) {
        $is_auth_page = true;
    }
    // Check if this is being included from doctor directory
    elseif (strpos($current_file, 'doctor') !== false) {
        $is_auth_page = true;
    }
    // Check if this is being included from labtech directory
    elseif (strpos($current_file, 'labtech') !== false) {
        $is_auth_page = true;
    }

    if ($is_auth_page):
        // Determine correct CSS path based on current file location
        $current_file = $_SERVER['PHP_SELF'] ?? '';
        $css_path = '../assets/css/auth.css'; // Default path
        
        // If we're in patient directory, adjust path
        if (strpos($current_file, 'patient') !== false) {
            $css_path = '../../assets/css/auth.css';
        }
    ?>
        <link rel="stylesheet" href="<?php echo $css_path; ?>">
    <?php endif; ?>
    <script src="../assets/js/main.js" defer></script>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <!-- Logo -->
        <div class="logo-container">
            <?php 
            // Determine correct path based on current file location
            $current_file = $_SERVER['PHP_SELF'] ?? '';
            $logo_path = '../assets/img/logo.jpg'; // Default path

            // If we're in patient directory, adjust path
            if (strpos($current_file, 'patient') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }
            // If we're in doctor directory, adjust path
            elseif (strpos($current_file, 'doctor') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }
            // If we're in cousellor directory, adjust path
            elseif (strpos($current_file, 'cousellor') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }
            // If we're in labtech directory, adjust path
            elseif (strpos($current_file, 'labtech') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }
            // If we're in ngoadmin directory, adjust path
            elseif (strpos($current_file, 'ngoadmin') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }
            // If we're in hospitaladmin directory, adjust path
            elseif (strpos($current_file, 'hospitaladmin') !== false) {
                $logo_path = '../../assets/img/logo.jpg';
            }

            $nav_path = ''; // Default path

            // If we're in patient directory, adjust path
            if (strpos($current_file, 'patient') !== false) {
                $nav_path = '../../index/';
            }
            // If we're in doctor directory, adjust path
            elseif (strpos($current_file, 'doctor') !== false) {
                $nav_path = '../../index/';
            }
            // If we're in cousellor directory, adjust path
            elseif (strpos($current_file, 'cousellor') !== false) {
                $nav_path = '../../index/';
            }
            // If we're in labtech directory, adjust path
            elseif (strpos($current_file, 'labtech') !== false) {
                $nav_path = '../../index/';
            }
            // If we're in ngoadmin directory, adjust path
            elseif (strpos($current_file, 'ngoadmin') !== false) {
                $nav_path = '../../index/';
            }
            // If we're in hospitaladmin directory, adjust path
            elseif (strpos($current_file, 'hospitaladmin') !== false) {
                $nav_path = '../../index/';
            }

            ?>
            <img src="<?php echo $logo_path; ?>" alt="Company Logo" class="logo">
        </div>

        <!-- Navigation Links -->
        <nav>
            <ul class="nav-links">
                <li><a href="<?php echo $nav_path; ?>index.php">Home</a></li>
                <li><a href="<?php echo $nav_path; ?>services.php">Services</a></li>
                <li><a href="<?php echo $nav_path; ?>events_blogs.php">Events & Blogs</a></li>
                <li><a href="<?php echo $nav_path; ?>about.php">About Us</a></li>
                <li><a href="<?php echo $nav_path; ?>contact.php">Contact</a></li>
            </ul>
        </nav>

        <!-- Authentication Buttons -->
        <div class="auth-buttons">
            <a href="<?php echo $nav_path; ?>login.php" class="auth-button">Login</a>
            <a href="<?php echo $nav_path; ?>register.php" class="auth-button">Register</a>
        </div>
    </header>
