
/* ===================== Data (sample) ===================== */
const DATA = [
  { id:1, name:"Honda City ZX", brand:"Honda", body:"Sedan", fuel:"Petrol", price:1200000, year:2021, km:"12,000 km", img:[img], desc:"Comfortable 5-seater, automatic, single-owner."},
  { id:2, name:"Toyota Fortuner VX", brand:"Toyota", body:"SUV", fuel:"Diesel", price:3800000, year:2022, km:"22,000 km", img:["https://i.ibb.co/7r0mtGL/fortuner.jpg"], desc:"Robust SUV, excellent off-road, full service history."},
  { id:3, name:"Hyundai i20 Asta", brand:"Hyundai", body:"Hatchback", fuel:"Petrol", price:780000, year:2020, km:"30,000 km", img:["https://i.ibb.co/J39dytC/i20.jpg"], desc:"City-friendly hatchback with low running cost."},
  { id:4, name:"BMW X5 M Sport", brand:"BMW", body:"SUV", fuel:"Diesel", price:9500000, year:2023, km:"6,000 km", img:["https://i.ibb.co/d0C1RnF/bmw.jpg"], desc:"Luxury SUV, sport suspension, mint condition."},
  { id:5, name:"Audi A4 Premium", brand:"Audi", body:"Sedan", fuel:"Petrol", price:4700000, year:2021, km:"14,000 km", img:["https://i.ibb.co/5hps7kH/a4.jpg"], desc:"Elegant sedan, great driving dynamics."},
  { id:6, name:"Hyundai Creta SX", brand:"Hyundai", body:"SUV", fuel:"Diesel", price:1500000, year:2022, km:"10,000 km", img:["https://i.ibb.co/Pt81RMy/creta.jpg"], desc:"Popular compact SUV with modern features."},
  { id:7, name:"BMW i4 EV", brand:"BMW", body:"Sedan", fuel:"EV", price:7100000, year:2023, km:"3,000 km", img:["https://i.ibb.co/xz5tmRj/tesla.jpg"], desc:"Electric performance sedan with rapid acceleration."},
  { id:8, name:"Kia Seltos", brand:"Kia", body:"SUV", fuel:"Petrol", price:1350000, year:2021, km:"18,000 km", img:["https://i.ibb.co/2y0z1QX/kia.jpg"], desc:"Value-packed compact SUV."},
  { id:9, name:"Maruti Swift", brand:"Maruti", body:"Hatchback", fuel:"Petrol", price:600000, year:2019, km:"40,000 km", img:["https://i.ibb.co/3mZp6tM/swift.jpg"], desc:"Reliable and fuel efficient."},
  { id:10, name:"Mercedes C Class", brand:"Mercedes", body:"Sedan", fuel:"Petrol", price:5200000, year:2022, km:"9,000 km", img:["https://i.ibb.co/6PLwq3h/mercedes.jpg"], desc:"Premium luxury sedan."}
];

/* ===== State & UI refs ===== */
let state = {
  q:'',
  brands: new Set(),
  body: new Set(),
  fuel:'all',
  minPrice: null,
  maxPrice: null,
  minYear: null,
  maxYear: null,
  sort: 'relevance',
  page: 1,
  perPage: 6,
  favorites: JSON.parse(localStorage.getItem('favCars')||'[]')
};

const grid = document.getElementById('grid');
const qInput = document.getElementById('q');
const fuelFilter = document.getElementById('fuelFilter');
const sortSelect = document.getElementById('sort');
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
const panels = document.getElementById('panels');

/* ===== Build dynamic brand panel ===== */
(function populateBrands(){
  const brands = [...new Set(DATA.map(d=>d.brand))].sort();
  const wrap = brandPanel.querySelector('div');
  brands.forEach(b=>{
    const btn = document.createElement('button');
    btn.className='chip';
    btn.textContent=b;
    btn.dataset.val=b;
    btn.addEventListener('click', ()=> {
      if(state.brands.has(b)){ state.brands.delete(b); btn.classList.remove('active'); }
      else { state.brands.add(b); btn.classList.add('active'); }
      state.page=1; render();
    });
    wrap.appendChild(btn);
  });
})();

/* ===== Body panel chips behavior ===== */
document.querySelectorAll('.bodyChip').forEach(btn=>{
  btn.addEventListener('click', ()=> {
    const v = btn.dataset.val;
    if(state.body.has(v)){ state.body.delete(v); btn.classList.remove('active'); }
    else { state.body.add(v); btn.classList.add('active'); }
    state.page=1; render();
  });
});

/* ===== Toggle brand/body panels ===== */
brandBtn.addEventListener('click', ()=> {
  brandPanel.classList.toggle('hidden');
  bodyPanel.classList.add('hidden');
});
bodyBtn.addEventListener('click', ()=> {
  bodyPanel.classList.toggle('hidden');
  brandPanel.classList.add('hidden');
});
document.addEventListener('click', (e)=>{
  if(!brandBtn.contains(e.target) && !brandPanel.contains(e.target)) brandPanel.classList.add('hidden');
  if(!bodyBtn.contains(e.target) && !bodyPanel.contains(e.target)) bodyPanel.classList.add('hidden');
});

/* ===== Input listeners ===== */
qInput.addEventListener('input', (e)=>{ state.q=e.target.value.toLowerCase(); state.page=1; render(); });
fuelFilter.addEventListener('input', ()=>{ state.fuel = fuelFilter.value; state.page=1; render(); });
sortSelect.addEventListener('input', ()=>{ state.sort=sortSelect.value; render(); });
minPriceEl.addEventListener('input', ()=>{ state.minPrice = parseInt(minPriceEl.value)||null; state.page=1; render(); });
maxPriceEl.addEventListener('input', ()=>{ state.maxPrice = parseInt(maxPriceEl.value)||null; state.page=1; render(); });
minYearEl.addEventListener('input', ()=>{ state.minYear = parseInt(minYearEl.value)||null; state.page=1; render(); });
maxYearEl.addEventListener('input', ()=>{ state.maxYear = parseInt(maxYearEl.value)||null; state.page=1; render(); });

clearBtn.addEventListener('click', ()=>{ resetFilters(); });

prevBtn.addEventListener('click', ()=>{ if(state.page>1) { state.page--; render(); } });
nextBtn.addEventListener('click', ()=>{ state.page++; render(); });

function resetFilters(){
  state.q=''; qInput.value='';
  state.brands = new Set(); document.querySelectorAll('#brandPanel .chip').forEach(b=>b.classList.remove('active'));
  state.body = new Set(); document.querySelectorAll('.bodyChip').forEach(b=>b.classList.remove('active'));
  state.fuel='all'; fuelFilter.value='all';
  state.minPrice=null; minPriceEl.value='';
  state.maxPrice=null; maxPriceEl.value='';
  state.minYear=null; minYearEl.value='';
  state.maxYear=null; maxYearEl.value='';
  state.sort='relevance'; sortSelect.value='relevance';
  state.page = 1;
  render();
}

/* ===== Filtering & sorting pipeline ===== */
function applyFilters(data){
  return data.filter(car=>{
    if(state.q){
      const hay = (car.name + ' ' + car.brand + ' ' + car.desc).toLowerCase();
      if(!hay.includes(state.q)) return false;
    }
    if(state.brands.size>0 && !state.brands.has(car.brand)) return false;
    if(state.body.size>0 && !state.body.has(car.body)) return false;
    if(state.fuel !== 'all' && car.fuel !== state.fuel) return false;
    if(state.minPrice && car.price < state.minPrice) return false;
    if(state.maxPrice && car.price > state.maxPrice) return false;
    if(state.minYear && car.year < state.minYear) return false;
    if(state.maxYear && car.year > state.maxYear) return false;
    return true;
  }).sort((a,b)=>{
    if(state.sort==='lh') return a.price - b.price;
    if(state.sort==='hl') return b.price - a.price;
    if(state.sort==='new') return b.year - a.year;
    // relevance fallback: boost favorites to top
    if(state.favorites.includes(a.id) && !state.favorites.includes(b.id)) return -1;
    if(state.favorites.includes(b.id) && !state.favorites.includes(a.id)) return 1;
    return a.id - b.id;
  });
}

/* ===== Render grid (with pagination) ===== */
function render(){
  const filtered = applyFilters(DATA);
  const total = filtered.length;
  const pages = Math.max(1, Math.ceil(total/state.perPage));
  if(state.page>pages) state.page = pages;

  const start = (state.page-1)*state.perPage;
  const pageItems = filtered.slice(start, start + state.perPage);

  grid.innerHTML = '';
  for(const car of pageItems){
    const card = document.createElement('article');
    card.className='card';
    card.setAttribute('tabindex','0');
    card.innerHTML = `
      <div class="media" data-id="${car.id}">
        <img loading="lazy" src="${car.img[0]}" alt="${car.name}">
      </div>
      <div class="badge-row">
        <div class="badge">${car.brand}</div>
        <div class="badge">${car.body}</div>
        <div class="badge">${car.fuel}</div>
        <div class="price">₹${numberWithCommas(car.price)}</div>
      </div>
      <div class="title">
        <h3>${car.name}</h3>
        <small class="muted">${car.km}</small>
      </div>
      <div class="meta">${car.year} • ${car.desc}</div>
      <div class="actions">
        <button class="action" data-id="${car.id}" aria-label="View details">View</button>
        <button class="action secondary" data-id="${car.id}" aria-label="Compare">Compare</button>
        <button class="fav" data-id="${car.id}" aria-label="Favorite">${ state.favorites.includes(car.id) ? '♥' : '♡' }</button>
      </div>
    `;
    // attach listeners:
    card.querySelector('.action').onclick = ()=> openModal(car.id);
    card.querySelector('.fav').onclick = (e)=> { e.stopPropagation(); toggleFav(car.id); render(); };
    card.querySelector('.media').onclick = ()=> openModal(car.id);
    grid.appendChild(card);
  }

  // pager
  pageInfo.textContent = `Page ${state.page} of ${pages} • ${total} cars`;
  prevBtn.disabled = state.page<=1;
  nextBtn.disabled = state.page>=pages;
}

/* ===== Helpers ===== */
function numberWithCommas(x){ return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); }

/* ===== Modal logic ===== */
const modal = document.getElementById('modal');
const modalClose = document.getElementById('modalClose');
const modalMedia = document.getElementById('modalMedia');
const modalTitle = document.getElementById('modalTitle');
const modalPrice = document.getElementById('modalPrice');
const modalSpecs = document.getElementById('modalSpecs');
const bookmark = document.getElementById('bookmark');

function openModal(id){
  const car = DATA.find(c=>c.id===id);
  if(!car) return;
  modalTitle.textContent = car.name;
  modalPrice.textContent = `₹ ${numberWithCommas(car.price)}`;
  modalSpecs.innerHTML = `
    <p><strong>Brand:</strong> ${car.brand}</p>
    <p><strong>Body:</strong> ${car.body}</p>
    <p><strong>Fuel:</strong> ${car.fuel}</p>
    <p><strong>Year:</strong> ${car.year}</p>
    <p><strong>Kilometers:</strong> ${car.km}</p>
    <p style="margin-top:12px">${car.desc}</p>
  `;
  // carousel (simple)
  modalMedia.innerHTML = '';
  let idx = 0;
  const wrap = document.createElement('div');
  wrap.style.width='100%'; wrap.style.height='100%'; wrap.style.position='relative';
  const img = document.createElement('img'); img.src = car.img[idx]; img.alt = car.name;
  wrap.appendChild(img);
  if(car.img.length>1){
    const left = document.createElement('button'); left.textContent='‹'; left.style.cssText='position:absolute;left:8px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.4);color:#fff;border:0;padding:8px;border-radius:8px;cursor:pointer';
    const right = document.createElement('button'); right.textContent='›'; right.style.cssText='position:absolute;right:8px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.4);color:#fff;border:0;padding:8px;border-radius:8px;cursor:pointer';
    left.onclick = ()=> { idx = (idx-1+car.img.length)%car.img.length; img.src = car.img[idx]; };
    right.onclick = ()=> { idx = (idx+1)%car.img.length; img.src = car.img[idx]; };
    wrap.appendChild(left); wrap.appendChild(right);
  }
  modalMedia.appendChild(wrap);

  // bookmark state
  bookmark.textContent = state.favorites.includes(car.id) ? 'Saved' : 'Save';
  bookmark.onclick = ()=> { toggleFav(car.id); bookmark.textContent = state.favorites.includes(car.id) ? 'Saved' : 'Save'; render(); };

  modal.classList.add('show');
  modal.setAttribute('aria-hidden','false');
}
modalClose.addEventListener('click', closeModal);
modal.addEventListener('click', (e)=> { if(e.target===modal) closeModal(); });
function closeModal(){ modal.classList.remove('show'); modal.setAttribute('aria-hidden','true'); }

/* ===== Favorites (localStorage) ===== */
function toggleFav(id){
  if(state.favorites.includes(id)) state.favorites = state.favorites.filter(x=>x!==id);
  else state.favorites.push(id);
  localStorage.setItem('favCars', JSON.stringify(state.favorites));
}

/* ===== Initialize ===== */
render();

/* ===== Nice UX: keyboard navigation ===== */
document.addEventListener('keydown', (e)=>{
  if(e.key==='Escape') closeModal();
  if(e.key==='ArrowRight') { state.page++; render(); } 
  if(e.key==='ArrowLeft') { if(state.page>1) state.page--; render(); }
});
