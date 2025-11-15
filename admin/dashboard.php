<?php include("includes/header.php"); include("../includes/db.php"); ?>
<div style="margin-top: 40px;"></div>

<h2>🏠 Dashboard</h2>

<div class="row mt-3">
  <div class="col-md-3">
    <?php
    $total_books = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM books"))[0];
    $total_requests = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM book_requests"))[0];
    $total_customers = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customers"))[0] ?? 0;
    ?>
    <div class="card p-3 mb-3">
      <h6>Total Books</h6>
      <h3><?= (int)$total_books; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 mb-3">
      <h6>Book Requests</h6>
      <h3><?= (int)$total_requests; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 mb-3">
      <h6>Customers</h6>
      <h3><?= (int)$total_customers; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 mb-3">
      <h6>Quick Actions</h6>
      <a class="btn btn-sm btn-primary mt-2 w-100" href="addbook.php">➕ Add Book</a>
      <a class="btn btn-sm btn-secondary mt-2 w-100" href="manage_books.php">📚 Manage Books</a>
    </div>
  </div>
</div>

<?php echo "</div></body></html>"; ?>

