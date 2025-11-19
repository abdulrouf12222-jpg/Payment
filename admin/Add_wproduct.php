<?php

// Database connection
$connection = new mysqli('localhost', 'root', '', 'ecomerc');

// Check for connection error
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $name = $connection->real_escape_string($_POST['name']);
    $title = $connection->real_escape_string($_POST['title']);   // Added to retrieve Title
    $price = $connection->real_escape_string($_POST['price']); // Added to retrieve Subtitle
    $link = !empty($_POST['link']) ? $connection->real_escape_string($_POST['link']) : '';

    // Handle the image file
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img_name = $_FILES["image"]["name"]; // Original image file name
        $img_tmp_name = $_FILES["image"]["tmp_name"]; // Temporary file path

        // Generate unique ID for the image
        $query = "SELECT MAX(id) AS max_id FROM product1";
        $result = $connection->query($query);
        $maxId = $result->fetch_assoc()["max_id"];
        $newId = ($maxId === null) ? 1 : ($maxId + 1);
        $j_id = "USER" . str_pad($newId, 3, "0", STR_PAD_LEFT);

        // Get file extension and create a new file name
        $file_extension = pathinfo($img_name, PATHINFO_EXTENSION);
        $new_file_name = $j_id . "_img." . $file_extension;

        // Destination directory for uploaded image
        $destination = "img/" . $new_file_name;

        // Move uploaded file to the destination directory
        if (move_uploaded_file($img_tmp_name, $destination)) {
            $image = $new_file_name; // Save the new file name to the database
        } else {
            echo "Failed to upload image.";
            exit();
        }
    }

    // Prepare SQL statement using placeholders
    $stmt = $connection->prepare("INSERT INTO product1 (name, title, price, link, image) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo "Error preparing statement: " . $connection->error;
        exit();
    }

    // Bind parameters
    $stmt->bind_param("sssss", $name, $title, $price, $link, $image);

    // Execute the query
    if ($stmt->execute()) {
        echo '<script type="text/javascript">window.location.href = "Add_wproduct.php?message=success";</script>';
        exit(); // Exit to prevent further execution
    } else {
        echo "Error inserting data: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
}

// Close database connection
$connection->close();

?>


<?php
include('header.php');
?>




                    <div class="pcoded-content">
                        
                        <!-- Page-header end -->
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page-body start -->
                                    <div class="page-body breadcrumb-page">
                                       
                                        <!-- Simple Breadcrumb card start -->
                                        <!-- Caption Breadcrumb card start -->
                                        <div class="card">
                                            
                                        </div>
                                    
                                       
                                
                                    
                                <div class="row">
                                    <div class="col-sm-12">
                                        <!-- Basic Form Inputs card start -->
                                        <div class="card">
                                            <div class="card-block">
                                                <h4 class="sub-title">Basic Inputs</h4>
                                                <form action="" method="post" enctype="multipart/form-data">
                                                <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Name</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control form-control-round"  placeholder="Name" name="name">
                                                        </div>
                                                    </div>
                                
                                                  
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Title</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control form-control-round"  placeholder="Title" name="title">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Price</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control form-control-round"  placeholder="Price" name="price">
                                                        </div>
                                                    </div>
                                
                                
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Link</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control form-control-round" name="link" placeholder="LINK">
                                                        </div>
                                                    </div>
                                
                                                    
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Upload File</label>
                                                        <div class="col-sm-6">
                                                            <input type="file" class="form-control" name="image">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-sm-6 offset-sm-12">
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                
                                                                    <!-- Row end -->
                                                                </div>
                                                                <!-- Page-body end -->
                                                            </div>
                                                        </div>
                                                        <div id="styleSelector">
                                                            
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                      
                                        
                                       
                                        
                                    </div>
                                    <!-- Page-body start -->
                                </div>
                            </div>
                            <!-- Main-body start -->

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
    <script type="text/javascript" src="assets/js/SmoothScroll.js"></script>
    <script src="assets/js/jquery.mCustomScrollbar.concat.min.js "></script>
<!-- Custom js -->
<script src="assets/js/pcoded.min.js"></script>
<script src="assets/js/vertical-layout.min.js "></script>
<script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script type="text/javascript" src="assets/js/script.js"></script>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('imagePreview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>

</html>
