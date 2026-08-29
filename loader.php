<?php
session_start();
include_once 'db.php';
if (isset($require_login) && $require_login === true) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: inde.php');
        exit;
    }
}
?>
<link rel="icon" href="favicon.ico">
<!-- Car loader: place immediately after <body> -->
<!-- Inline styles here for immediate testing; move to stylee.css later if desired -->
<style id="car-loader-styles">
  /* overlay */
  #loader {
    position: fixed;
    inset: 0;
    background: linear-gradient(180deg,#ffffff 0%, #f3f7fb 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999999;
    transition: opacity 2s ease, visibility 2s ease;
    opacity: 1;
    visibility: visible;
  }
  #loader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }

  /* scene */
  .loader-scene {
    width: min(680px, 92vw);
    max-width: 680px;
    height: 140px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    user-select: none;
  }

  /* road */
  .road {
    width: 100%;
    height: 48px;
    background: linear-gradient(#222,#111);
    border-radius: 8px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 18px rgba(17,24,39,0.18);
  }
  .road .dashed {
    position: absolute;
    top: 50%;
    left: -50%;
    width: 200%;
    height: 6px;
    transform: translateY(-50%);
    background-image: linear-gradient(90deg, transparent 0 20%, #ffd 20% 30%, transparent 30% 50%);
    background-size: 60px 6px;
    opacity: .9;
    animation: roadMove 1.4s linear infinite;
    filter: drop-shadow(0 1px 0 rgba(0,0,0,0.2));
  }
  @keyframes roadMove { to { transform: translateY(-50%) translateX(60px); } }

  /* car wrapper to control travel path */
  .car-wrap {
    position: absolute;
    top: 50%;
    left: -20%;
    transform: translateY(-50%) translateX(0) rotate(0deg);
    width: 220px;
    height: 60px;
    animation: drive 2.8s cubic-bezier(.25,.9,.2,1) infinite;
    will-change: transform;
  }
  @keyframes drive {
    0%   { left: -30%; transform: translateY(-50%) scale(.98) rotate(-2deg); }
    10%  { transform: translateY(-46%) scale(1) rotate(-1deg); }
    50%  { left: 55%; transform: translateY(-50%) scale(1) rotate(0deg); }
    90%  { transform: translateY(-46%) scale(1) rotate(1deg); }
    100% { left: 110%; transform: translateY(-50%) scale(.98) rotate(2deg); }
  }

  /* wheels rotate */
  .wheel { transform-origin: 50% 50%; animation: wheelSpin .9s linear infinite; }
  @keyframes wheelSpin { to { transform: rotate(360deg); } }

  /* subtle car shadow */
  .car-shadow {
    position: absolute;
    bottom: -6px;
    left: 12%;
    width: 76%;
    height: 12px;
    background: rgba(0,0,0,0.12);
    filter: blur(6px);
    border-radius: 50%;
    transform: scale(.92);
    opacity: .85;
  }

  /* loader text */
  .loader-title {
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    font-size: 14px;
    color: #1b2733;
    letter-spacing: .15px;
    text-align: center;
  }
  .loader-sub {
    font-size: 12px;
    color: #556070;
    opacity: .9;
  }

  /* responsive */
  @media (max-width:420px){
    .loader-scene { height:120px; }
    .car-wrap { width:180px; height:48px; }
  }
</style>

<div id="loader" role="status" aria-live="polite" aria-label="Loading Infinity Cars">
  <div class="loader-scene" aria-hidden="false">
    <div class="loader-title">Infinity Cars</div>
    <div class="road" aria-hidden="true">
      <div class="dashed"></div>

      <!-- Car SVG (inline) -->
      <div class="car-wrap" aria-hidden="true">
        <svg viewBox="0 0 220 60" width="220" height="60" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <!-- body -->
          <g id="car" transform="translate(0,0)">
            <rect x="20" y="18" width="130" height="24" rx="6" fill="#1e90ff" />
            <rect x="110" y="8" width="60" height="28" rx="8" fill="#1e90ff" />
            <rect x="30" y="10" width="40" height="18" rx="4" fill="#7fb7ff" opacity="0.95"/>
            <!-- windows -->
            <rect x="74" y="11" width="28" height="14" rx="3" fill="#bfe7ff" opacity="0.95"/>
            <!-- details -->
            <rect x="18" y="29" width="8" height="4" rx="2" fill="#0b2333" opacity="0.07"/>
            <!-- wheels -->
            <g transform="translate(50,44)">
              <circle class="wheel" cx="0" cy="0" r="8" fill="#111"/>
              <circle cx="0" cy="0" r="4.2" fill="#ddd"/>
            </g>
            <g transform="translate(140,44)">
              <circle class="wheel" cx="0" cy="0" r="8" fill="#111"/>
              <circle cx="0" cy="0" r="4.2" fill="#ddd"/>
            </g>
          </g>
        </svg>

        <div class="car-shadow" aria-hidden="true"></div>
      </div>
    </div>

    <div class="loader-sub">Preparing your ride…</div>
  </div>
</div>

<!-- loader script: hides on window.load or DOMContentLoaded, with timeout fallback -->
<script>
(function(){
  const loader = document.getElementById('loader');

  function showLoader(reason) {
    if (!loader) return;
    loader.classList.remove('hidden');
    loader.style.pointerEvents = 'auto';
    console.log('Loader shown —', reason);
  }

  function hideLoader(reason){
    if(!loader) return;
    if(loader.classList.contains('hidden')) return;
    loader.classList.add('hidden');
    loader.style.pointerEvents = 'none';
    console.log('Loader hidden —', reason);
  }

  // Show loader immediately on sign-in form submit (so user sees it during redirect)
  const signInForm = document.querySelector('form[action="login.php"]');
  if (signInForm) {
    signInForm.addEventListener('submit', function(e) {
      // show loader immediately when user submits
      showLoader('sign-in submit');
      // allow normal submit to continue (do not preventDefault)
    });
  }

  // Also show loader on signup submit (optional)
  const signUpForm = document.querySelector('form[action="signup.php"]');
  if (signUpForm) {
    signUpForm.addEventListener('submit', function(e) {
      showLoader('sign-up submit');
    });
  }

  // normal hide path when page fully loads
  window.addEventListener('load', function(){ hideLoader('window.load'); });

  // quicker fallback for DOM ready
  document.addEventListener('DOMContentLoaded', function(){
    setTimeout(()=> hideLoader('DOMContentLoaded fallback'), 220);
  });

  // final fallback after 8 seconds (in case next page fails to load)
  setTimeout(function(){
    if(!loader.classList.contains('hidden')) hideLoader('timeout fallback 8000ms');
  }, 8000);

  // if page becomes hidden (user switched tab), hide to avoid stuck loader
  document.addEventListener('visibilitychange', function(){
    if(document.visibilityState === 'hidden') hideLoader('visibility change');
  });

  // Start visible by default — keep it visible until the page load or submit shows it again.
  // If you prefer it hidden initially, uncomment next line:
  // hideLoader('initial hide (uncomment to start hidden)');

  console.log('Loader script initialized');
})();
</script>