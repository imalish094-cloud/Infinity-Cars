<?php
session_start();
include 'db.php';

$order_id = intval($_GET['order_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Leave Review</title>
<link rel="icon" href="favicon.ico">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Poppins, sans-serif;
    background:linear-gradient(135deg,#050510,#0f172a);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
}

/* CARD */
.review-card{
    width:420px;
    background:#0f172a;
    padding:35px;
    border-radius:18px;
    box-shadow:0 25px 60px rgba(0,0,0,0.6);
    border:1px solid rgba(255,255,255,0.05);
    text-align:center;
}

/* TITLE */
.review-card h2{
    margin-bottom:20px;
    font-weight:600;
    color:#7dd3fc;
}

/* LABEL */
label{
    display:block;
    text-align:left;
    margin-bottom:6px;
    font-size:14px;
    color:#9ca3af;
}

/* SELECT */
select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:none;
    background:#0b1221;
    color:white;
    font-size:15px;
}

/* TEXTAREA */
textarea{
    width:100%;
    height:120px;
    padding:12px;
    border-radius:10px;
    border:none;
    background:#0b1221;
    color:white;
    font-size:14px;
    resize:none;
}

textarea:focus, select:focus{
    outline:none;
    border:1px solid #2563eb;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    margin-top:18px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(37,99,235,0.4);
}

/* STAR LOOK */
.rating-stars{
    margin-bottom:15px;
    font-size:22px;
    color:#facc15;
}

/* RESPONSIVE */
@media(max-width:500px){
    .review-card{
        width:90%;
        padding:25px;
    }
}

</style>
</head>

<body>

<div class="review-card">

  <h2>⭐ Leave Your Review</h2>

    <form method="POST" action="save_review.php">
    <input type="hidden" name="order_id" value="<?= $order_id ?>">

    <label>Rating</label>
    <select name="rating">
      <option value="5">★★★★★ Excellent</option>
      <option value="4">★★★★☆ Very Good</option>
      <option value="3">★★★☆☆ Good</option>
      <option value="2">★★☆☆☆ Fair</option>
      <option value="1">★☆☆☆☆ Poor</option>
    </select>

    <br><br>

    <label>Your Review</label>
    <textarea name="review" placeholder="Share your experience with this car..."></textarea>

    <button type="submit">Submit Review</button>
  </form>

</div>

</body>
</html>