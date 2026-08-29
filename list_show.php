<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM shows");

while ($show = mysqli_fetch_assoc($result)) {
?>
  <div class="show-card">
    <img src="uploads/<?php echo $show['images']; ?>">
    <h3><?php echo $show['title']; ?></h3>
    <p><?php echo $show['location']; ?></p>
    <p>₹<?php echo number_format($show['price']); ?></p>

    <a href="order_show.php?id=<?php echo $show['id']; ?>">
      <button>Book Now</button>
    </a>
  </div>
<?php } ?>
