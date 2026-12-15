<?php
 require("validate_user.php");
 if($_SESSION['user_grp']!="admin"){
    header("location:invalid_login.php");
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>
    <div class="container bg-dark">
        <img src="images/top_banner.jpg" class="d-block m-auto">        
    </div>

    <!--nav bar code starts here-->
        <?php include("navbar_inc.php"); ?>
    <!--nav bar code finishes here-->

    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-4">
                <h3>Welcome to Customer Dashboard</h3>
            </div><!-- end of col 4-->

            <div class="col-lg-8 col-md-8">
                <h3 class="display-5">Status</h3>

                <!-- based on the status give a confirmation -->
                <?php
                    $status = $_REQUEST['status'];
                    $cid = isset($_REQUEST['cid']) ? $_REQUEST['cid'] : '';
                    
                    if($status=="pass"){
                ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Status : <br /></strong> Customer record successfully Deleted
                            <?php if($cid): ?>
                            <br><small>Customer ID: <?=$cid?> has been archived.</small>
                            <?php endif; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <br>
                            <hr>
                            <a href="delete_customer_1.php" class="btn btn-primary">Delete Another Customer</a>
                            <a href="dashboard.php" class="btn btn-dark">Dashboard</a>
                        </div>
                <?php
                    } else {
                ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Status : </strong> Deleting customer record failed.!
                            <?php if($cid): ?>
                            <br><small>Customer ID: <?=$cid?></small>
                            <?php endif; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <br>
                            <hr>
                            <a href="delete_customer_1.php" class="btn btn-primary">Try Again</a>
                            <a href="dashboard.php" class="btn btn-dark">Dashboard</a>
                        </div>
                <?php
                    }
                ?>

            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->

</body>
</html>