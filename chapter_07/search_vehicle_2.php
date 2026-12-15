<?php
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

            

            <div class="col-lg-12 col-md-12">
                

                <form action="search_vehicle_2.php" method="post" class="form col-lg-12  mx-auto my-1"
                    enctype="multipart/form-data"
                >
                <h4 class="display-6 text-left text-info bg-dark p-3">Search Vehicles</h4>
                
                <label for="">Search by</label>                
                    <select name="searchBy"  class="form-control " id="">
                        <option value="make"  <?=($_REQUEST['searchBy']=="make")?'selected':''?>>Make</option>
                        <option value="model" <?=($_REQUEST['searchBy']=="model")?'selected':''?>>Model</option>
                        <option value="price" <?=($_REQUEST['searchBy']=="price")?'selected':''?>>Price</option>
                        <option value="vid"   <?=($_REQUEST['searchBy']=="vid")?'selected':''?>>ID</option>
                    </select>
                
                
                <label for="">Keywords</label>                                  
                
                    <input type="text" name="keywords" class="form-control"
                     value="<?=$_REQUEST['keywords']?>">
                

                <label for=""></label>
                <input type="submit" class="btn btn-dark col-3" value="Search">
                

                </form>


            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->

    <div class="container">
        <h2>Search Results:</h2>
        <?php 
            //debug code
            // echo "<pre>";
            // print_r($_REQUEST);
            // echo "</pre>";
        ?>
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Make</th>
                <th>Model</th>
                <th>Price</th>
                <th>Picture</th>
                <th>Actions</th>
            </tr>
            <?php
                $searchBy = $_REQUEST['searchBy'];
                $keywords = $_REQUEST['keywords'];

                $sql = "";
                switch($searchBy){
                    case "make":
                        $sql = "select * from vehicle where make='$keywords' or make like '%$keywords%'";
                    break;
                    case "model":
                        $sql = "select * from vehicle where model='$keywords' or model like '%$keywords%'";
                    break;
                    case "price":
                        $sql = "select * from vehicle where price<=$keywords";
                    break;
                    case "vid":
                        $sql = "select * from vehicle where vid=$keywords";
                    break;   
                }
                //execute the sql command
                $rs = $mysqli->query($sql);
                if(mysqli_num_rows($rs)>0){

                    while($row = mysqli_fetch_assoc($rs)){
                        ?>
                            <tr>
                                <td><?=$row['vid']?></td>
                                <td><?=$row['make']?></td>
                                <td><?=$row['model']?></td>
                                <td><?=$row['price']?></td>
                                <td><?=$row['picture']?></td>                                
                                <td>
                                    <a href="edit_vehicle_2.php?vid=<?=$row['vid']?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="delete_vehicle_2.php?vid=<?=$row['vid']?>" class="btn btn-danger btn-sm">Del</a>
                                </td>
                            </tr>
                        <?php
                    }


                }else{
                    //no records were found
                    echo "<tr><td>No Records Were Found.!</td></tr>";
                }
            ?>
        </table>

    </div>

<pre>












</pre>
</body>
</html>