
<?php

require_once('ww.php'); // Ensure this includes your correct connection file

$query = "SELECT * FROM whatsnew";
$result = mysqli_query($con, $query); // Replace $con with $connection

?>

<?php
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
                                      








                                        
                                       
                                        
                                  <!-- Contextual classes table starts -->
                                  <div class="card">
    <div class="card-header">
        <h5>Table</h5>
        <div class="card-header-right">
            <ul class="list-unstyled card-option">
                <li><i class="fa fa fa-wrench open-card-option"></i></li>
                <li><i class="fa fa-window-maximize full-card"></i></li>
                <li><i class="fa fa-minus minimize-card"></i></li>
                <li><i class="fa fa-refresh reload-card"></i></li>
                <li><i class="fa fa-trash close-card"></i></li>
            </ul>
        </div>
    </div>
    <div class="card-block table-border-style">
        <div class="table-responsive">
        <table style="width: 100%; border-collapse: collapse;" class="table table-bordered table-dark-border">
    <thead>
        <tr>
            <th>Sl no</th>
            <th>Name</th> 
            <th>Title</th> 
            <th>Subtitle</th>
            <th>whatsnew</th> 
            <th>Image</th>
            <th>Link</th>
            <th>Actions</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $s = 0;
        while ($col = mysqli_fetch_assoc($result)) {
            $s++;
            ?>
            <tr>
                <td><?php echo $s; ?></td> <!-- Corrected numbering -->
                <td><?php echo htmlspecialchars($col['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($col['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($col['subtitle'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td id="whatsnew-<?php echo htmlspecialchars($col['id'], ENT_QUOTES, 'UTF-8'); ?>">
    <?php echo htmlspecialchars($col['whatsnew'], ENT_QUOTES, 'UTF-8'); ?>
</td>

                <td>
    <img src="img/<?php echo htmlspecialchars($col['image'], ENT_QUOTES, 'UTF-8'); ?>" 
         alt="image" width="50" 
         id="image-<?php echo htmlspecialchars($col['id'], ENT_QUOTES, 'UTF-8'); ?>">
</td>

                <td>
                    <a href="<?php echo htmlspecialchars($col['link'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
                        <?php echo htmlspecialchars($col['link'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </td> 
    <td>
    <?php
    if ($col['status'] == 1) {
        echo '<p><a href="active8.php?id=' . $col['id'] . '&status=0" class="btn btn-success">Active</a></p>';
    } else {
        echo '<p><a href="active8.php?id=' . $col['id'] . '&status=1" class="btn btn-danger">InActive</a></p>';
    }
    ?>
    </td>

                <td>
                    <!-- View Icon -->
                    <a class="btn btn-primary btn-icon" href="view.php?id=<?php echo htmlspecialchars($col['id'], ENT_QUOTES, 'UTF-8'); ?>" title="View">
                        <i class="bi bi-eye" style="font-size: 20px;"></i>
                    </a>

                    <!-- Edit Icon -->
                    <a class="btn btn-info btn-icon" href="edit3.php?id=<?php echo htmlspecialchars($col['id'], ENT_QUOTES, 'UTF-8'); ?>" title="Edit">
                        <i class="bi bi-pencil" style="font-size: 20px;"></i>
                    </a>

                    <!-- Delete Icon -->
                    <a class="btn btn-danger btn-icon" href="delete8.php?id=<?php echo htmlspecialchars($col['id'], ENT_QUOTES, 'UTF-8'); ?>" onclick="return confirmDelete();" title="Delete">
                        <i class="bi bi-trash" style="font-size: 20px;"></i>
                    </a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

</table>



        </div>
    </div>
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
<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}
</script>
<script>
// Define the array of image URLs
var images = [
    'https://img.icons8.com/officel/80/toggle-indeterminate.png',
    'https://img.icons8.com/officel/80/toggle-on.png',
    'https://img.icons8.com/officel/80/toggle-off.png'
];

// Function to toggle image source
function toggleImage(id) {
    var img = document.getElementById('toggleImage-' + id);
    
    // Get the current index from localStorage or default to 0
    var currentIndex = parseInt(localStorage.getItem('currentIndex-' + id)) || 0;

    // Update the image source to the next image in the array
    currentIndex = (currentIndex + 1) % images.length;
    img.src = images[currentIndex];
    
    // Save the new index to localStorage
    localStorage.setItem('currentIndex-' + id, currentIndex);
}

// Set the image source on page load
window.onload = function() {
    document.querySelectorAll('[id^="toggleImage-"]').forEach(img => {
        var id = img.id.split('-')[1];
        var currentIndex = parseInt(localStorage.getItem('currentIndex-' + id)) || 0;
        img.src = images[currentIndex];
    });
}

function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}
</script>



</body>

</html>







