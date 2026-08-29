<?php
include 'db.php';
session_start();

if(!isset($_GET['id'])){
  die("Car ID missing");
}

$car_id = (int)$_GET['id'];

/* Fetch Car + Seller */
$sql = "
SELECT cars.*, 
   seller_details.seller_name,
   seller_details.city,
   seller_details.state
FROM cars
LEFT JOIN seller_details
ON cars.seller_id = seller_details.user_id
WHERE cars.id='$car_id' AND cars.status='active'
";


$result = $conn->query($sql);

if(!$result){
    die('SQL Error: ' . $conn->error);
}

$car = $result->fetch_assoc();

if(!$car){
    die('Car not found');
}


/* Images */
$images = [];

if(!empty($car['images'])){
  $images = explode(",", $car['images']);
} else {
  $images[] = "default-car.jpg";
}

/* Colors */
$colors = [];

if(!empty($car['colors'])){
  $colors = explode(",", $car['colors']);
}

/* Fetch reviews */
$reviews = $conn->query("
SELECT r.*, u.name
FROM reviews r
JOIN users u ON r.buyer_id = u.id
WHERE r.car_id='$car_id'
ORDER BY r.id DESC
");

$ratingData = $conn->query("
SELECT
COUNT(*) AS total_reviews,
ROUND(AVG(rating),1) AS avg_rating
FROM reviews
WHERE car_id='$car_id'
")->fetch_assoc();

$avgRating = $ratingData['avg_rating'] ?? 0;
$totalReviews = $ratingData['total_reviews'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($car['title']) ?></title>
<link rel="icon" href="favicon.ico">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:'Poppins', sans-serif;
  background:#eef2f9;
}

.container{
  max-width:1250px;
  margin:auto;
  padding:30px;
}

/* MAIN PRODUCT CARD */
.product{
  display:flex;
  gap:50px;
  background:#ffffff;
  padding:35px;
  border-radius:22px;
  box-shadow:0 20px 60px rgba(0,0,0,0.08);
}

/* IMAGE GALLERY */
.gallery{width:45%;}

.main-image img{
  width:100%;
  height:380px;
  object-fit:cover;
  border-radius:16px;
}

.thumb-row{
  display:flex;
  gap:12px;
  margin-top:15px;
}

.thumb-row img{
  width:90px;
  height:70px;
  border-radius:10px;
  object-fit:cover;
  cursor:pointer;
  opacity:.7;
  transition:.3s;
}

.thumb-row img:hover{
  opacity:1;
  transform:scale(1.05);
}

.thumb-row img.active{
  opacity:1;
  border:2px solid #ff9f00;
}

/* DETAILS */
.details{
  flex:1;
}

.details h1{
  margin:0;
  font-size:40px;
  font-weight:600;
  letter-spacing:.5px;
  color:black;
}

.price{
  font-size:24px;
  color:#e10600;
  font-weight:700;
  margin:12px 0;
}

/* SPEC GRID */
.specs{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:12px;
  margin-top:15px;
}

.spec{
  background:#f6f9ff;
  padding:10px 14px;
  border-radius:10px;
  font-size:14px;
}

.spec b{
  color:#0b3d91;
}

/* COLORS */
.color-row{
  display:flex;
  gap:12px;
  margin:10px 0;
}

.color-dot{
  width:30px;
  height:30px;
  border-radius:50%;
  border:0.2px solid #353333;
}

/* EMI BOX */
.emi-box{
  margin-top:20px;
  background:#f1f6ff;
  padding:18px;
  border-radius:14px;
  border:1px solid #d8e3ff;
}

.emi-box h4{
  margin-top:0;
}

.emi-box input{
  width:90%;
  padding:10px;
  margin:8px 0;
  border-radius:10px;
  border:1px solid #cfd7ff;
}

.emi-box select{
  width:95%;
  padding:10px;
  margin:8px 0;
  border-radius:10px;
  border:1px solid #cfd7ff;
}
.emi-box button{
  background:#0b3d91;
  color:white;
  padding:10px;
  border:none;
  border-radius:10px;
  width:95%;
  cursor:pointer;
}

/* BUY BUTTON */
.buy-btn{
  background:linear-gradient(135deg,#ff9f00,#ff6600);
  padding:14px 26px;
  border-radius:12px;
  color:white;
  text-decoration:none;
  display:inline-block;
  margin-top:20px;
  font-weight:600;
  transition:.3s;
}

.buy-btn:hover{
  transform:translateY(-3px);
}

/* COMMENT SECTION */
.comment-box{
  margin-top:30px;
  background:#fff;
  padding:25px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.06);
}

.comment{
  border-bottom:1px solid #eee;
  padding:12px 0;
}

.comment:last-child{
  border:none;
}

.comment b{
  color:#0b3d91;
}
.comment-box a{
  color:red;
  text-decoration: none;
}
.comment-box a:hover{
  color: black;
  text-decoration: none;
}

textarea{
  width:100%;
  padding:12px;
  border-radius:12px;
  border:1px solid #ccd5ff;
  margin:10px 0;
}

select{
  padding:10px;
  border-radius:10px;
}

button{
  padding:10px 16px;
  border:none;
  border-radius:10px;
  background:#0b3d91;
  color:white;
  cursor:pointer;
}

@media(max-width:900px){
  .product{flex-direction:column;}
  .gallery{width:100%;}
}
.stars{
  color:#ff9f00;
  font-size:22px;
  letter-spacing:2px;
}

.services{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:12px;
  margin-top:10px;
}

.service{
  background:#f6f9ff;
  padding:12px;
  border-radius:10px;
  font-weight:600;
}

.rating-bar{
  height:14px;
  background:#e5ecff;
  border-radius:10px;
  overflow:hidden;
  margin-top:8px;
}

.rating-fill{
  height:100%;
  background:linear-gradient(90deg,#00c853,#b2ff59);
}


</style>

</head>
<body>
<div class="container">
<div class="product">

<!-- IMAGE GALLERY -->
<div class="gallery">

<div class="main-image">
  <img id="mainImage" src="uploads/<?= $images[0] ?>">
</div>

<div class="thumb-row">
<?php foreach($images as $img): ?>
  <img src="uploads/<?= $img ?>" 
       onclick="changeImage(this)">
<?php endforeach; ?>
</div>

<!-- EMI -->
<div class="emi-box">
<h4>EMI Calculator</h4>

<input type="number" id="down" placeholder="Down Payment">
<select id="months">
  <option value="12">12 Months</option>
  <option value="24">24 Months</option>
  <option value="36">36 Months</option>
  <option value="48">48 Months</option>
</select>

<button onclick="calcEMI(<?= $car['price'] ?>)">Calculate EMI</button>

<p id="emiResult"></p>
</div>

</div>

<!-- DETAILS -->
<div class="details">

<h1><?= htmlspecialchars($car['title']) ?></h1>

<div class="price">₹<?= number_format($car['price']) ?></div>


<div class="specs">
  <div class="spec"><b>Brand:</b> <?= $car['brand'] ?></div>
  <div class="spec"><b>Year:</b> <?= $car['year'] ?></div>
  <div class="spec"><b>Fuel:</b> <?= $car['fuel'] ?></div>
  <div class="spec"><b>Kilometers:</b> <?= $car['km'] ?> KM</div>
</div>

<?php if(count($colors)>0): ?>
<p id="selectedColor" style="font-weight:600;color: black;">
  Selected Color: <?= htmlspecialchars($colors[0]) ?>
</p>
<div class="color-row">
<?php foreach($colors as $i => $c): ?>
  <div class="color-dot"
       data-color="<?= htmlspecialchars($c) ?>"
       onclick="selectColor(this)"
       style="background:<?= strtolower($c) ?>; <?= $i==0?:'' ?>">
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<h4>Description</h4>
<p><?= nl2br(htmlspecialchars($car['description'])) ?></p>

<a href="buy.php?id=<?= $car['id'] ?>" class="buy-btn">Book This Car</a>
<div class="comment-box">

<h3>We Provide</h3>

<div class="services">

  <div class="service">
    🛡 Cheap Insurance Assistance
  </div>

  <div class="service">
    🔧 24 Hour Vehicle Inspection
  </div>

  <div class="service">
    📞 24/7 Customer Support
  </div>

  <div class="service">
    🚚 Doorstep Delivery Available
  </div>

</div>

</div>

</div>
</div>

<div class="comment-box">

<h3>Seller Details</h3>

<p><b>Name:</b> <?= htmlspecialchars($car['seller_name'] ?? 'Unknown Seller') ?></p>

<p><b>Location:</b> 
   <?= htmlspecialchars(($car['city'] ?? '') . ', ' . ($car['state'] ?? '')) ?>
</p>

<a href="seller_profile.php?id=<?= $car['seller_id'] ?>"
   style="padding:10px 15px;background:#0b3d91;color:white;
   border-radius:10px;text-decoration:none;">
   View Seller Profile
</a>

</div>

<div class="comment-box">

<h3>Seller Trust Score</h3>

<div class="rating-bar">
  <div class="rating-fill" style="width:92%"></div>
</div>

<p style="margin-top:8px;">
⭐ 4.6/5 based on past deliveries
</p>

<small style="color:#666;">
✔ Trusted Seller  
✔ On-time Delivery  
✔ Verified Documents  
</small>

</div>



    <!-- COMMENTS -->
     <div class="comment-box">

<h2>Customer Ratings</h2>

<div style="display:flex;align-items:center;gap:20px;">

<div style="font-size:55px;font-weight:700;color:#ff9f00;">
<?= $avgRating ?>
</div>

<div>
<div class="stars">
<?= str_repeat("⭐", round($avgRating)) ?>
</div>

<p><?= $totalReviews ?> Reviews</p>
</div>

</div>

</div>

    
    <div class="comment-box">
    
    <h3>User Reviews</h3>
    <?php if($reviews->num_rows == 0): ?>
        <p style="color:#666">No reviews yet. Be the first to review this car!</p>
    <?php endif; ?>

    <?php if(isset($_SESSION['user_id'])): ?>

    <form action="submit_comment.php" method="POST">

      <input type="hidden" name="car_id" value="<?= $car_id ?>">

      <textarea name="comment" required 
                placeholder="Share your experience with this car..."></textarea>

      <button>Post Comment</button>

    </form>

    <?php else: ?>

    <p style="color:red;font-weight:600;">
      Please <a href="login.php">Login</a> to post a review.
    </p>

    <?php endif; ?>


    <?php while($r = $reviews->fetch_assoc()): ?>
  <div class="comment">

  <div style="display:flex;justify-content:space-between;">
    <b><?= htmlspecialchars($r['name']) ?></b>

    <span style="color:#ff9f00;">
      <?= str_repeat("⭐",$r['rating']) ?>
    </span>
  </div>

  <p><?= htmlspecialchars($r['review']) ?></p>

  <small style="color:#777">
  <?= date("d M Y", strtotime($r['created_at'])) ?>
  </small>
</div>
<?php endwhile; ?>
</div>
<script>
function changeImage(el){
  document.getElementById("mainImage").src = el.src;
}

function calcEMI(price){
  let down = document.getElementById("down").value || 0;
  let months = document.getElementById("months").value;

  let loan = price - down;
  let rate = 0.10/12;

  let emi = loan * rate * Math.pow(1+rate,months) / (Math.pow(1+rate,months)-1);

  document.getElementById("emiResult").innerHTML =
    "Monthly EMI: ₹" + Math.round(emi);
}

function selectColor(el){
  document.querySelectorAll(".color-dot").forEach(d=>{
    d.style.border="2px solid #fff";
  });

  el.style.border="3px solid #000";

  let color = el.getAttribute("data-color");
  document.getElementById("selectedColor").innerText =
      "Selected Color: " + color;
}


</script>

</body>
</html>
