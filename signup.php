<?php
    session_start();
    $pagetitle = "signup";
    require_once ("includes/header.inc.php");
    require_once ("Includes/db_connect.php");
    $error_message = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
            $error_message = "Please complete all required fields.";
        }elseif ($password !== $confirm_password) {
            $error_message = "The passwords do not match.";
        } else {
            $check_sql = "SELECT COUNT(*) FROM users WHERE email = ?";
            if ($stmt_check = $conn->prepare($check_sql)) {
                $stmt_check->bind_param("s", $email);
                $stmt_check->execute();
                $result = $stmt_check->get_result();
                $count = $result->fetch_row()[0];
                $stmt_check->close();
                if ($count > 0) {
                    $error_message = "This email is already registered. Please use a different one.";
                } else {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)";
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param("sss", $name, $email, $password_hash);
                        if ($stmt->execute()) {
                            $error_message = "Registration complete. Please sign in.";
                            header("Location: signin.php");
                            exit();
                        } else {
                            $error_message = "Error inserting data : " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $error_message = "Error preparing the request.";
                    }
                }
            } else {
                $error_message = "Database error during email check.";
            }
        }
        $conn->close();
    }
?>
<!-- Main page content -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card mt-5">
                <div class="card-header text-center py-4">
                    <h3 class="fw-bold mb-2">Create new account</h3>
                </div>
                <div class="card-body p-5">
                    <?php
                        if (!empty($error_message)) {
                            echo '<div class="alert alert-danger">' . $error_message . '</div>';
                        }
                    ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="form-group mb-3">
                            <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="form-group mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div>
                        <div class="form-group mb-4">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg fs-6 w-100">Sign Up</button>
                        <p class="mt-4 text-center text-muted">
                            Already have an account? <a href="signin.php" class="text-decoration-none">Sign in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
        require_once ("includes/footer.inc.php");
    ?>