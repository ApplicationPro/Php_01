<?php
    session_start();
    $pagetitle = "user";
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        header("Location: SignIn.php");
        exit();
    }
    require_once ("includes/header.inc.php");
    require_once ("Includes/db_connect.php");
?>
<!-- Main page content -->
<div class="container">
    <div class="row">
        <div class="col-md-12 mt-4">
            <div class="bg-light rounded px-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="user.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">📊 Dashboard</li>
                    </ol>
                </nav>
            </div>
            <h6 class="text-success mt-4 mb-5">Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?> !</h6>
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card bg-primary text-white shadow h-100">
                        <div class="card-body">
                            <h5 class="card-title">Sales</h5>
                            <p class="card-text fs-2 fw-bold" id="kpi1">125,450 €</p>
                            <small class="text-muted">vs +12% last week</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card bg-success text-white shadow h-100">
                        <div class="card-body">
                            <h5 class="card-title">New Customers</h5>
                            <p class="card-text fs-2 fw-bold" id="kpi2">450</p>
                            <small class="text-muted">+15% compared to last month</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card bg-info text-white shadow h-100">
                        <div class="card-body">
                            <h5 class="card-title">Conversion Rate</h5>
                            <p class="card-text fs-2 fw-bold" id="kpi3">8.5%</p>
                            <small class="text-muted">Goal: 10%</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card bg-warning text-dark shadow h-100">
                        <div class="card-body">
                            <h5 class="card-title">Pending Orders</h5>
                            <p class="card-text fs-2 fw-bold" id="kpi4">12</p>
                            <small class="text-muted">To be processed quickly</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <h5>Recent Orders</h5>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1001</td>
                                    <td>Alice Dupont</td>
                                    <td>550 €</td>
                                    <td><span class="badge bg-success">Delivered</span></td>
                                </tr>
                                <tr>
                                    <td>#1002</td>
                                    <td>Bob Martin</td>
                                    <td>1200 €</td>
                                    <td><span class="badge bg-warning text-dark">In Progress</span></td>
                                </tr>
                                <tr>
                                    <td>#1003</td>
                                    <td>Charlie Lefevre</td>
                                    <td>250 €</td>
                                    <td><span class="badge bg-danger">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div >
            </div>
            <?php
                require_once ("includes/footer.inc.php");
            ?>