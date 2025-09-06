   <section class="site-section" id="news-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 class="section-title mb-3">News &amp; Events</h2>
      </div>
    </div>

    <div class="row">
      <?php
        // database connection
        include 'inc/db.php'; // contains $pdo or mysqli connection

        $stmt = $pdo->query("SELECT * FROM news ORDER BY published_at DESC LIMIT 6");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      ?>
      <div class="col-md-6 col-lg-4 mb-4 mb-lg-4">
        <div class="h-entry">
          <a href="single.php?id=<?php echo $row['id']; ?>">
            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Image" class="img-fluid">
          </a>
          <h2 class="font-size-regular">
            <a href="single.php?id=<?php echo $row['id']; ?>" class="text-dark">
              <?php echo htmlspecialchars($row['title']); ?>
            </a>
          </h2>
          <div class="meta mb-4">
            <?php echo htmlspecialchars($row['author']); ?> 
            <span class="mx-2">&bullet;</span> 
            <?php echo date("M d, Y", strtotime($row['created_at'])); ?> 
            <span class="mx-2">&bullet;</span> 
            <a href="category.php?cat=<?php echo urlencode($row['category']); ?>">
              <?php echo htmlspecialchars($row['category']); ?>
            </a>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>