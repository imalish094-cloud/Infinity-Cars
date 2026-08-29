<?php
session_start();
include_once 'db.php';

/* Fetch active cars from database */
$cars = [];

$stmt = $conn->prepare("SELECT * FROM cars WHERE status = 'active'");
if(!$stmt){
    die("SQL Error: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

    $images = $row['images'] ?? '';
  $imgPath = "images/default-car.jpg"; // fallback
  if (!empty($images)) {

      $imgArray = explode(",", $images);

      $firstImage = trim($imgArray[array_rand($imgArray)]);
      if (filter_var($firstImage, FILTER_VALIDATE_URL)) {
          $imgPath = $firstImage;
      } else {
          if (file_exists("uploads/" . $firstImage)) {
              $imgPath = "uploads/" . $firstImage;
          } elseif (file_exists("images/" . $firstImage)) {
              $imgPath = "images/" . $firstImage;
          }
      }
  }


    $cars[] = [
        "id"    => (int)$row['id'],
        "name"  => $row['title'],
        "brand"=> $row['brand'],
        "body" => "SUV",
        "fuel" => $row['fuel'],
        "price"=> (int)$row['price'],
        "year" => (int)$row['year'],
        "km"   => ($row['km'] ?? 0) . " km",
        "img"  => [$imgPath],
        "desc" => $row['description']
    ];
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="collection.css">
    <link rel="icon" href="favicon.ico">
</head>
<body>
    <div class="infinity">
      <!--------------- Navbar----------------- -->
      <?php include 'navbar.php'; ?>
   
    <section class="hero-video">
    <video autoplay muted loop playsinline>
      <source src="partner/head.mp4" type="video/mp4">
    </video>
  </section>


    <header>
      <div class="logo" aria-hidden>I</div>
      <h1>Infity Cars - The Choice Of Elites</h1>
      <div class="tag">
        <div class="muted">Explore • Filter • Compare</div>
      </div>
    </header>

    <main class="page">

      <!-- ===== Horizontal Filter Bar ===== -->
      <div class="filter-bar" role="region" aria-label="Filters">
        <div class="filter-group">
          <div class="search" title="Search">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M21 21l-4.35-4.35" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="11" cy="11" r="6" stroke="white" stroke-width="2"/></svg>
            <input id="q" placeholder="Search model, features..." aria-label="Search cars">
          </div>

          <div class="chip" id="brandBtn" title="Brand">Brand ▾</div>

          <div class="chip" id="bodyBtn" title="Body">Body ▾</div>
          <small class="muted">Price (₹)</small>
          <div class="range" title="Price range">
            <small class="muted">₹</small>
            <input id="minPrice" type="number" placeholder="min" style="width:90px;padding:6px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#fff;">
            <span class="muted">—</span>
            <input id="maxPrice" type="number" placeholder="max" style="width:90px;padding:6px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#fff;">
          </div>
            
          <small class="muted">Year</small>
          <div class="range" title="Year range">
            <input id="minYear" type="number" placeholder="from" style="width:80px;padding:6px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#fff;">
            <span class="muted">—</span>
            <input id="maxYear" type="number" placeholder="to" style="width:80px;padding:6px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.03);color:#fff;">
          </div>
        </div>

        <div style="margin-left:auto;display:flex;gap:10px;align-items:center;">
          <select id="fuelFilter" class="sort" title="Fuel">
            <option value="all">Fuel: All</option>
            <option>Petrol</option>
            <option>Diesel</option>
            <option>EV</option>
          </select>

          <select id="sort" class="sort" title="Sort by">
            <option value="relevance">Sort: Relevance</option>
            <option value="lh">Price: Low → High</option>
            <option value="hl">Price: High → Low</option>
            <option value="new">Newest</option>
          </select>

          <button id="clearBtn" class="btn" title="Clear filters">Reset</button>
        </div>
      </div>

      <!-- ===== Hidden panels: Brand / Body (expandable popups) ===== -->
      <div id="panels" style="display:flex;gap:14px;margin-bottom:14px;">
        <div id="brandPanel" class="panel hidden" style="background:var(--panel);padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.03);">
          <div style="display:flex;gap:8px;flex-wrap:wrap;max-width:1000px;">
            <!-- Brand checkboxes will be injected -->
          </div>
        </div>
        <div id="bodyPanel" class="panel hidden" style="background:var(--panel);padding:12px;border-radius:10px;border:1px solid rgba(255,255,255,0.03);">
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <!-- Body chips -->
            <button class="chip bodyChip" data-val="SUV">SUV</button>
            <button class="chip bodyChip" data-val="Sedan">Sedan</button>
            <button class="chip bodyChip" data-val="Hypercar">Hypercar</button>
            <button class="chip bodyChip" data-val="Coupe">Coupe</button>
            <button class="chip bodyChip" data-val="MPV">MPV</button>
          </div>
        </div>
      </div>

      <!-- ===== Grid ===== -->
      <div id="grid" class="grid" aria-live="polite"></div>

      <div class="pager">
        <button id="prev" class="btn">Prev</button>
        <div id="pageInfo" class="muted">Page 1</div>
        <button id="next" class="btn primary">Next</button>
      </div>

    </main>

      <!-- ===== Modal: Car Details ===== -->
  <div id="modal" class="modal" role="dialog" aria-modal="true" aria-hidden="true">
    <button class="close-btn" id="modalClose" aria-label="Close">✕</button>
    <div class="modal-card">
      <div class="modal-media" id="modalMedia">
        <!-- carousel image -->
      </div>
      <div class="modal-info">
        <h2 id="modalTitle" style="color:var(--accent);margin:0 0 6px 0;"></h2>
        <p id="modalPrice" style="font-weight:700;color:var(--accent-2)"></p>
        <div id="modalSpecs" style="margin-top:12px"></div>
        <div style="margin-top:18px;display:flex;gap:10px;">
          <button id="inquire" class="action" style="background:linear-gradient(90deg,green);border:0">Buy</button>
          <button id="bookmark" class="action secondary">Save</button>
        </div>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>
  
<!-- Back to Top Button -->
<button id="backToTop" title="Go to top">
  <i class="fa fa-arrow-up"></i>
</button>

</div>


<script>
document.addEventListener("DOMContentLoaded", () => {

/* ===================== DATA ===================== */
const DATA = <?php echo json_encode($cars, JSON_UNESCAPED_SLASHES); ?>;
if (!DATA || DATA.length === 0) {
  document.getElementById('grid').innerHTML="<p style='color:white'>No cars available</p>";
  return;
}

/* ===================== STATE ===================== */
let state = {
  q:'',
  brands:new Set(),
  body:new Set(),
  fuel:'all',
  minPrice:null,
  maxPrice:null,
  minYear:null,
  maxYear:null,
  page:1,
  perPage:8,
  favorites: JSON.parse(localStorage.getItem('favCars')||'[]')
};

/* ===================== UI ===================== */
const grid = document.getElementById('grid');
const qInput = document.getElementById('q');
const fuelFilter = document.getElementById('fuelFilter');
const minPriceEl = document.getElementById('minPrice');
const maxPriceEl = document.getElementById('maxPrice');
const minYearEl = document.getElementById('minYear');
const maxYearEl = document.getElementById('maxYear');
const prevBtn = document.getElementById('prev');
const nextBtn = document.getElementById('next');
const pageInfo = document.getElementById('pageInfo');
const clearBtn = document.getElementById('clearBtn');
const brandBtn = document.getElementById('brandBtn');
const bodyBtn = document.getElementById('bodyBtn');
const brandPanel = document.getElementById('brandPanel');
const bodyPanel = document.getElementById('bodyPanel');

/* ===== Modal ===== */
const modal = document.getElementById('modal');
const modalClose = document.getElementById('modalClose');
const modalMedia = document.getElementById('modalMedia');
const modalTitle = document.getElementById('modalTitle');
const modalPrice = document.getElementById('modalPrice');
const modalSpecs = document.getElementById('modalSpecs');
const buyBtn = document.getElementById('inquire');
const bookmark = document.getElementById('bookmark');

/* ===================== BUILD BRAND FILTER ===================== */
(function(){
  const brands=[...new Set(DATA.map(d=>d.brand))].sort();
  const wrap=brandPanel.querySelector('div');
  wrap.innerHTML="";
  brands.forEach(b=>{
    const btn=document.createElement('button');
    btn.className='chip';
    btn.textContent=b;
    btn.onclick=()=>{
      state.brands.has(b)?state.brands.delete(b):state.brands.add(b);
      btn.classList.toggle('active');
      state.page=1;
      render();
    };
    wrap.appendChild(btn);
  });
})();

/* ===================== BODY FILTER ===================== */
document.querySelectorAll('.bodyChip').forEach(btn=>{
  btn.onclick=()=>{
    const v=btn.dataset.val;
    state.body.has(v)?state.body.delete(v):state.body.add(v);
    btn.classList.toggle('active');
    state.page=1;
    render();
  };
});

/* ===================== PANEL TOGGLE ===================== */
brandBtn.onclick=()=>{brandPanel.classList.toggle('hidden'); bodyPanel.classList.add('hidden');};
bodyBtn.onclick=()=>{bodyPanel.classList.toggle('hidden'); brandPanel.classList.add('hidden');};

/* ===================== INPUT LISTENERS ===================== */
qInput.oninput=()=>{state.q=qInput.value.toLowerCase(); state.page=1; render();};
fuelFilter.onchange=()=>{state.fuel=fuelFilter.value; state.page=1; render();};

[minPriceEl,maxPriceEl,minYearEl,maxYearEl].forEach(el=>{
 el.oninput=()=>{
   state.minPrice=parseInt(minPriceEl.value)||null;
   state.maxPrice=parseInt(maxPriceEl.value)||null;
   state.minYear=parseInt(minYearEl.value)||null;
   state.maxYear=parseInt(maxYearEl.value)||null;
   state.page=1;
   render();
 };
});

clearBtn.onclick=resetFilters;
prevBtn.onclick=()=>{if(state.page>1){state.page--;render();}};
nextBtn.onclick=()=>{state.page++;render();};

/* ===================== FILTER FUNCTION ===================== */
function applyFilters(data){
 return data.filter(car=>{
   if(state.q && !(car.name+car.brand+car.desc).toLowerCase().includes(state.q)) return false;
   if(state.brands.size && !state.brands.has(car.brand)) return false;
   if(state.body.size && !state.body.has(car.body)) return false;
   if(state.fuel!=='all' && car.fuel!==state.fuel) return false;
   if(state.minPrice!==null && car.price<state.minPrice) return false;
   if(state.maxPrice!==null && car.price>state.maxPrice) return false;
   if(state.minYear!==null && car.year<state.minYear) return false;
   if(state.maxYear!==null && car.year>state.maxYear) return false;
   return true;
 });
}

/* ===================== RENDER GRID ===================== */
function render(){
 const filtered=applyFilters(DATA);
 const total=filtered.length;
 const pages=Math.max(1,Math.ceil(total/state.perPage));
 if(state.page>pages) state.page=pages;

 const start=(state.page-1)*state.perPage;
 const items=filtered.slice(start,start+state.perPage);

 grid.innerHTML="";
 items.forEach(car=>{
   const card=document.createElement('article');
   card.className='card';
   card.innerHTML=`
     <div class="media"><img src="${car.img[0]}" alt=""></div>
     <div class="badge">${car.brand}</div>
     <div class="price">₹${car.price.toLocaleString()}</div>
     <h3>${car.name}</h3>
     <small>${car.km}</small>
   `;
   card.onclick = () => {
   window.location.href = "car_details.php?id=" + car.id;
   };
   grid.appendChild(card);
 });

 pageInfo.textContent=`Page ${state.page} of ${pages} • ${total} cars`;
 prevBtn.disabled=state.page<=1;
 nextBtn.disabled=state.page>=pages;
}

/* ===================== MODAL ===================== */
function openModal(id){
//  const car=DATA.find(c=>c.id===id);
//  if(!car) return;

//  modalTitle.textContent=car.name;
//  modalPrice.textContent="₹"+car.price.toLocaleString();
//  modalSpecs.innerHTML=`
//    <p><b>Brand:</b> ${car.brand}</p>
//    <p><b>Fuel:</b> ${car.fuel}</p>
//    <p><b>Year:</b> ${car.year}</p>
//    <p><b>Kilometers:</b> ${car.km}</p>
//    <p>${car.desc}</p>
//  `;
//  modalMedia.innerHTML=`<img src="${car.img[0]}" style="width:100%;border-radius:12px;">`;

 /* Favourite */
 bookmark.textContent = state.favorites.includes(car.id) ? "Saved" : "Save";
 bookmark.onclick=()=>{
   toggleFav(car.id);
   bookmark.textContent = state.favorites.includes(car.id) ? "Saved" : "Save";
 };

 /* Buy */
 buyBtn.onclick=()=>{ window.location.href="buy.php?id="+car.id; };

 modal.classList.add('show');
 modal.setAttribute('aria-hidden','false');
}

/* ===== Close modal by X or background ===== */
modalClose.onclick=closeModal;
modal.onclick=(e)=>{ if(e.target===modal) closeModal(); };
function closeModal(){
 modal.classList.remove('show');
 modal.setAttribute('aria-hidden','true');
}

/* ===================== FAVORITES ===================== */
function toggleFav(id){
 if(state.favorites.includes(id))
   state.favorites=state.favorites.filter(x=>x!==id);
 else
   state.favorites.push(id);
 localStorage.setItem('favCars',JSON.stringify(state.favorites));
}

/* ===================== RESET ===================== */
function resetFilters(){
 state={...state,q:'',brands:new Set(),body:new Set(),fuel:'all',
 minPrice:null,maxPrice:null,minYear:null,maxYear:null,page:1};
 document.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
 qInput.value="";
 fuelFilter.value="all";
 minPriceEl.value=maxPriceEl.value=minYearEl.value=maxYearEl.value="";
 render();
}

/* ===================== INIT ===================== */
render();

});
</script>






</body>
</html>