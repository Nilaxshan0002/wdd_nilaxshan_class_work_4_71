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
                
                <!-- Search Form -->
                <form action="search_customer_2.php" method="post" class="container my-3">
                    <h4 class="display-6 text-left text-info bg-dark p-3 mb-3">Search Customers</h4>

                    <div class="row g-3 align-items-center">

                        <!-- Search By -->
                        <div class="col-md-1">
                            <label class="form-label text-right fw-bold d-block float-end">Search by</label>
                        </div>
                        <div class="col-md-2">
                            <select name="searchBy" class="form-select">
                                <option value="name">Customer Name</option>
                                <option value="contact">Contact Number</option>
                                <option value="address">Address</option>
                                <option value="cid">Customer ID</option>
                            </select>
                        </div>

                        <!-- Keywords -->
                        <div class="col-md-1">
                            <label class="form-label fw-bold">Keywords</label>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="keywords" class="form-control" placeholder="Enter search keywords" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-2 d-flex align-items-end">
                            <input type="submit" class="btn btn-dark w-100" value="Search">
                        </div>

                    </div>
                </form>

            </div><!-- end of col 12-->

        </div><!-- end of row-->
    </div><!-- end of container -->

</body>
</html>