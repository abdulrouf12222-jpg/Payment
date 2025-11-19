<?php
$connection = mysqli_connect('localhost', 'root', '', 'ecomerc');
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is provided in the URL for editing an existing entry
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch data from the database based on ID
    $sql = "SELECT * FROM product WHERE id = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $current_image = $row['image'];
        $current_link = $row['link'];
        $current_title = $row['title'];
        $current_price = $row['price']; // changed from subtitle
    } else {
        die("No record found with ID: " . $id);
    }

    mysqli_stmt_close($stmt);
} else {
    die("Invalid ID provided.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and process form data
    $title = !empty($_POST['title']) ? mysqli_real_escape_string($connection, $_POST['title']) : '';
    $price = !empty($_POST['price']) ? mysqli_real_escape_string($connection, $_POST['price']) : '';
    $link = !empty($_POST['link']) ? mysqli_real_escape_string($connection, $_POST['link']) : '';

    // Basic validation
    if (empty($title) || empty($price)) {
        die("Title and price are required.");
    }

    // File upload handling (if image is being updated)
    if (!empty($_FILES["image"]["name"])) {
        $img_name = $_FILES["image"]["name"];
        $img_tmp_name = $_FILES["image"]["tmp_name"];

        // Validate file extension
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'avif'];
        $file_extension = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

        if (!in_array($file_extension, $allowed_extensions)) {
            die("Invalid file type. Only JPG, JPEG, PNG, avif, and GIF files are allowed.");
        }

        // Generate a unique file name to avoid overwriting
        $new_file_name = uniqid() . '.' . $file_extension;

        // Move uploaded file to the destination directory
        if (move_uploaded_file($img_tmp_name, "img/" . $new_file_name)) {
            // Update data in the database with new image
            $sql_update = "UPDATE product SET title = ?, price = ?, image = ?, link = ? WHERE id = ?";
            $stmt = mysqli_prepare($connection, $sql_update);
            mysqli_stmt_bind_param($stmt, 'ssssi', $title, $price, $new_file_name, $link, $id);
        } else {
            die("Error: Failed to move uploaded file.");
        }
    } else {
        // Update without changing the image
        $sql_update = "UPDATE product SET title = ?, price = ?, link = ? WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql_update);
        mysqli_stmt_bind_param($stmt, 'sssi', $title, $price, $link, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo '<script type="text/javascript">window.location.href = "product.php?message=updated";</script>';
        exit();
    } else {
        die("Error updating record: " . mysqli_error($connection));
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($connection);
include('header.php');
?>


                    <div class="pcoded-content">
                        <!-- Page-header start -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Bootstrap Basic Tables</h5>
                                            <p class="m-b-0">Lorem Ipsum is simply dummy text of the printing</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="breadcrumb-title">
                                            <li class="breadcrumb-item">
                                                <a href="index.html"> <i class="fa fa-home"></i> </a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#!">Bootstrap Tables</a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#!">Basic Tables</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Page-header end -->
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body">
                                        <!-- Basic table card start -->
                                      
                                        <div class="row">
    <div class="col-sm-12">
        <!-- Basic Form Inputs card start -->
        <div class="card">
            
            <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
    <!-- Display Image -->
    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Image</label>
        <div class="col-sm-10">
            <?php if (isset($current_image) && !empty($current_image)): ?>
                <img src="img/<?php echo htmlspecialchars($current_image); ?>" alt="Current Image" style="max-width: 100px; max-height: 100px;">
            <?php else: ?>
                <p>No image available</p>
            <?php endif; ?>
            <input class="form-control mt-2" type="file" name="image" />
        </div>
    </div>

    <!-- Display Link -->
    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Link</label>
        <div class="col-sm-10">
            <input class="form-control" type="text" name="link" value="<?php echo isset($current_link) ? htmlspecialchars($current_link) : ''; ?>" />
        </div>
    </div>

    <!-- Display Title -->
    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Title</label>
        <div class="col-sm-10">
            <input class="form-control" type="text" name="title" value="<?php echo isset($current_title) ? htmlspecialchars($current_title) : ''; ?>" />
        </div>
    </div>

    <!-- Display Subtitle -->
    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Price</label>
        <div class="col-sm-10">
            <input class="form-control" type="text" name="price" value="<?php echo isset($current_price) ? htmlspecialchars($current_price) : ''; ?>" />
        </div>
    </div>

    <!-- Submit Button -->
    <div class="form-group row">
        <div class="col-sm-12">
            <button class="btn btn-primary" type="submit">Update</button>
        </div>
    </div>
</form>

            </div>
        </div>
    </div>
</div>










                                        
                                       
                        








                                        <!-- Background Utilities table end -->
                                    </div>
                                    <!-- Page-body end -->
                                </div>
                            </div>
                            <!-- Main-body end -->

                            <div id="styleSelector">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Warning Section Starts -->
    <!-- Older IE warning message -->
    <!--[if lt IE 10]>
    <div class="ie-warning">
        <h1>Warning!!</h1>
        <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
        <div class="iew-container">
            <ul class="iew-download">
                <li>
                    <a href="http://www.google.com/chrome/">
                        <img src="assets/images/browser/chrome.png" alt="Chrome">
                        <div>Chrome</div>
                    </a>
                </li>
                <li>
                    <a href="https://www.mozilla.org/en-US/firefox/new/">
                        <img src="assets/images/browser/firefox.png" alt="Firefox">
                        <div>Firefox</div>
                    </a>
                </li>
                <li>
                    <a href="http://www.opera.com">
                        <img src="assets/images/browser/opera.png" alt="Opera">
                        <div>Opera</div>
                    </a>
                </li>
                <li>
                    <a href="https://www.apple.com/safari/">
                        <img src="assets/images/browser/safari.png" alt="Safari">
                        <div>Safari</div>
                    </a>
                </li>
                <li>
                    <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                        <img src="assets/images/browser/ie.png" alt="">
                        <div>IE (9 & above)</div>
                    </a>
                </li>
            </ul>
        </div>
        <p>Sorry for the inconvenience!</p>
    </div>
    <![endif]-->
    <!-- Warning Section Ends -->
    <!-- Required Jquery -->
    <script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js "></script>
    <script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js "></script>
    <!-- waves js -->
    <script src="assets/pages/waves/js/waves.min.js"></script>
    <!-- jquery slimscroll js -->
    <script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js "></script>
    <!-- waves js -->
    <script src="assets/pages/waves/js/waves.min.js"></script>
    <!-- modernizr js -->
    <script type="text/javascript" src="assets/js/modernizr/modernizr.js "></script>
    <!-- Custom js -->
    <script src="assets/js/pcoded.min.js"></script>
    <script src="assets/js/vertical-layout.min.js "></script>
    <script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script type="text/javascript" src="assets/js/script.js"></script>
    
<script type="text/javascript">
    function confirmDelete() {
        return confirm("Are you sure you want to delete this item?");
    }
</script>
<!-- JavaScript function to confirm delete action -->
<script>
    function confirmDelete() {
        return confirm("Are you sure you want to delete this record?");
    }
</script>

</body>

</html>
