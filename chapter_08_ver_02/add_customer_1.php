<?php
 require("validate_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer</title>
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
            </div>

            <div class="col-lg-8 col-md-8">

                <form action="add_customer_2.php" method="post" 
                    class="form col-lg-8 mx-auto my-1"
                    enctype="multipart/form-data">

                    <h4 class="display-6 text-left text-info bg-dark p-3">
                        Customer Maintenance
                    </h4>
                    <h5 class="text-left mb-4">Add New Customer</h5>

                    <!-- Customer Name -->
                    <label for="">Customer Name</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">N</span>
                        <input type="text" name="name" class="form-control" placeholder="i.e John Smith">
                    </div>

                    <!-- Customer Address -->
                    <label for="">Address</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">@</span>
                        <input type="text" name="address" class="form-control" placeholder="i.e Colombo, Sri Lanka">
                    </div>

                    <!-- Contact Number -->
                    <label for="">Contact</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">📞</span>
                        <input type="text" name="contact" class="form-control" placeholder="i.e 0771234567">
                    </div>

                    <!-- Due Amount -->
                    <label for="">Due Amount</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" name="due" class="form-control" placeholder="0.00">
                    </div>

                    <!-- Profile Picture -->
                    <label for="">Profile Picture</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">📷</span>
                        <input type="file" name="profile" accept="image/jpeg" class="form-control" placeholder="default.jpg">
                    </div>

                    <!-- Buttons -->
                    <input type="submit" class="btn btn-dark col-3" value="Add Now">
                    <input type="reset" class="btn btn-secondary col-3" value="Cancel">

                </form>

            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->

</body>
</html>
