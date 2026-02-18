<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RPG</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />



<!-- Swiper Slider -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php"><span style="color:#fff;">RPG</span>Constructions</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/photo-1599995903128-531fc7fb694b.avif" class="d-block w-100 simg" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Modern construction techniques</h5>
        <p>Every structure we build reflects our dedication, craftsmanship, and promise of quality. We take pride in delivering projects that are not only visually appealing but also strong, efficient, and built to last for generations.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/illustration-construction-site_23-2151850252.avif" class="d-block w-100 simg" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Timely project completion</h5>
        <p>We understand that time is one of the most important factors in any construction project. Delays can increase costs, disrupt plans, and affect the overall success of a project. That is why we follow a well-structured planning and execution process to ensure every project is completed on schedule.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/construction-site.jpg" class="d-block w-100 simg" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Client-focused approach</h5>
        <p>Our client-focused approach means that every project begins with understanding your needs, goals, and vision. We believe that successful construction is built on strong communication and mutual trust, so we take the time to listen carefully and provide solutions that match your expectations.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</section>




<section class="about-section">
    <div class="container">
        <div class="row align-items-center">

          

            <!-- Content -->
            <div class="col-lg-6">
                <div class="about-content">
                    <h2>RPG</h2>
                    <p>
                    At our construction company, we turn ideas into strong, reliable structures
                     that stand the test of time. With a passion for quality and a commitment
                      to excellence, we handle every project with care—from the first blueprint to the final finish.
                    </p>

                    <p>
                       Our work is built on trust, skilled craftsmanship, and modern construction practices.
                        Whether it’s a home, office, or large-scale project, we focus on durability, safety,
                         and smart design. We listen to our clients’ needs and deliver results that match their vision, budget, and timeline.
                    </p>

                    <a href="detail.php" class="btn btn-about">Learn More</a>
                </div>
            </div>

              <!-- Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img">
                    <img src="images/depositphotos_383958494-stock-photo-construction-worker-construction-site.jpg" alt="About">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="services-section">
  <div class="container">

    <!-- Section Heading -->
    <div class="text-center mb-5">
      <h2 class="section-title">Our Services</h2>
      <p class="section-subtitle">
        We provide complete real estate solutions to help you buy, sell, or rent properties with ease.
      </p>
    </div>

    <div class="row">

      <!-- Service 1 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-home"></i>
          </div>
          <h5>Property Buying</h5>
          <p>
            Find your dream home from our wide range of verified properties at the best prices.
          </p>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-building"></i>
          </div>
          <h5>Property Selling</h5>
          <p>
            Sell your property quickly with our expert marketing strategies and professional agents.
          </p>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-key"></i>
          </div>
          <h5>Rental Services</h5>
          <p>
            We help you find the perfect rental property that suits your lifestyle and budget.
          </p>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-user-tie"></i>
          </div>
          <h5>Expert Agents</h5>
          <p>
            Our experienced agents guide you through every step of the real estate process.
          </p>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-file-contract"></i>
          </div>
          <h5>Legal Assistance</h5>
          <p>
            Get complete legal support for documentation, agreements, and property verification.
          </p>
        </div>
      </div>

      <!-- Service 6 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="service-card">
          <div class="icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <h5>Investment Advice</h5>
          <p>
            Make smart property investments with insights from our real estate experts.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Why Choose Us -->
<section class="why-section">
  <div class="container">

    <div class="text-center mb-5">
      <h2>Why Choose Us</h2>
      <p>We provide quality services with customer satisfaction.</p>
    </div>

    <div class="row">

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="why-card">
          <i class="fas fa-home"></i>
          <h5>Wide Range of Properties</h5>
          <p>We offer a large collection of residential and commercial properties.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="why-card">
          <i class="fas fa-user-tie"></i>
          <h5>Professional Agents</h5>
          <p>Our experienced agents guide you through every step of the process.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="why-card">
          <i class="fas fa-handshake"></i>
          <h5>Trusted by Clients</h5>
          <p>We have earned trust through honest service and successful deals.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="testimonial-section">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-5">
      <h2 class="section-title">Customer Says</h2>

      <div>
        <button class="btn-nav" data-bs-target="#testimonialCarousel" data-bs-slide="prev">Prev</button>
        <button class="btn-nav" data-bs-target="#testimonialCarousel" data-bs-slide="next">Next</button>
      </div>
    </div>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <div class="row">

            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>Mike Houston</h5>
                <p class="text">
                  “Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.”
                </p>
                <span class="role">Designer, Co-founder</span>
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>Cameron Webster</h5>
                <p class="text">
                  “Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.”
                </p>
                <span class="role">Designer, Co-founder</span>
              </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>Dave Smith</h5>
                <p class="text">
                  “Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.”
                </p>
                <span class="role">Designer, Co-founder</span>
              </div>
            </div>

          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/women/22.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>Anna Taylor</h5>
                <p class="text">
                  “Separated they live in Bookmarksgrove right at the coast of the Semantics.”
                </p>
                <span class="role">Marketing Head</span>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/men/12.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>John Carter</h5>
                <p class="text">
                  “A small river named Duden flows by their place and supplies it.”
                </p>
                <span class="role">CEO, Company</span>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
              <div class="testimonial-card">
                <img src="https://randomuser.me/api/portraits/women/18.jpg" alt="user">
                <div class="stars">★★★★★</div>
                <h5>Lisa Brown</h5>
                <p class="text">
                  “It is a paradisematic country, in which roasted parts of sentences fly.”
                </p>
                <span class="role">Project Manager</span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>

  </div>
</section>


<section class="about-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img">
                    <img src="images/construct.webp" alt="About">
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-6">
                <div class="about-content">
                    <h2>About RPG</h2>
                    <p>
                    We are a trusted construction company committed to delivering high-quality
                     building solutions with precision, safety, and reliability. With years of
                      industry experience, we specialize in residential, commercial, and infrastructure
                       projects that meet modern standards and client expectations.
                    </p>

                    <p>
                        Our team of skilled engineers, architects, and workers ensures every project
                         is completed on time and within budget. From planning and design to execution
                          and finishing, we focus on quality workmanship, durable materials, and innovative construction techniques.
                    </p>

                    <a href="about.php" class="btn btn-about">Learn More</a>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="agents-section">
  <div class="container">

    <!-- Section Heading -->
    <div class="text-center mb-5">
      <h2 class="section-title">Our Agents</h2>
      <p class="section-subtitle">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Numquam enim pariatur similique debitis vel nisi qui reprehenderit totam? Quod maiores.
      </p>
    </div>

    <div class="row">

      <!-- Agent 1 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="agent-card">
          <img src="https://randomuser.me/api/portraits/men/32.jpg" class="agent-img" alt="agent">
          <h5>James Doe</h5>
          <span class="role">Real Estate Agent</span>
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere officiis inventore cumque tenetur laboriosam.
          </p>

          <div class="social-icons">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <!-- Agent 2 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="agent-card">
          <img src="https://randomuser.me/api/portraits/men/45.jpg" class="agent-img" alt="agent">
          <h5>Jean Smith</h5>
          <span class="role">Real Estate Agent</span>
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere officiis inventore cumque tenetur laboriosam.
          </p>

          <div class="social-icons">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <!-- Agent 3 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="agent-card">
          <img src="https://randomuser.me/api/portraits/women/65.jpg" class="agent-img" alt="agent">
          <h5>Alicia Huston</h5>
          <span class="role">Real Estate Agent</span>
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Facere officiis inventore cumque tenetur laboriosam.
          </p>

          <div class="social-icons">
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<footer class="footer-section">
    <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h4 class="footer-logo">RPG Constructions</h4>
                <p class="footer-text">
                    We believe in building not just structures, but long-lasting
                     relationships with our clients through transparency, integrity, and excellent service.
                </p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="footer-title">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="#">Projects</a></li>
                    <li><a href="donate.php">Donate</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-title">Support</h5>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Volunteer</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="footer-title">Contact Us</h5>
                <p class="footer-contact">
                    <i class="bi bi-geo-alt"></i> RPG Constructions
                </p>
                <p class="footer-contact">
                    <i class="bi bi-telephone"></i> +91 1234567890
                </p>
                <p class="footer-contact">
                    <i class="bi bi-envelope"></i> rpg@gmail.com
                </p>
            </div>

        </div>

        <hr>

        <div class="text-center footer-bottom">
            <p>© RPGConstructions Designed by Sachin Yadav.</p>
        </div>
    </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>