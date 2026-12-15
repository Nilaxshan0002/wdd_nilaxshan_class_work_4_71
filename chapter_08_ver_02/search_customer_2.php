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

            <div class="col-lg-12 col-md-12">

                <form action="search_customer_2.php" method="post" class="form col-lg-12 mx-auto my-1">
                    <h4 class="display-6 text-left text-info bg-dark p-3">Search Customers</h4>
                    
                    <label for="searchBy">Search by</label>                
                    <select name="searchBy" class="form-control" id="searchBy">
                        <option value="name" <?=($_REQUEST['searchBy']=="name")?'selected':''?>>Customer Name</option>
                        <option value="contact" <?=($_REQUEST['searchBy']=="contact")?'selected':''?>>Contact Number</option>
                        <option value="address" <?=($_REQUEST['searchBy']=="address")?'selected':''?>>Address</option>
                        <option value="cid" <?=($_REQUEST['searchBy']=="cid")?'selected':''?>>Customer ID</option>
                    </select>
                    
                    <label for="keywords">Keywords</label>                                  
                    <input type="text" name="keywords" class="form-control" id="keywords"
                     value="<?=$_REQUEST['keywords']?>">
                    
                    <input type="submit" class="btn btn-dark col-3 mt-3" value="Search">
                </form>

            </div><!-- end of col 12-->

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
                <th>Customer Name</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Due Amount</th>
                <th>Profile</th>
                <th>Actions</th>
            </tr>
            <?php
                $searchBy = $_REQUEST['searchBy'];
                $keywords = $_REQUEST['keywords'];

                $sql = "";
                switch($searchBy){
                    case "name":
                        $sql = "select * from customer where name='$keywords' or name like '%$keywords%'";
                    break;
                    case "contact":
                        $sql = "select * from customer where contact='$keywords' or contact like '%$keywords%'";
                    break;
                    case "address":
                        $sql = "select * from customer where address='$keywords' or address like '%$keywords%'";
                    break;
                    case "cid":
                        $sql = "select * from customer where cid=$keywords";
                    break;   
                }
                //execute the sql command
                $rs = $mysqli->query($sql);
                if(mysqli_num_rows($rs)>0){

                    while($row = mysqli_fetch_assoc($rs)){
                        ?>
                            <tr>
                                <td><?=$row['cid']?></td>
                                <td><?=$row['name']?></td>
                                <td><?=$row['address']?></td>
                                <td><?=$row['contact']?></td>
                                <td>Rs. <?=number_format($row['due'], 2)?></td>
                                <td><?=$row['profile']?></td>                                
                                <td>
                                    <a href="edit_customer_2.php?cid=<?=$row['cid']?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="delete_customer_2.php?cid=<?=$row['cid']?>" class="btn btn-danger btn-sm">Del</a>
                                </td>
                            </tr>
                        <?php
                    }

                }else{
                    //no records were found
                    echo "<tr><td colspan='7' class='text-center'>No Records Were Found.!</td></tr>";
                }
            ?>
        </table>

    </div>

</body>
</html>