<?php
 require("validate_user.php");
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

            <div class="col-lg-12 col-md-12">

                <h2>Customer Management Dashboard</h2>
                <h4>Welcome : <span style="text-transform:capitalize;"><?=$_SESSION['user_id'];?></span> </h4>
                <hr>
                <div class="row">
                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">Add Customers</h4>
                        <p class="text-center">You can add new customer records here</p>
                        <a href="add_customer_1.php" class="btn btn-success d-block col-6 m-auto">ADD</a>
                    </div>

                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">Edit Customers</h4>
                        <p class="text-center">You can update customer records here</p>
                        <a href="edit_customer_1.php" class="btn btn-primary d-block col-6 m-auto">UPDATE</a>
                    </div>

                <?php
                    if($_SESSION['user_grp']=="admin"){
                ?>
                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">Delete Customers</h4>
                        <p class="text-center">You can remove customer records here</p>
                        <a href="delete_customer_1.php" class="btn btn-danger d-block col-6 m-auto">DELETE</a>
                    </div>
                <?php
                    }//end of if for checking whether admin
                ?>
                </div><!-- end of row-->

                <div class="row mt-3">
                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">Search Customers</h4>
                        <p class="text-center">You can search customer records here</p>
                        <a href="search_customer_1.php" class="btn btn-dark d-block col-6 m-auto">SEARCH</a>
                    </div>

                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">View All Customers</h4>
                        <p class="text-center">View all customer records in the system</p>
                        <a href="view_customers.php" class="btn btn-info d-block col-6 m-auto">VIEW ALL</a>
                    </div>

                    <div class="col-lg-3 border p-3 mx-3" style="background-color:#f1f1f1; border-radius:10px;">
                        <h4 class="text-center">Logout</h4>
                        <p class="text-center">You can safely log out </p>
                        <br />
                        <a href="logout.php" class="btn btn-warning d-block col-6 m-auto">LOGOUT</a>
                    </div>
                </div>

            </div><!-- end of col 12-->

        </div><!-- end of row-->
    </div><!-- end of container -->

    <div class="container py-3 ">
        <p class="text-center small">
            All Rights Reserved &reg; - Customer Management System, 
            Copyright &copy; <?=date('Y')?></p>
    </div>
</body>
</html>