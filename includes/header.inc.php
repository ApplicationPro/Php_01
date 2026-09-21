<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="author" content="Application">
        <meta name="description" content="Html5 Template">
        <meta name="keywords" content="#">
        <title><?php echo isset($pagetitle) ? $pagetitle : 'Application'; ?> Application</title>
        <!-- Bootstrap Core CSS -->
        <link rel="stylesheet" type="text/css" href="assets/bootstrap/css/bootstrap.css" />
        <!-- Font Awesome -->
        <link rel="stylesheet" type="text/css" href="assets/fontawesome/css/all.css" />
        <!-- Custom CSS -->
        <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
        <!-- Icon -->
        <link rel="shortcut icon" href="assets/imgs/icon.ico" />
    </head>
    <body class="page">
        <!-- Navigation  -->
        <?php
            $is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
        ?>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-darkblue">
            <div class="container">
                <a class="navbar-brand" href="index.php">Application</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary" href="#">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary" href="#">Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary" href="#">Contact</a>
                        </li>
                        <?php
                            if ($is_logged_in) {
                                echo '<li class="nav-item"><a class="nav-link btn btn-primary" href="user.php">Admin</a></li>';
                            }
                        ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link btn btn-primary dropdown-toggle user-dropdown" href="#" id="navbarDropdownUser"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user text-white"></i>
                            </a>
                            <?php
                                if ($is_logged_in) {
                                    echo '<ul class="dropdown-menu" aria-labelledby="navbarDropdownUser">';
                                    echo '<li><a class="dropdown-item" href="user.php">Dashboard</a></li>';
                                    echo '<li class="dropdown-divider"></li>';
                                    echo '<li><a class="dropdown-item" href="signout.php">Sign out</a></li>';
                                    echo '</ul>';
                                } else {
                                    echo '<ul class="dropdown-menu" aria-labelledby="navbarDropdownUser">';
                                    echo '<li><a class="dropdown-item" href="signin.php">Sign in</a></li>';
                                    echo '<li><a class="dropdown-item" href="signup.php">Sign up</a></li>';
                                    echo '</ul>';
                                }
                            ?>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>