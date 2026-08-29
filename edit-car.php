<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
    exit;
}

$id = $_GET['id'];

$car = $conn->query("SELECT * FROM cars WHERE id='$id'")->fetch_assoc();

if(!$car){
  die("Car Not Found");
}

$existingColors = explode(",", $car['colors']);
$existingImages = explode(",", $car['images']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Car</title>
<link rel="icon" href="favicon.ico">
<style>
body{
  margin:0;
  background:#f2f6fb;
  font-family:'Segoe UI';
}

.wrapper{
  display:flex;
  justify-content:center;
  padding:40px;
}

.card{
  background:white;
  padding:30px;
  border-radius:16px;
  width:950px;
  box-shadow:0 10px 40px rgba(0,0,0,0.1);
}

h2{
  text-align:center;
  color:#0b3d91;
  margin-bottom:25px;
}

label{
  display:block;
  margin-top:12px;
  font-weight:600;
}

input, textarea, select{
  width:95%;
  padding:10px;
  margin-top:5px;
  border-radius:8px;
  border:1px solid #ccc;
}

.grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:15px;
}

.btn{
  margin-top:20px;
  width:100%;
  padding:12px;
  background:#2563eb;
  color:white;
  border:none;
  border-radius:10px;
  cursor:pointer;
}

.color-options{
  display:flex;
  gap:10px;
  margin-top:10px;
}

.color-options span{
  width:30px;
  height:30px;
  border-radius:50%;
  cursor:pointer;
  border:2px solid transparent;
}

.color-options span.active{
  border-color:#2563eb;
}

/* IMAGE STYLES */

.preview{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-top:10px;
}

.preview img{
  width:120px;
  height:90px;
  border-radius:10px;
  object-fit:cover;
}

.remove{
  background:red;
  color:white;
  border:none;
  padding:4px 8px;
  border-radius:6px;
  cursor:pointer;
}

.drop-zone{
  border:2px dashed #ccc;
  padding:20px;
  text-align:center;
  border-radius:10px;
  margin-top:10px;
  cursor:pointer;
}

.hint{
  font-size:12px;
  color:#666;
}

.imgBox{
  position:relative;
  display:inline-block;
  margin:5px;
}

.imgBox img{
  width:120px;
  height:90px;
  border-radius:10px;
  object-fit:cover;
  cursor:grab;
}

.imgBox .remove{
  position:absolute;
  top:3px;
  right:3px;
  background:red;
  color:white;
  border:none;
  padding:2px 6px;
  border-radius:50%;
  cursor:pointer;
}

</style>
</head>

<body>

<div class="wrapper">

<div class="card">

<h2>Edit Car Details</h2>

<form action="update-car.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $id ?>">

<div class="grid">

<div>
<label>Title</label>
<input name="title" value="<?= $car['title'] ?>" required>
</div>

<div>
<label>Brand</label>
<input name="brand" value="<?= $car['brand'] ?>" required>
</div>

</div>


<div class="grid">

<div>
<label>Year</label>
<input type="number" name="year" value="<?= $car['year'] ?>" required>
</div>

<div>
<label>Fuel</label>

<select name="fuel" required>
<option <?= $car['fuel']=="Petrol"?"selected":"" ?>>Petrol</option>
<option <?= $car['fuel']=="Diesel"?"selected":"" ?>>Diesel</option>
<option <?= $car['fuel']=="CNG"?"selected":"" ?>>CNG</option>
<option <?= $car['fuel']=="EV"?"selected":"" ?>>EV</option>
</select>

</div>

</div>



<div class="grid">

<div>
<label>Price (Current: ₹<?= number_format($car['price']) ?>)</label>

<div style="display:flex;gap:10px;">

<input type="number" id="priceValue">

<select id="priceUnit">
<option value="1000">Thousand</option>
<option value="100000">Lakh</option>
<option value="10000000">Crore</option>
</select>

</div>

<input type="hidden" name="price" id="finalPrice" value="<?= $car['price'] ?>">

</div>

<div>
<label>KM Driven</label>
<input name="km" value="<?= $car['km'] ?>" required>
</div>

</div>


<label>Description</label>
<textarea name="description" maxlength="500"><?= $car['description'] ?></textarea>


<label>Known Issues (Optional)</label>
<textarea name="faults"><?= $car['faults'] ?></textarea>



<label>Available Colors</label>

<div class="color-options">

<?php
$colors = ["Red","Black","White","Blue","Silver","Grey","Yellow"];

foreach($colors as $c){
  $active = in_array($c,$existingColors) ? "active" : "";
  echo "<span class='$active' data-color='$c' style='background:$c'></span>";
}
?>

</div>

<input type="hidden" name="colors" id="colorInput" value="<?= $car['colors'] ?>">



<hr style="margin:25px 0;">


<h3>Car Images</h3>
<p class="hint">Maximum 4 images allowed in total (existing + new)</p>
<div class="preview" id="existingPreview">
<?php foreach($existingImages as $index => $img): ?>

<div class="imgBox" draggable="true">

  <img src="uploads/<?= $img ?>">

  <input type="hidden" name="old_images[]" value="<?= $img ?>">

  <button type="button" class="remove"
    onclick="removeExisting(this)">
    ✖
  </button>

</div>

<?php endforeach; ?>
</div>

<div class="drop-zone" onclick="document.getElementById('fileInput').click()">
Click to add new images (optional)
<input type="file" id="fileInput" name="new_images[]" multiple hidden>
</div>


<div id="newPreview" class="preview"></div>


<button class="btn">Update Car</button>

</form>

</div>
</div>


<script>
let selected = document.getElementById("colorInput").value.split(",");

document.querySelectorAll(".color-options span").forEach(dot => {

  dot.addEventListener("click", function(){

    let color = this.dataset.color;

    if(selected.includes(color)){
      selected = selected.filter(c => c !== color);
      this.classList.remove("active");
    }else{
      selected.push(color);
      this.classList.add("active");
    }

    document.getElementById("colorInput").value = selected.join(",");
  });

});


// PRICE CALCULATION
document.querySelector("form").addEventListener("submit", function(e){

  // VALIDATE MAX 4 IMAGES BEFORE SUBMIT
  let existing = document.querySelectorAll("#existingPreview .imgBox").length;

  if(existing + newFiles.length > 4){
    alert("Maximum 4 images allowed in total!");
    e.preventDefault();
    return;
  }

  let val = document.getElementById("priceValue").value;

  if(val){
    let unit = document.getElementById("priceUnit").value;
    document.getElementById("finalPrice").value = val * unit;
  }

});



// ===== EXISTING IMAGE DELETE =====
function removeExisting(btn){
  btn.parentElement.remove();
}



// ===== NEW IMAGE PREVIEW WITH DELETE + MAX LIMIT =====

let newFiles = [];

document.getElementById("fileInput").addEventListener("change", function(){

  let existing = document.querySelectorAll("#existingPreview .imgBox").length;

  let selectedFiles = Array.from(this.files);

  if(existing + newFiles.length + selectedFiles.length > 4){
    alert("You can upload only 4 images in total.");
    this.value = "";
    return;
  }

  for(let file of selectedFiles){
    newFiles.push(file);
  }

  renderNewPreview();
});



function renderNewPreview(){

  let preview = document.getElementById("newPreview");
  preview.innerHTML = "";

  newFiles.forEach((file, index) => {

    let box = document.createElement("div");
    box.className = "imgBox";

    let img = document.createElement("img");
    img.src = URL.createObjectURL(file);

    let btn = document.createElement("button");
    btn.type = "button";
    btn.className = "remove";
    btn.innerHTML = "✖";

    btn.onclick = () => {
      newFiles.splice(index,1);
      renderNewPreview();
    };

    box.appendChild(img);
    box.appendChild(btn);
    preview.appendChild(box);

  });

}



// ===== DRAG DROP REORDER EXISTING IMAGES =====

let dragSrc;

document.querySelectorAll("#existingPreview .imgBox").forEach(box => {

  box.addEventListener("dragstart", function(){
    dragSrc = this;
  });

  box.addEventListener("dragover", function(e){
    e.preventDefault();
  });

  box.addEventListener("drop", function(){

    if(dragSrc !== this){

      let parent = document.getElementById("existingPreview");

      parent.insertBefore(dragSrc, this);

    }

  });

});

</script>

</body>
</html>
