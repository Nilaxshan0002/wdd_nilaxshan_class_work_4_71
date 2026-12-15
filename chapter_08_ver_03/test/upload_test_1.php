<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - File Upload Test</title>
    <link href="../css/bootstrap.css" rel="stylesheet" />
    <script src="../js/bootstrap.bundle.js"></script>
    <style>
        .container {
            margin-top: 50px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .form-container {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="col-lg-6 d-block m-auto form-container">
        
        <h1>Customer Profile Upload Test</h1>
        <hr>    
        
        <form action="upload_test_2.php" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label for="name" class="form-label">Customer Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter customer name">
            </div>

            <div class="mb-3">
                <label for="contact" class="form-label">Contact Number</label>
                <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter contact number">
            </div>

            <div class="mb-3">
                <label for="profile" class="form-label">Profile Picture</label>
                <input type="file" name="profile" id="profile" class="form-control" accept="image/jpeg, image/jpg">
                <div class="form-text">Only JPEG/JPG images are allowed</div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <input type="submit" value="Upload Test" class="btn btn-primary">
                <input type="reset" value="Clear Form" class="btn btn-secondary">
            </div>

        </form>

        </div>
    </div>

</body>
</html>