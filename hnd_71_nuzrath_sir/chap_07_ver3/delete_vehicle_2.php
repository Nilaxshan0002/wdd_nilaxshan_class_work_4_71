<?php
 require("validate_user.php");
 if($_SESSION['user_grp']!="admin"){
    header("location:invalid_login.php");
} 
 //db connection
  require("db_connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cars</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js">
    </script>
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
            <h3>welcome to premium cars dashboard</h3>
            </div><!-- end of col 4-->

            <div class="col-lg-8 col-md-8">
                
                <?php
                    //debug code
                    // echo "<pre>";
                    // print_r($_REQUEST);
                    // echo "</pre>";

                    $vid = $_REQUEST['vid'];
                    //build the sql command
                    $sql = "select * from vehicle where vid=$vid";
                    //executing the sql command
                    $rs  = $mysqli->query($sql);
                    
                    //lets make sure how many records are there
                    //echo mysqli_num_rows($rs);

                    if(mysqli_num_rows($rs)>0){
                        //record found
                        //$row = mysqli_fetch_array($rs);
                        //copy the contents of the record to an array - row
                        $row = mysqli_fetch_assoc($rs);
                        // echo "<pre>";
                        // print_r($row);
                        // echo "</pre>";
                        
                        ?>
                    

                <form action="delete_vehicle_3.php" method="post" class="form col-lg-8  mx-auto my-1"
                    enctype="multipart/form-data"
                >
                <h4 class="display-6 text-left text-info bg-dark p-3">Vehicle Maitenance</h4>
                <h5 class="text-left mb-4 text-danger">Delete Vehicles</h5>

                <input type="hidden"
                 name="vid"
                 value="<?=$row['vid']?>">

                <label for="">Vehicle Make</label>
                <div class="input-group mb-3">                    
                    <span class="input-group-text">T</span>
                    <!-- line 72 this is the way to display the array content inside the HTML form element -->
                    <input type="text" name="make"                         
                        value="<?=$row['make']?>"
                        class="form-control" placeholder="i.e Toyota">
                </div>
                
                <label for="">Vehicle Model</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">T</span>
                    <input type="text" name="model"
                     value="<?=$row['model']?>" 
                    class="form-control" placeholder="i.e Vitz">
                </div>

                <label for="">Price [in Millions]</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">$</span>
                    <input type="number" step="0.01" name="price" 
                    value="<?=$row['price']?>"
                    class="form-control" placeholder="">
                </div>

                <label for="">Existing Picture</label>
                <div class="input-group  mb-3">                    
                    <img src="vehicle_pics/thumb/<?=$row['picture']?>" alt="">
                </div>
                

                <label for="">Picture</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">$</span>
                    <input type="file" name="picture" accept="image/jpeg" class="form-control" placeholder="">
                </div>

                <label for=""></label>
                <input type="submit" class="btn btn-danger col-4" value="Confirm Delete">
                <input type="reset" class="btn btn-secondary col-3" value="Cancel">

                </form>
                <?php
                    }//end of if
                    else{
                        //record not found
                        ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Status : <br />
                            </strong> Vehicle Record for VID <?=$_REQUEST['vid']?> Not Found.!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <br>
                            <hr>
                            <a href="delete_vehicle_1.php" class="btn btn-warning">Try Again</a>
                            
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