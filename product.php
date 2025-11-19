<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");
if (!$con) die("Connection failed: " . mysqli_connect_error());

if (!isset($_SESSION['session_id'])) {
    $_SESSION['session_id'] = session_id();
}
$session_id = $_SESSION['session_id'];

include('header.php');

// Search query
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Initialize Memcached
$cacheEnabled = false;
if (class_exists('Memcached')) {
    $memcached = new Memcached();
    $memcached->addServer("127.0.0.1", 11211);
    $cacheEnabled = true;
}

// Create cache key
$cacheKey = empty($search) ? "all_products" : "products_search_" . md5($search);

// Try fetching cached data
$products = false;
if ($cacheEnabled) {
    $products = $memcached->get($cacheKey);
}

if ($products === false) {
    if (!empty($search)) {
        $stmt = $con->prepare("SELECT * FROM product WHERE title LIKE CONCAT('%', ?, '%')");
        $stmt->bind_param("s", $search);
    } else {
        $stmt = $con->prepare("SELECT * FROM product");
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    if ($cacheEnabled) {
        $memcached->set($cacheKey, $products, 60);
    }
}
?>

<!-- inner page section -->
<section class="inner_page_head">
    <div class="container_fuild">
        <div class="row">
            <div class="col-md-12">
                <div class="full">
                    <h3>Product Grid</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- product section -->
<section class="product_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">
            <h2>Our <span>Products</span></h2>
        </div>

        <div class="row">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $row): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="box">

                            <div class="option_container">
                                <div class="options">
                                <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="option2"> Add to Cart</a>
                                </div>
                            </div>

                            <div class="img-box">
                                <img src="admin/img/<?php echo htmlspecialchars($row['image']); ?>"
                                     alt="<?php echo htmlspecialchars($row['title']); ?>"
                                     style="height:250px; width:100%; object-fit:cover;">
                            </div>

                            <div class="detail-box">
                                <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                                <h6>₹<?php echo htmlspecialchars($row['price']); ?></h6>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center col-12">No products found.</p>
            <?php endif; ?>
        </div>

        <div class="btn-box">
            <a href="product.php">View All Products</a>
        </div>

    </div>
</section>



      <!-- end product section -->
      <!-- footer section -->
      <footer class="footer_section">
         <div class="container">
            <div class="row">
               <div class="col-md-4 footer-col">
                  <div class="footer_contact">
                     <h4>
                        Reach at..
                     </h4>
                     <div class="contact_link_box">
                        <a href="">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <span>
                        Location
                        </span>
                        </a>
                        <a href="">
                        <i class="fa fa-phone" aria-hidden="true"></i>
                        <span>
                        Call +01 1234567890
                        </span>
                        </a>
                        <a href="">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        <span>
                        demo@gmail.com
                        </span>
                        </a>
                     </div>
                  </div>
               </div>
               <div class="col-md-4 footer-col">
                  <div class="footer_detail">
                     <a href="index.php" class="footer-logo">
                     Famms
                     </a>
                     <p>
                        Necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with
                     </p>
                     <div class="footer_social">
                        <a href="">
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                        </a>
                        <a href="">
                        <i class="fa fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="">
                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                        </a>
                        <a href="">
                        <i class="fa fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="">
                        <i class="fa fa-pinterest" aria-hidden="true"></i>
                        </a>
                     </div>
                  </div>
               </div>
               <div class="col-md-4 footer-col">
                  <div class="map_container">
                     <div class="map">
                        <div id="googleMap"></div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="footer-info">
               <div class="col-lg-7 mx-auto px-0">
                  <p>
                     &copy; <span id="displayYear"></span> All Rights Reserved By
                     <a href="https://html.design/">Free Html Templates</a>
                  </p>
               </div>
            </div>
         </div>
      </footer>
      <!-- footer section -->
      <!-- jQery -->
      <script src="js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="js/custom.js"></script>
   </body>
</html>