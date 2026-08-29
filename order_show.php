<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid show");
}

$show_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM shows WHERE id = ?");
$stmt->bind_param("i", $show_id);
$stmt->execute();
$result = $stmt->get_result();


if (!$result || mysqli_num_rows($result) == 0) {
    die("Show not found");
}

$show = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Book Show</title>
<link rel="stylesheet" href="order_show.css">
</head>
<body>

<div class="order-box">

  <img src="uploads/<?php echo $show['images']; ?>">

  <h1><?php echo $show['title']; ?></h1>
  <p class="meta">
    <?php echo $show['category']; ?> •
    <?php echo date("d M Y", strtotime($show['show_date'])); ?> •
    <?php echo $show['show_time']; ?>
  </p>

  <p><strong>Location:</strong> <?php echo $show['location']; ?></p>
  <h2>₹<?php echo number_format($show['price']); ?></h2>

  <p><?php echo $show['description']; ?></p>

  <form action="confirm_show_order.php" method="POST">
    <input type="hidden" name="show_id" value="<?php echo $show['id']; ?>">
    <button type="submit">Confirm Booking</button>
  </form>

</div>

</body>
</html>
