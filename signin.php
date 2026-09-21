<?php
    session_start();
    $pagetitle = "signin";
    require_once ("includes/header.inc.php");
    require_once ("Includes/db_connect.php");
    $error_message = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $password = $_POST['password'];
        if (empty($email) || empty($password)) {
            $error_message = "Please enter Email and password.";
        } else {
            $sql = "SELECT id, full_name, email, password_hash FROM users WHERE email = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows == 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password_hash'])) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['full_name'] = $user['full_name'];
                        header("Location: user.php");
                        exit();
                    } else {
                        $error_message = "Invalid email or password.";
                    }
                } else {
                    $error_message = "Invalid email or password.";
                }
                $stmt->close();
            } else {
                $error_message = "Error preparing the request.";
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
                    <h3 class="fw-bold mb-2">Sign in</h3>
                </div >
                <div class="card-body p-5">
                    <?php
                        if (!empty($error_message)) {
                            echo '<div class="alert alert-danger">' . $error_message . '</div>';
                        }
                    ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="form-group mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                        </div >
                        <div class="form-group mb-4">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div >
                        <button type="submit" class="btn btn-success btn-lg fs-6 w-100">Sign in</button>
                        <p class="mt-4 text-center text-muted">
                            Not yet registered? <a href="signup.php" class="text-decoration-none">Sign Up</a>
                        </p >
                    </form>
                </div>
            </div >
        </div>
    </div>
    <?php
        require_once ("includes/footer.inc.php");
    ?>