<?php
session_start();
include_once 'db.php';
if (isset($require_login) && $require_login === true) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Website</title>
   <link rel="icon" href="favicon.ico">
   <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="footer.css">
</head>
<body>
    <div class="infinity">
      <!--------------- Navbar----------------- -->
      <?php include 'navbar.php'; ?>

    <div class="main">
        <div class="content-1"><img src="images/img/ChatGPT Image Sep 10, 2025, 06_34_43 PM.png" alt=""></div>
        <div class="container-1" >
        <div id="slide">
            <div class="item">
                <div class="image">
                    <img src="images1/img1.png">
                </div>
                <div class="content">
                    <div class="left">
                        <div class="brand"><h1>AVENTADOR</h1></div>
                        <div class="des">The Lamborghini Aventador is a flagship supercar renowned for its striking design and exhilarating performance.Active aerodynamics systems like ALA in the SVJ enhance downforce and stability.</div>
                          
                    </div>

                    <div class="middle">
                         <h1><img src="images/logo1.png" alt="" style="height: 100px;width: 100px;"></h1>
                    </div>
                    
                    <div class="move" id="lam">
                        <h1>Lamborgini</h1>
                    </div>

                    <div class="right">
                        <div class="brand"><h1>SPECIFICATION</h1></div>
                        <ul>
                            <li>
                                <h3>Max-Power</h3>
                                <p>566Kw</p>
                            </li>
                            <li>
                                <h3>Top-Speed</h3>
                                <p>350km/h</p>
                            </li>
                            <li>
                                <h3>Torque</h3>
                                <p>690nm</p>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
             <div class="item">
                <div class="image">
                    <img src="images1/img4.png">
                </div>
                <div class="content">
                 <div class="left">
                        <div class="brand"><h1>AMG</h1></div>
                        <div class="des">Mercedes-AMG continues to blend luxury with high-performance engineering across various segments.Handcrafted 4.0L V8 biturbo engine paired with an AMG Electric Drive Unit</div>
                          
                    </div>

                    <div class="middle">
                         <h1><img src="images/logo5.png" alt="" style="height: 80px;width: 80px;"></h1>
                    </div>
                    <div class="move" id="mer">
                        <h1>Mercedes</h1>
                    </div>

                    <div class="right">
                        <div class="brand"><h1>SPECIFICATION</h1></div>
                        <ul>
                            <li>
                                <h3>Max-Power</h3>
                                <p>430Kw</p>
                            </li>
                            <li>
                                <h3>Top-Speed</h3>
                                <p>315km/h</p>
                            </li>
                            <li>
                                <h3>Torque</h3>
                                <p>690nm</p>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
             <div class="item">
                <div class="image">
                    <img src="images1/img3.png" >
                </div>
                <div class="content">
                   <div class="left">
                        <div class="brand"><h1>VALKYRIE</h1></div>
                        <div class="des">The Aston Martin Valkyrie is a groundbreaking hybrid hypercar developed in collaboration with Red Bull Racing and designed by Adrian Newey.</div>
                          
                    </div>
                    <div class="middle">
                         <h1><img src="images/logo3.png" alt="" style="height: 56px;width: 190px;" id="img3"></h1>
                    </div>

                    <div class="move" id="ast">
                        <h1>Aston Martin</h1>
                    </div>

                    <div class="right">
                       <div class="brand"><h1>SPECIFICATION</h1></div>
                        <ul>
                            <li>
                                <h3>Max-Power</h3>
                                <p>865Kw</p>
                            </li>
                            <li>
                                <h3>Top-Speed</h3>
                                <p>400 km/h</p>
                            </li>
                            <li>
                                <h3>Torque</h3>
                                <p>690nm</p>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="item">
                <div class="image">
                    <img src="images1/img5.png">
                </div>
                <div class="content">
                    <div class="left">
                        <div class="brand"><h1>CHALLENGER</h1></div>
                        <div class="des">The 2024 Dodge Challenger continues the legacy of American muscle cars, offering a range of powerful engines, aggressive styling, and a focus on performance.</div>
                          
                    </div>
                    <div class="middle">
                         <h1><img src="images/logo2.png" alt="" style="height: 100px;width: 100px;"></h1>
                    </div>
                    
                    <div class="move" id="dod">
                        <h1>Dodge</h1><br><br>
                    </div>

                    <div class="right">
                        <div class="brand"><h1>SPECIFICATION</h1></div>
                        <ul>
                            <li>
                                <h3>Max-Power</h3>
                                <p>764Kw</p>
                            </li>
                            <li>
                                <h3>Top-Speed</h3>
                                <p>350km/h</p>
                            </li>
                            <li>
                                <h3>Torque</h3>
                                <p>555nm</p>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            
        </div>
        <div class="directional">
            <button id="prev" aria-label="Previous Slide"><i class="fa fa-angle-left" style="font-size: 100px;" aria-hidden="true"></i></button>
            <button id="next" aria-label="Next Slide"><i class="fa fa-angle-right" style="font-size: 100px;" aria-hidden="true"></i><button>
        </div>
    </div>
  </div>

  <!-------Video screen---------> 

  <section class="hero-video">
    <video autoplay muted loop playsinline>
      <source src="partner/my.mp4" type="video/mp4">
      Your browser does not support HTML5 video.
    </video>
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>CHALLENGER</h1>
      <p>JUST ME <br>AND <br> MY RIDE</p>
      <a href="#" class="discover-btn">DISCOVER MORE →</a>
    </div>
  </section>


    <!-- partners -->
     <div class="partner_container">
     <section class="partner_section">
       <div class="section_title">
        <h3>Our Special Partners</h3>
          <div class="logos_slider">
            <div class="overflow">
              <div class="logos_wrapper">
                <div class="logo_item">
                  <img src="partner/1.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/2.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/3.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/4.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/5.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/6.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/7.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/8.png" alt="">
                </div>
              </div>
                 <div class="logos_wrapper">
                <div class="logo_item">
                  <img src="partner/1.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/2.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/3.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/4.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/5.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/6.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/7.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/8.png" alt="">
                </div>
              </div>   
            </div>
            <div class="overflow reverse">
              <div class="logos_wrapper">
                <div class="logo_item">
                  <img src="partner/1.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/2.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/3.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/4.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/5.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/6.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/7.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/8.png" alt="">
                </div>
              </div>
                 <div class="logos_wrapper">
                <div class="logo_item">
                  <img src="partner/1.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/2.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/3.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/4.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/5.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/6.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/7.png" alt="">
                </div>
                <div class="logo_item">
                  <img src="partner/8.png" alt="">
                </div>
              </div>   
            </div>
          </div>
       </div>
     </section>
      </div>
    
    <!------ Featured Cars Section ----->

<section class="featured-cars">
  <h2 class="section-title">Featured Cars</h2>
  <p class="section-subtitle">Explore our premium collection of handpicked cars</p>

  <div class="car-grid">
    <!-- Car Card 1 -->
    <div class="car-card">
      <img src="images/tab1.png" alt="Mercedes AMG" />
      <div class="car-info">
        <h3>Mercedes AMG GT</h3>
        <p class="price">$120,000</p>
        <ul class="specs">
          <li>V8 Engine</li>
          <li>7-Speed Auto</li>
          <li>0-100 km/h in 3.6s</li>
        </ul>
        <a href="#" class="btn">View Details</a>
      </div>
    </div>

    <!-- Car Card 2 -->
    <div class="car-card">
      <img src="images/tab2.png" alt="Lamborghini Aventador" />
      <div class="car-info">
        <h3>Lamborghini Aventador</h3>
        <p class="price">$400,000</p>
        <ul class="specs">
          <li>V12 Engine</li>
          <li>ISR Transmission</li>
          <li>Top Speed 350 km/h</li>
        </ul>
        <a href="#" class="btn">View Details</a>
      </div>
    </div>

    <!-- Car Card 3 -->
    <div class="car-card">
      <img src="images/tab3.png" alt="Audi R8" />
      <div class="car-info">
        <h3>Audi R8</h3>
        <p class="price">$160,000</p>
        <ul class="specs">
          <li>V10 Engine</li>
          <li>Quattro AWD</li>
          <li>Top Speed 330 km/h</li>
        </ul>
        <a href="#" class="btn">View Details</a>
      </div>
    </div>
  </div>
</section>


<!-- customer reviews -->
 
<section class="testimonials">
  <h2>What Our Customers Say</h2>
  <div class="carousel">
    <div class="carousel__track">
      <div class="testimonial-card active">
        <div class="shape">
          <img src="partner/vectors, photos and PSD files _ Free download.png" alt="">
        </div>
        <p>"Amazing cars and super smooth buying experience. Highly recommended!"</p>
        <h4>- John Doe</h4>
      </div>
      <div class="testimonial-card">
        <div class="shape">
          <img src="partner/30s businesswoman in isolated transparent….png" alt="">
        </div>
        <p>"The best car website I've ever used. Exceptional service!"</p>
        <h4>- Jane Smith</h4>
      </div>
      <div class="testimonial-card">
        <div class="shape">
          <img src="partner/a5e334f4-0532-4b27-8b1e-39bdf665b4fd.png" alt="">
        </div>
        <p>"Wide variety of cars, helpful support, and great deals!"</p>
        <h4>- Mark Wilson</h4>
      </div>
      <div class="testimonial-card">
        <div class="shape">
          <img src="partner/LinkedIn Profile Professional Photo Image Suit Man….png" alt="">
        </div>
        <p>"A fantastic experience from start to finish. Love my new car!"</p>
        <h4>- Emily Johnson</h4>
      </div>
    </div>
  </div>
</section>


  
    <!-- footer -->
    <?php include 'footer.php'; ?>
      
    <!-- Back to Top Button -->
    <button id="backToTop" title="Go to top">
      <i class="fa fa-arrow-up"></i>
    </button>

  </div>
  <script src="script.js"></script>
</body>
</html>

