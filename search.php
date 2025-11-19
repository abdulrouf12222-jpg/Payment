<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "ecomerc");
if (!$con) die("Connection failed: " . mysqli_connect_error());

// ✅ Initialize Memcached
$mem = new Memcached();
$mem->addServer("127.0.0.1", 11211);

// ✅ Get search query
$query = trim($_GET['query'] ?? '');
include('header.php');
?>

<section class="inner_page_head">
   <div class="container_fuild">
      <div class="row">
         <div class="col-md-12">
            <div class="full">
               <h3>Search Results for "<?php echo htmlspecialchars($query); ?>"</h3>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="product_section layout_padding">
   <div class="container">
      <div class="row">
      <?php
      if ($query != '') {
          // ✅ Check cache first
          $cacheKey = "search_" . md5($query);
          $cachedData = $mem->get($cacheKey);

          if ($cachedData) {
              echo "<!-- Data loaded from Memcached -->";
              $resultData = $cachedData;
          } else {
              echo "<!-- Data loaded from Database -->";
              $stmt = $con->prepare("SELECT * FROM product WHERE title LIKE CONCAT('%', ?, '%')");
              $stmt->bind_param("s", $query);
              $stmt->execute();
              $result = $stmt->get_result();

              $resultData = [];
              while ($row = $result->fetch_assoc()) {
                  $resultData[] = $row;
              }

              // ✅ Store data in Memcached (cache for 10 minutes)
              $mem->set($cacheKey, $resultData, 600);
          }

          // ✅ Display results
          if (!empty($resultData)) {
              foreach ($resultData as $row) {
                  ?>
                  <div class="col-sm-6 col-md-4 col-lg-3">
                     <div class="box text-center">
                        <a href="profile.php?category_id=<?php echo $row['id']; ?>">
                           <img src="admin/img/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                           <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                        </a>
                     </div>
                  </div>
                  <?php
              }
          } else {
              echo "<p class='text-center'>No products found.</p>";
          }
      } else {
          echo "<p class='text-center'>Please enter a search term.</p>";
      }
      ?>
      </div>
   </div>
</section>

<footer class="footer_section">
   <div class="container text-center">
      <p>&copy; <span id="displayYear"></span> All Rights Reserved By <a href="#">Famms</a></p>
   </div>
</footer>

<script src="js/jquery-3.4.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
