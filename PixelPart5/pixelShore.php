<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pixel Shore</title>

    <!-- Bootstrap CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.2.1/dist/css/bootstrap.min.css"
      integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS"
      crossorigin="anonymous"
    />
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>

    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="pixelCSS.css"/>
  </head>

  <body>
    <div class="body-bg">

      <!-- Top Bar -->
      <div class="top-bar d-flex justify-content-end align-items-center px-4 py-1">
        <a href="../PixelPart5/admin/login.php" class="d-flex align-items-center text-white text-decoration-none">
          <i class="fas fa-user mr-2"></i>
          <span>Login</span>
        </a>
      </div>

      <!-- Navbar -->
      <nav class="navbar navbar-expand-md navbar-dark p-2">
        <!-- Logo -->
        <a class="navbar-brand" href="pixelShore.php">
          <img src="lologogo.png" alt="Pixel Shore" class="logo-img" />
        </a>

        <!-- Toggler (hamburger) for mobile -->
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#main-navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="main-navigation">
          <ul class="navbar-nav text-left">
            <li class="nav-item dropdown mx-2">
              <a
                class="nav-link custom-caret"
                href="#"
                id="navbarDropdown"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
              <span class="underline-target">Space and Recreations</span> 
                <span class="dropdown-arrow">▾</span>
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="rooms.html">Accommodations</a>
                <a class="dropdown-item" href="recre.html">Recreations</a>
              </div>
            </li>

            <li class="nav-item dropdown mx-2">
              <a
                class="nav-link custom-caret"
                href="#"
                id="navbarDropdown"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <span class="underline-target">Dine<span>
                <span class="dropdown-arrow">▾</span>
              </a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="restau.html">Familya Restaurant</a>
                <a class="dropdown-item" href="sportsbar.html">Dianna Sports Bar</a>
                <a class="dropdown-item" href="cafe.html">Cafe Nievas</a>
              </div>
            </li>
      
            <li class="nav-item my-2 mx-4">
              <a class="nav-link" href="celeb.html"><span class="underline-target">Celebrate</span></a>
            </li>
            <li class="nav-item my-2 mx-4">
              <a class="nav-link" href="faqs.html"><span class="underline-target">FAQs</span></a>

            </li>
          </ul>

          <!-- Book Now Button -->
          <div class="text-center mt-3 mt-md-0">
              <button
                  type="button"
                  class="btn btn-primary"
                  data-toggle="modal"
                  data-target=".bd-example-modal-xl"
              >
                  Book Now!
              </button>
          </div>
      </nav>

      <section class="hero-section position-relative">
        <!-- Carousel -->
        <div id="myCarousel" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#myCarousel" data-slide-to="1"></li>
            <li data-target="#myCarousel" data-slide-to="2"></li>
          </ol>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="villa.jpg" class="d-block w-100" alt="Slide 1" />
            </div>
            <div class="carousel-item">
              <img src="sideeee.png" class="d-block w-100" alt="Slide 2" />
            </div>
            <div class="carousel-item">
              <img src="img.jpg" class="d-block w-100" alt="Slide 3" />
            </div>
          </div>
          <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </section>

      <!-- GRADIENT SECTION -->
      <section class="gradient-below-carousel d-flex justify-content-end align-items-center fade-on-scroll">
        <div class="right-gradient-overlay fade-on-scroll">
          <div class="overlay-content fade-on-scroll">
            <h2>Welcome to <strong>Pixel Shore</strong></h2>
            <p>San Mateo, Rizal</p>

            <div class="overlay-description mt-3">
              <p>
                A creative haven where the digital meets the natural. At Pixel Shore, we bring your stories to life—whether it's a dreamy celebration, a high-impact production shoot, or a peaceful escape from the city. 
              </p><br>
              <p>
                Whether you're planning an intimate gathering, capturing cinematic moments, or simply looking to reconnect with nature in style, Pixel Shore provides the perfect backdrop.
              </p><br>
              <p>
                Come for the view, stay for the experience—and let your moments unfold in a space designed to inspire.
              </p>
            </div>
          </div>
        </div>
      </section>

    </div>

    <div>
      <section class="what-we-offer-section py-5 fade-on-scroll">
        <div class="container">
          <div class="floating-box p-4 p-md-5">
            <div class="row align-items-center">
              <!-- Left side: Description -->
              <div class="col-md-6 mb-4 mb-md-0">
                <h2 class="section-title">What We Offer</h2>
                <p>
                  At Pixel Shore, we offer a wide range of creative spaces and unique amenities to bring your vision to life, whether you're hosting events, shooting content, or just taking a break from the city buzz.
                </p>
                <ul>
                  <li>Elegant outdoor and indoor venues</li>
                  <li>Modern amenities with nature-inspired design</li>
                  <li>Professional-grade lighting and photography zones</li>
                  <li>Exclusive booking for private events</li>
                </ul>
              </div>

              <!-- Right side: Video -->
              <div class="col-md-6 text-center">
                <video class="img-fluid rounded shadow-sm" autoplay muted loop playsinline>
                  <source src="video-clip.mp4" type="video/mp4" />
                  Your browser does not support the video tag.
                </video>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    
    <section class="promos-section py-5 bg-light">
      <video autoplay muted loop playsinline class="video-bg">
        <source src="vid.mp4" type="video/mp4">
        Your browser does not support HTML5 video.
      </video>
      <div class="container">
        <h2 class="section-title text-center mb-5 fade-on-scroll"> Promos & Discounts</h2>
        <div class="row g-4">
          <!-- Promo 1 -->
          <div class="col-md-6 col-lg-4 fade-on-scroll">
            <div class="promo-card p-4 shadow-sm bg-white h-100">
              <h5 class="promo-title mb-2">Early Bird Special</h5>
              <p class="promo-desc">Book 30 days in advance and get 20% off your entire stay. Plan ahead and save more!</p>
              <div class="text-right">
                <button class="btn btn-primary" data-promo="earlybird">Book Now!</button>
              </div>
            </div>
          </div>

          <!-- Promo 2 -->
          <div class="col-md-6 col-lg-4 fade-on-scroll">
            <div class="promo-card p-4 shadow-sm bg-white h-100">
              <h5 class="promo-title mb-2">Stay 3, Pay 2</h5>
              <p class="promo-desc">Enjoy a 3-night getaway and only pay for 2 nights. Perfect for long weekends!</p>
              <div class="text-right">
                <button class="btn btn-primary" data-promo="stayandpay">Book Now!</button>
              </div>
            </div>
          </div>

          <!-- Promo 3 -->
          <div class="col-md-6 col-lg-4 fade-on-scroll">
            <div class="promo-card p-4 shadow-sm bg-white h-100">
              <h5 class="promo-title mb-2">Birthday Surprise</h5>
              <p class="promo-desc">Celebrate your birthday with us and get a free cake, room decor, and a special gift!</p>
              <div class="text-right">
                <button class="btn btn-primary" data-promo="birthday">Book Now!</button>
              </div>
            </div>
          </div>

      </div>
    </section>

 <!-- Modal Display -->
    <div
      class="modal fade bd-example-modal-xl"
      tabindex="-1"
      role="dialog"
      aria-labelledby="myExtraLargeModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="myExtraLargeModalLabel">Pixel Shore Reservation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body">
            <!-- Booking Form -->
            <div class="bg-light p-3 rounded shadow mb-4">
              <div class="form-row align-items-end text-center">

                <!-- Check-in -->
                <div class="col-12 col-md-2 mb-3 text-left">
                  <label for="checkIn">Check-in</label>
                  <input type="date" class="form-control" id="checkIn" name="checkIn" required>
                </div>

                <!-- Check-out -->
                <div class="col-12 col-md-2 mb-3 text-left">
                  <label for="checkOut">Check-out</label>
                  <input type="date" class="form-control" id="checkOut" name="checkOut" required>
                </div>

                <!-- Guests -->
                <div class="col-12 col-md-2 mb-3 text-left">
                  <label for="guests">Guests</label>
                  <input type="number" id="guests" class="form-control" placeholder="1" min="1" max="20">
                </div>

                <!-- Promo Code -->
                <div class="col-12 col-md-3 mb-3 text-left">
                  <label for="promoCode">Promo Code</label>
                  <input type="text" id="promoCode" class="form-control" placeholder="Enter code">
                </div>

                <!-- Search Button -->
                <div class="col-12 col-md-3 mb-3">
                  <label>&nbsp;</label>
                    <button type="button" class="btn btn-success w-100" onclick="window.location.href='bookNow/booking.html'">Search</button>
                </div>
              </div>
            </div>

            <!-- Amenities Section -->
            <div class="card mb-4">
              <div class="card-header text-white">
                <h6 class="mb-0">Amenities</h6>
              </div>
              <div class="card-body">
                <ul class="row list-unstyled">
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-swimming-pool text-primary mr-2"></i>Swimming Pool</li>
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-wifi text-primary mr-2"></i>Free Wi-Fi</li>
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-concierge-bell text-primary mr-2"></i>24/7 Front Desk</li>
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-utensils text-primary mr-2"></i>Restaurant</li>
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-car text-primary mr-2"></i>Free Parking</li>
                  <li class="col-6 col-md-4 mb-2"><i class="fas fa-spa text-primary mr-2"></i>Spa Services</li>
                </ul>
              </div>
            </div>

            <!-- Address and Contact Info -->
            <div class="card">
              <div class="card-header">Address & Contact</div>
              <div class="card-body">
                <div class="row">
                  <!-- Contact Info (Left Side) -->
                  <div class="col-md-6 mb-3 mb-md-0">
                    <p><strong>Resort Name:</strong> Pixel Shore Resort</p>
                    <p><strong>Address:</strong> Brgy. Dulong Bayan, San Mateo, Rizal, Philippines</p>
                    <p><strong>Email:</strong> 
                      <a href="mailto:info@pixelshoreresort.com">info@pixelshoreresort.com</a>
                    </p>
                    <p><strong>Phone:</strong> +63 912 345 6789</p>
                  </div>

                  <!-- Google Map (Right Side) -->
                  <div class="col-md-6">
                    <div class="map-responsive">
                      <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15446.13986939302!2d121.11419675913902!3d14.69454039705952!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b9aa640d2f89%3A0x94b30b62566334b4!2sSan%20Mateo%2C%20Rizal!5e0!3m2!1sen!2sph!4v1699794200992!5m2!1sen!2sph"
                        width="100%" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                      </iframe>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Check-in and Check-out Policies -->
            <div class="card mb-4">
              <div class="card-header text-white">
                <h6 class="mb-0">Check-in & Check-out Policy</h6>
              </div>
              <div class="card-body">
                <ul>
                  <li><strong>Check-in Time:</strong> 2:00 PM</li>
                  <li><strong>Check-out Time:</strong> 12:00 Noon</li>
                  <li>Early check-in is subject to availability and may incur extra charges.</li>
                  <li>Valid ID is required upon check-in.</li>
                </ul>
              </div>
            </div>

            <!-- Property and Cancellation Policies -->
            <div class="card mb-4">
              <div class="card-header text-dark">
                <h6 class="mb-0">Property & Cancellation Policy</h6>
              </div>
              <div class="card-body">
                <ul>
                  <li>No smoking inside the rooms.</li>
                  <li>Pets are not allowed unless specified.</li>
                  <li>Guests are liable for any damages caused during their stay.</li>
                  <li><strong>Free cancellation:</strong> Up to 48 hours before check-in.</li>
                  <li><strong>Late cancellation:</strong> 50% charge of total booking.</li>
                  <li><strong>No-show:</strong> Full amount will be charged.</li>
                </ul>
              </div>
            </div>

          </div> <!-- /.modal-body -->
        </div> <!-- /.modal-content -->
      </div> <!-- /.modal-dialog -->
    </div> <!-- /.modal -->
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Floating Button -->
    <button
      class="contact-bubble-btn"
      data-toggle="modal"
      data-target="#contactModal"
      aria-label="Contact Us"
      title="Contact Us"
      >
       💬
      </button>

      <!-- Contact Modal -->
        <div
          class="modal fade"
          id="contactModal"
          tabindex="-1"
          role="dialog"
          aria-labelledby="contactModalLabel"
          aria-hidden="true"
        >
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="contactModalLabel">
                  Contact Us! 
                </h5>
                <button
                  type="button"
                  class="close"
                  data-dismiss="modal"
                  aria-label="Close"
                >
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                <form>
                  <div class="form-group">
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Name"
                    />
                  </div>
                  <div class="form-group">
                    <input
                      type="email"
                      class="form-control"
                      placeholder="Email Address"
                    />
                  </div>
                  <div class="form-group">
                    <textarea
                      class="form-control"
                      rows="4"
                      placeholder="Your message..."
                    ></textarea>
                  </div>
                  <button type="submit" class="btn btn-secondary btn-block">
                    Send
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

    <!-- Bootstrap JS + Dependencies -->
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/popper.js@1.14.6/dist/umd/popper.min.js"
      integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@4.2.1/dist/js/bootstrap.min.js"
      integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k"
      crossorigin="anonymous"
    ></script>
    <script src="pixelShore.js"></script>
  </body>

    <!-- footer -->
    <footer class="custom-footer">
      <div class="footer-container">
        <!-- Logo and Address -->
        <div class="footer-left">
          <img src="footer.png" alt="Pixel Shore Logo" class="footer-logo" />
          <address>
            Brgy. Dulong Bayan,<br />
            San Mateo, Rizal 1850<br />
            63-3556-0182 · 63-8970-6172<br />
            <a href="mailto:inquiry@pixelshore.ph">inquiry@pixelshore.ph</a>
          </address>
        </div>

       <!-- Social Media -->
        <div class="footer-right ml-md-5 ml-3">
          <h5>Social Media</h5>
          <div class="social-icons d-flex flex-column gap-2">
            <a href="https://facebook.com/YourPage" target="_blank" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i> facebook.com/PixelShore
            </a>
            <a href="https://youtube.com/YourChannel" target="_blank" aria-label="YouTube">
              <i class="fab fa-youtube"></i> youtube.com/PixelShore
            </a>
            <a href="https://instagram.com/YourProfile" target="_blank" aria-label="Instagram">
              <i class="fab fa-instagram"></i> instagram.com/PxlShore
            </a>
            <a href="https://tiktok.com/@YourHandle" target="_blank" aria-label="TikTok">
              <i class="fab fa-tiktok"></i> tiktok.com/@PixelShore
            </a>
          </div>
        </div>

    </footer>
    <!-- All rights reserved -->
      <div class="footer-bottom text-center">
        <p>&copy; 2025 Pixel Shore. All rights reserved.</p>
      </div>
</html>