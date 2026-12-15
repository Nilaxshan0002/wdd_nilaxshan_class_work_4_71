<?php
 require("validate_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Customer Status</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>
    <div class="container bg-dark">
        <img src="images/top_banner.jpg" class="d-block m-auto">        
    </div>

    <?php include("navbar_inc.php"); ?>

    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <h3>Welcome to Customer Dashboard</h3>
            </div>

            <div class="col-lg-8 col-md-8">
                <h3 class="display-5">Status</h3>
                <?php
                    $status = $_REQUEST['status'];
                    if($status=="pass"){
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Status : </strong> Customer record successfully Deleted
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <hr>
                            <a href="delete_customer_1.php" class="btn btn-primary">Delete Another Customer</a>
                            <a href="dashboard.php" class="btn btn-dark">Dashboard</a>
                        </div>
                        <?php
                    }else{
                        ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Status : </strong> Deleting customer record failed!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <hr>
                            <a href="delete_customer_1.php" class="btn btn-primary">Try Again</a>
                            <a href="dashboard.php" class="btn btn-dark">Dashboard</a>
                        </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
