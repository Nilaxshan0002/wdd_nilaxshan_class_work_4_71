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

                <form action="login_2.php" method="post" class="col-5 d-block m-auto mt-4 p-4" 
                 style="border:1px solid gray; border-radius:10px;">
                    <h4>CUSTOMER MANAGEMENT LOGIN:</h4>
                    <h5 class="text-danger">Invalid Username or Password!</h5>
                    <label for="user_id">Username</label>
                    <input type="text" name="user_id" id="user_id" class="form-control" required>
                    <br />
                    <label for="access_code">Password</label>
                    <input type="password" name="access_code" id="access_code" class="form-control" required>
                    <br>
                    <input type="submit" value="Login" class="btn btn-primary">
                    <input type="reset" value="Cancel" class="btn btn-dark">
                </form>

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