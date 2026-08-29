<?php
session_start();
include_once 'db.php';
if (isset($require_login) && $require_login === true) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}
/* Total Sold Cars */
$soldCars = $conn->query("
    SELECT COUNT(*) AS total
    FROM cars
    WHERE status='sold'
")->fetch_assoc()['total'];

/* Happy Customers */
$happyCustomers = $conn->query("
    SELECT COUNT(*) AS total
    FROM reviews
")->fetch_assoc()['total'];

/* Total Sellers */
$totalSellers = $conn->query("
    SELECT COUNT(*) AS total
    FROM seller_details
    WHERE verification_status='verified'
")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About-Us</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="icon" href="favicon.ico">
  <link rel="stylesheet" href="about.css">z
</head>
<body>
     <div class="infinity">
   <!--------------- Navbar----------------- -->
      <?php include 'navbar.php'; ?>

<header>
  <h1>Our Premium Services</h1>
  <p>Experience Luxury, Care, and Reliability</p>
</header>

<div class="container">

  <!-- Services Grid -->
  <section>
    <h2>What We Offer</h2>
    <div class="services">
      <div class="service-card">
        <i>🚘</i>
        <h3>Luxury Car Sales</h3>
        <p>Certified premium cars from the world’s top brands.</p>
      </div>
      <div class="service-card">
        <i>💳</i>
        <h3>Easy Financing</h3>
        <p>Flexible EMI plans tailored to your needs.</p>
      </div>
      <div class="service-card">
        <i>🛡️</i>
        <h3>Insurance Support</h3>
        <p>Comprehensive coverage with hassle-free processing.</p>
      </div>
      <div class="service-card">
        <i>🛠️</i>
        <h3>After-Sales Service</h3>
        <p>Trusted workshops and round-the-clock customer care.</p>
      </div>
    </div>
  </section>

  <!-- Process -->
  <section>
    <h2>How It Works</h2>
    <div class="process">
      <div class="step"><b>Step 1:</b> Explore our wide collection of premium cars.</div>
      <div class="step"><b>Step 2:</b> Get personalized financing & insurance options.</div>
      <div class="step"><b>Step 3:</b> Confirm your choice with transparent pricing.</div>
      <div class="step"><b>Step 4:</b> Drive away with your dream car, hassle-free.</div>
    </div>
  </section>

  <!-- Counters -->
  <section>
    <h2>Our Achievements</h2>
    <div class="counters">
      <div class="counter-box">
        <div class="counter" data-target="<?= $soldCars ?>">0</div> 
        <div class="counter-label">Luxury Cars Sold</div>
      </div>
      <div class="counter-box">
        <div class="counter" data-target="<?= $happyCustomers ?>">0</div>
        <div class="counter-label">Happy Clients</div>
      </div>
      <div class="counter-box">
        <div class="counter" data-target="120">0</div>
        <div class="counter-label">Insurance Plans Provided</div>
      </div>
      <div class="counter-box">
        <div class="counter" data-target="50">0</div>
        <div class="counter-label">Workshops Connected</div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section>
    <h2>What Our Clients Say</h2>
    <div class="testimonials">
      <div class="testimonial">
        <p>"Buying my Mercedes was the smoothest experience ever. Premium AutoHub truly delivers luxury with trust!"</p>
        <h4>- Rohan Gupta</h4>
      </div>
      <div class="testimonial">
        <p>"Their open-box delivery gave me full confidence. I love the transparency and professionalism."</p>
        <h4>- Neha Kapoor</h4>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta">
    <h2>Ready to Own Your Dream Car?</h2>
    <button  onclick="window.location.href='collection.php'">Book Now</button>
  </section>

</div>


<!-- footer starts here -->
<?php include 'footer.php'; ?>

<!-- Counter Animation Script -->
<script>
  const counters = document.querySelectorAll('.counter');
  const speed = 200; // smaller = faster

  const animateCounters = () => {
    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const increment = Math.ceil(target / speed);

        if (count < target) {
          counter.innerText = count + increment;
          setTimeout(updateCount, 30);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });
  };

  // Run animation when section is visible
  let started = false;
  window.addEventListener('scroll', () => {
    const section = document.querySelector('.counters');
    const sectionTop = section.offsetTop - window.innerHeight + 100;
    if (!started && window.scrollY > sectionTop) {
      animateCounters();
      started = true;
    }
  });
</script>
</body>
</html>
