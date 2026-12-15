<?php
 require("validate_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cars</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js"></script>
</head>
<body>

    <div class="container bg-dark">
        <img src="images/top_banner.jpg" class="d-block m-auto">        
    </div>

    <!--nav bar-->
    <?php include("navbar_inc.php"); ?>
    <!--nav bar-->

    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-4">
                <h3>Welcome to Premium Cars Dashboard</h3>
            </div><!-- end col 4 -->

            <div class="col-lg-8 col-md-8">
                <h3 class="display-5">Status</h3>

                <?php
                    // Get the status from the URL safely
                    $status = isset($_REQUEST['status']) ? $_REQUEST['status'] : '';

                    if ($status == "pass") {
                        ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Status : </strong> Customer record successfully created (ADD)
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    } elseif ($status == "fail") {
                        ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Status : </strong> Creating new Customer record Failed.!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php
                    } else {
                        // Optional: show nothing or a neutral message when no status is provided
                    }
                ?>

            </div><!-- end col 8 -->

        </div><!-- end row -->
    </div><!-- end container -->

</body>
</html>
