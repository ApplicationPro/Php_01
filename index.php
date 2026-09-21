<?php
    session_start();
    $pagetitle = "index";
    require_once ("includes/header.inc.php");
?>
<!-- Main page content -->
<header class="p-5 mb-4 bg-light">
    <div class="container">
        <h1 class="display-4">Lorem ipsum dolor sit amet</h1>
        <p class="lead">Lorem ipsum dolor sit amet consectetur</p>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur, sequi aliquid aspernatur omnis ratione ad libero laborum quo amet repellendus consectetur, temporibus, sapiente minima necessitatibus at quisquam doloremque adipisci aut.</p>
        <a href="#services" class="btn btn-success btn-lg">Get Started</a>
    </div>
</header>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <section class="py-5">
                <div class="container">
                    <h1>Section Heading</h1>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur, sequi aliquid aspernatur omnis ratione ad libero laborum quo amet repellendus consectetur, temporibus, sapiente minima necessitatibus at quisquam doloremque adipisci aut.</p>
                </div>
            </section>
        </div>
    </div>
<?php
    require_once ("includes/footer.inc.php");
?>