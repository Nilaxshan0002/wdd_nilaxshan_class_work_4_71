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

                <form action="delete_customer_2.php" method="post" class="form col-lg-8 mx-auto my-1">
                    <h4 class="display-6 text-left text-info bg-dark p-3">Customer Maintenance</h4>
                    <h5 class="text-left mb-4 text-danger">Delete Customers</h5>

                    <label for="cid">Search by Customer ID</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text">C</span>
                        <input type="number" name="cid" id="cid" class="form-control" placeholder="Enter Customer ID (e.g., 7)" required min="1">
                    </div>

                    <input type="submit" class="btn btn-dark col-3" value="Search">
                </form>

            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->

</body>
</html>