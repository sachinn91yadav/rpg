<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sachiny9151@gmail.com'; // OWNER EMAIL
        $mail->Password   = 'fkostwyymuoxcurd';      // EMAIL PASSWORD
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email Settings
        $mail->setFrom('sachiny9151@gmail.com', 'Contact');
        $mail->addAddress('sachiny9151@gmail.com');   // OWNER MAIL
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject ?: 'New Contact Query';
        $mail->Body    = "
            <h3>New Contact Message</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>

            <p><b>Message:</b><br>$message</p>
        ";

        $mail->send();
        $success = "Your message sent sucessfully";
    } catch (Exception $e) {
        echo "Message could not be sent.";
    }
}
?>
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
<?php if (isset($success) && $success == true): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var successModal = new bootstrap.Modal(
                document.getElementById('successModal')
            );
            successModal.show();
        });
    </script>
<?php endif; ?>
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


<section class="contact-section">
  <div class="container">
    <div class="row align-items-start">

      <!-- Left Info -->
      <div class="col-lg-4 mb-5 mb-lg-0">
        <div class="contact-info">

          <div class="info-item">
            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <h6>Location:</h6>
              <p>43 Raymouth Rd. Baltemoer,<br>London 3910</p>
            </div>
          </div>

          <div class="info-item">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div>
              <h6>Open Hours:</h6>
              <p>Sunday–Friday:<br>11:00 AM – 23:00 PM</p>
            </div>
          </div>

          <div class="info-item">
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <div>
              <h6>Email:</h6>
              <p>info@untree.co</p>
            </div>
          </div>

          <div class="info-item">
            <div class="icon"><i class="fas fa-phone"></i></div>
            <div>
              <h6>Call:</h6>
              <p>+1 1234 55488 55</p>
            </div>
          </div>

        </div>
      </div>

      <!-- Right Form -->
      <div class="col-lg-8">
        <form class="contact-form" action="" method="post">
                  <?php if(isset($success)){ ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    &#x2714; <?= $success ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php } ?>

          <div class="row">
            <div class="col-md-6 mb-3">
              <input type="text" class="form-control" name="name" placeholder="Your Name">
            </div>
            <div class="col-md-6 mb-3">
              <input type="email" class="form-control" name="email" placeholder="Your Email">
            </div>
          </div>

          <div class="mb-3">
            <input type="text" class="form-control" name="subject" placeholder="Subject">
          </div>

          <div class="mb-3">
            <textarea class="form-control" rows="6" name="message" placeholder="Message"></textarea>
          </div>

          <button type="submit" class="btn-submit">Send Message</button>
        </form>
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
            <p>© ShreeMeeraCorp Designed by Sachin Yadav.</p>
        </div>
    </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>