<?php 
 require("validate_user.php");
 
 //db connection
 require("db_connection.php");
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
                
                <?php
                    $cid = $_REQUEST['cid'];

                    //build SQL command - FIXED: using 'cid' instead of 'id'
                    $sql = "select * from customer where cid=$cid";

                    //execute query
                    $rs  = $mysqli->query($sql);

                    if(mysqli_num_rows($rs)>0){
                        //record found
                        $row = mysqli_fetch_assoc($rs);
                        ?>

                <form action="edit_customer_3.php" method="post" class="form col-lg-8 mx-auto my-1">

                    <h4 class="display-6 text-left text-info bg-dark p-3">Customer Maintenance</h4>
                    <h5 class="text-left mb-4">Update Customer Details</h5>

                    <input type="hidden" 
                        name="cid" 
                        value="<?=$row['cid']?>">

                    <label for="">Customer Name</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">C</span>
                        <input type="text" name="name"
                            value="<?=$row['name']?>"
                            class="form-control" placeholder="Enter customer name">
                    </div>

                    <label for="">Address</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">🏠</span>
                        <input type="text" name="address"
                            value="<?=$row['address']?>"
                            class="form-control" placeholder="Enter address">
                    </div>

                    <label for="">Contact Number</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">📞</span>
                        <input type="text" name="contact"
                            value="<?=$row['contact']?>"
                            class="form-control" placeholder="Enter contact number">
                    </div>

                    <label for="">Due Amount</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">💰</span>
                        <input type="text" name="due"
                            value="<?=$row['due']?>"
                            class="form-control" placeholder="Enter due amount">
                    </div>

                    <label for="">Profile Image</label>
                    <div class="input-group mb-3">                    
                        <span class="input-group-text">🖼️</span>
                        <input type="text" name="profile"
                            value="<?=$row['profile']?>"
                            class="form-control" placeholder="Enter profile image">
                    </div>

                    <input type="submit" class="btn btn-warning col-3" value="Save Changes">
                    <input type="reset" class="btn btn-secondary col-3" value="Cancel">

                </form>

                <?php
                    }//end of if
                    else{
                        //record not found
                        ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Status :</strong><br>
                            Customer Record for CID <?=$_REQUEST['cid']?> Not Found.!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <br>
                            <hr>
                            <a href="edit_customer_1.php" class="btn btn-warning">Try Again</a>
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