<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
  header("Location:index.php");
  exit;
}

$user_id = $_SESSION['user_id'];

/* ===== CHECK IF ACCOUNT PROFILE IS COMPLETE ===== */

$profile = $conn->query("
SELECT phone, street, locality, pincode, gender 
FROM users 
WHERE id='$user_id'
")->fetch_assoc();

if(
    empty($profile['phone']) ||
    empty($profile['street']) ||
    empty($profile['locality']) ||
    empty($profile['pincode']) ||
    empty($profile['gender'])
){
    echo "<script>
        alert('Please complete your account profile details first before adding a car.');
        window.location.href='account.php?tab=settings';
    </script>";
    exit;
}

/* ===== Seller verification check ===== */

$check = $conn->query("
SELECT verification_status 
FROM seller_details 
WHERE user_id='$user_id'
")->fetch_assoc();

if(!$check || $check['verification_status'] !== 'verified'){
   die('Your seller account is not verified yet.');
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add New Car</title>
<link rel="icon" href="favicon.ico">
<style>body {
  margin: 0;
  background: #f2f6fb;
  font-family: 'Segoe UI', system-ui;
  color: #111;
}

.page-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}

.upload-card {
  background: #ffffff;
  padding: 35px;
  border-radius: 18px;
  max-width: 900px;
  width: 100%;
  box-shadow: 0 10px 40px rgba(0,0,0,0.1);
  border: 1px solid #e5eaf1;
}

.title {
  text-align: center;
  margin-bottom: 30px;
  font-size: 26px;
  color: #0b3d91;
}

/* FORM STYLES */

.car-form label{
  display: block;
  margin-top: 14px;
  font-weight: 600;
  font-size: 14px;
  color: #333;
}

.car-form input,.grid-2 select,
.car-form textarea {
  width: 90%;
  padding: 12px 8px;
  margin-top: 6px;
  border-radius: 10px;
  border: 1px solid #ccd5e1;
  background: #fafcff;
  color: #111;
  outline: none;
  transition: .3s;
  font-size: 15px;
}

.grid-2 select{
  display: block;
  margin-top: 10px;
  font-weight: 600;
  font-size: 14px;
  color: #333;
}
.car-form textarea {
  min-height: 110px;
  resize: vertical;
}

.car-form input:focus,
.car-form textarea:focus {
  border-color: #0072ff;
  box-shadow: 0 0 8px rgba(0,114,255,0.2);
}

.grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 8px;
}

.hint {
  font-size: 12px;
  color: #555;
  margin-top: 5px;
}

/* UPLOAD ZONE */

.drop-zone{
  border:2px dashed #cfd8e3;
  padding:35px;
  text-align:center;
  border-radius:12px;
  cursor:pointer;
  transition:.3s;
  background:#f8fbff;
  margin-top:10px;
  color:#555;
}

.drop-zone.drag{
  background:rgba(0,114,255,0.08);
  border-color:#0072ff;
}

.preview-grid{
  display:flex;
  gap:12px;
  margin-top:14px;
  flex-wrap:wrap;
}

.preview-grid img{
  width:120px;
  height:90px;
  object-fit:cover;
  border-radius:10px;
  border:2px solid #dbe3ef;
  cursor:grab;
}

/* COLOR PICKER */

.color-options{
  display:flex;
  gap:10px;
  margin:12px 0;
}

.color-options span{
  width:30px;
  height:30px;
  border-radius:50%;
  cursor:pointer;
  border:2px solid transparent;
  transition:.2s;
}

.color-options span.active{
  border-color:#0072ff;
  transform:scale(1.1);
}

/* PROGRESS */

.progress-wrapper{
  width:100%;
  background:#e9edf4;
  border-radius:10px;
  margin-top:12px;
  overflow:hidden;
  height:12px;
  display:none;
}

#progressBar{
  width:0%;
  height:100%;
  background:linear-gradient(90deg,#0072ff,#00c6ff);
  transition:.2s;
}


/* BUTTON */

.publish-btn{
  margin-top:25px;
  width:100%;
  padding:14px;
  border:none;
  border-radius:10px;
  background:linear-gradient(135deg,#0072ff,#00c6ff);
  color:white;
  font-size:16px;
  cursor:pointer;
  transition:.3s;
  font-weight:600;
}

.publish-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 20px rgba(0,114,255,0.25);
}

/* SUCCESS */

.success-box{
  margin-top:15px;
  padding:12px;
  background:#e8fff0;
  border:1px solid #2ecc71;
  text-align:center;
  border-radius:10px;
  animation: pop .5s ease;
  color:#0a5c2c;
}

.hidden{display:none;}

.counter{
  font-size:12px;
  float:right;
  color:#555;
}

@keyframes pop{
  from{transform:scale(.8);opacity:0;}
  to{transform:scale(1);opacity:1;}
}

@media(max-width:700px){
  .grid-2 {
    grid-template-columns: 1fr;
  }
}
</style>
</head>
<body>
<div class="page-wrapper">

<div class="upload-card">

  <h1 class="title">🚗 Upload New Car</h1>

  <form id="carForm" action="save-car.php" method="POST" enctype="multipart/form-data" class="car-form">

  <div class="grid-2">
    <div>
      <label>Car Model</label>
      <input type="text" name="title" maxlength="40" required>
      <div class="hint">Max 40 characters</div>
    </div>

    <div>
      <label>Brand</label>
      <input type="text" name="brand" maxlength="20" required>
      <div class="hint">Max 20 characters</div>
    </div>
  </div>

  <div class="grid-2">
    <div>
      <label>Manufacturing Year</label>
      <input type="number" name="year" min="1990" max="2026" required>
      <div class="hint">Between 1990 - 2026</div>
    </div>
    <div>
      <label>Price (₹)</label>
      <div style="display:flex;gap:10px;">
        <input type="number" id="priceValue" min="1" required style="width:60%;">
        <select id="priceUnit" style="width:30%;">
          <option value="1000">Thousand</option>
          <option value="100000">Lakh</option>
          <option value="10000000">Crore</option>
        </select>
      </div>
      <input type="hidden" name="price" id="finalPrice">
      <div class="hint">₹10,000 to ₹5 Crore</div>
    </div>
  </div>

  <div class="grid-2">
    <div>
      <label>Kilometers Driven</label>
      <input type="number" name="km" min="0" max="500000" required>
    </div>

    <div>
      <label>Fuel Type</label>
      <select name="fuel" required style="width:90%;padding:12px;border-radius:10px;">
        <option value="">Select Fuel Type</option>
        <option value="Petrol">Petrol</option>
        <option value="Diesel">Diesel</option>
        <option value="CNG">CNG</option>
        <option value="EV">Electric (EV)</option>
      </select>
    </div>
  </div>

  <label>Description <span class="counter" id="descCount">0/300</span></label>
  <textarea name="description" id="descBox" maxlength="300"></textarea>
  <div class="hint">Max 300 characters allowed</div>
 
  <label>Known Issues / Faults (Optional)</label>
  <textarea name="faults" maxlength="300"
  placeholder="Mention any issues in car (optional)"></textarea>

    <!-- COLOR PICKER -->
    <div class="color-section">
      <label>🎨 Available Colors</label>

      <div class="color-options">
        <span data-color="Red" style="background:red"></span>
        <span data-color="Black" style="background:black"></span>
        <span data-color="White" style="background:white"></span>
        <span data-color="Blue" style="background:blue"></span>
        <span data-color="Silver" style="background:silver"></span>
        <span data-color="Grey" style="background:grey"></span>
        <span data-color="Yellow" style="background:yellow"></span>
      </div>

      <input type="hidden" name="colors" id="colorInput">
    </div>

    <!-- IMAGE UPLOAD -->
    <div class="upload-section">
      <label>📸 Car Images</label>
      <div id="dropZone" class="drop-zone">
         Drag & Drop Images Here or Click to Upload
         <input type="file" id="fileInput" name="images[]" multiple accept="image/*" hidden>
      </div>
      <p class="hint">Max 4 images allowed. Drag to reorder.</p>
      <div id="preview" class="preview-grid"></div>
      <div class="progress-wrapper">
        <div id="progressBar"></div>
      </div>
    </div> 
    <button type="submit" class="publish-btn">🚀 Publish Car</button>
  </form>
  <div id="successBox" class="success-box hidden">
     🎉 Car Uploaded Successfully!
  </div>
</div>
</div>

<script>
const dropZone = document.getElementById("dropZone");
const fileInput = document.getElementById("fileInput");
const preview = document.getElementById("preview");
const progressBar = document.getElementById("progressBar");
const progressWrapper = document.querySelector(".progress-wrapper");
const form = document.getElementById("carForm");

let filesArray = [];
let dragIndex = 0;

document.getElementById("carForm").addEventListener("submit", function(e){
  let value = document.getElementById("priceValue").value;
  let unit = document.getElementById("priceUnit").value;
  document.getElementById("finalPrice").value = value * unit;
});


// Drag & Drop
dropZone.addEventListener("click", () => fileInput.click());

dropZone.addEventListener("dragover", e => {
  e.preventDefault();
  dropZone.classList.add("drag");
});

dropZone.addEventListener("dragleave", () => {
  dropZone.classList.remove("drag");
});

dropZone.addEventListener("drop", e => {
  e.preventDefault();
  dropZone.classList.remove("drag");
  handleFiles(e.dataTransfer.files);
});

fileInput.addEventListener("change", () => {
  handleFiles(fileInput.files);
});

// Description Counter
const descBox = document.getElementById("descBox");
const descCount = document.getElementById("descCount");

descBox.addEventListener("input", () => {
  const len = descBox.value.length;
  descCount.innerText = len + "/300";

  if(len > 300){
    descCount.style.color = "red";
    descBox.style.borderColor = "red";
  } else {
    descCount.style.color = "#555";
    descBox.style.borderColor = "#ccd5e1";
  }
});

// Handle Files
function handleFiles(files) {

  if (filesArray.length + files.length > 4) {
    alert("Maximum 4 images allowed");
    return;
  }

  for (let file of files) {
    filesArray.push(file);
  }

  renderPreview();
}

// Render Preview with Reorder + Delete
function renderPreview() {

  preview.innerHTML = "";

  filesArray.forEach((file, index) => {

    let wrapper = document.createElement("div");
    wrapper.style.position = "relative";

    let img = document.createElement("img");
    img.src = URL.createObjectURL(file);
    img.draggable = true;

    // Drag reorder
    img.ondragstart = () => dragIndex = index;
    img.ondragover = e => e.preventDefault();

    img.ondrop = () => {
      let temp = filesArray[index];
      filesArray[index] = filesArray[dragIndex];
      filesArray[dragIndex] = temp;
      renderPreview();
    };

    // Delete button
    let del = document.createElement("span");
    del.innerHTML = "✖";
    del.style.position = "absolute";
    del.style.top = "4px";
    del.style.right = "6px";
    del.style.background = "rgba(255,0,0,0.9)";
    del.style.color = "white";
    del.style.padding = "2px 6px";
    del.style.borderRadius = "50%";
    del.style.cursor = "pointer";
    del.style.fontSize = "12px";

    del.onclick = function () {
      filesArray.splice(index, 1);
      renderPreview();
    };

    wrapper.appendChild(img);
    wrapper.appendChild(del);
    preview.appendChild(wrapper);
  });
}

// Color Picker
let selectedColors = [];

document.querySelectorAll(".color-options span").forEach(dot => {

  dot.addEventListener("click", () => {

    const color = dot.dataset.color;

    if (selectedColors.includes(color)) {
      selectedColors = selectedColors.filter(c => c !== color);
      dot.classList.remove("active");
    } else {
      selectedColors.push(color);
      dot.classList.add("active");
    }

    document.getElementById("colorInput").value = selectedColors.join(",");
  });

});

// Upload with Progress
form.addEventListener("submit", function (e) {

  // VALIDATIONS FIRST
  if (filesArray.length === 0) {
    alert("At least 1 image is required");
    e.preventDefault();
    return;
  }

  if (selectedColors.length === 0) {
    alert("Please select at least one color");
    e.preventDefault();
    return;
  }

  e.preventDefault();

  let formData = new FormData(form);

  filesArray.forEach(file => {
    formData.append("images[]", file);
  });

  let xhr = new XMLHttpRequest();

  xhr.open("POST", "save-car.php");

  // Show progress bar
  progressWrapper.style.display = "block";

  xhr.upload.onprogress = function (e) {
    if (e.lengthComputable) {
      let percent = Math.round((e.loaded / e.total) * 100);
      progressBar.style.width = percent + "%";
    }
  };

  xhr.onload = function () {

  if (xhr.status === 200 && xhr.responseText.trim() === "success") {

    progressBar.style.width = "100%";

    document.getElementById("successBox").classList.remove("hidden");
    document.getElementById("successBox").innerHTML =
      "✅ Car added successfully! Redirecting to dashboard...";

    // redirect after 30 seconds
    setTimeout(() => {
      window.location = "seller-dashboard.php";
    }, 30000);

  } else {

    progressWrapper.style.display = "none";
    progressBar.style.width = "0%";

    alert("❌ Upload failed. Please try again.");
  }
};

  xhr.onerror = function () {
    alert("Connection error during upload.");
  };

  xhr.send(formData);
});
</script>

</body>
</html>

