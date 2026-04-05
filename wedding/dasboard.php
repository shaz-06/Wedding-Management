<?php
  include('action.php');
  if(!isset($_SESSION['name'])){
    header('location:index.php');
  } 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Wedding Party</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="img/wed3.jpg" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Bootstrap CSS File -->
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">
</head>

<body id="page-top">

  <!--/ Nav Star /-->
  <nav class="navbar navbar-b navbar-trans navbar-expand-md fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand js-scroll" href="#page-top">Shetty's Wedding Planner</a>
      <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbarDefault"
        aria-controls="navbarDefault" aria-expanded="false" aria-label="Toggle navigation">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <div class="navbar-collapse collapse justify-content-end" id="navbarDefault">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link js-scroll active" href="registration/venue.php">Venue</a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/theme.php">Theme</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/music.php">Music</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/catering.php">Catering</a>
          </li>
           <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/photoshop.php">PhotoShop</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/decoration.php">Decoration</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="checkbooking.php">Check Booking</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/logout.php">Log out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!--/ Nav End /-->

  <!--/ Intro Skew Star /-->
  <div id="home" class="intro route bg-image" style="background-image: url(img/wed3.jpg)">
    <div class="overlay-itro"></div>
    <div class="intro-content display-table">
      <div class="table-cell">
        <div class="container">
          <!--<p class="display-6 color-d">Hello, world!</p>-->
          <h1 class="intro-title mb-4">Shetty's Wedding Planner</h1>
          <p class="intro-subtitle"><span class="text-slider-items">Find your best Match,Make Your Wedding Memorable,Hire Us. Rest on Us</span><strong class="text-slider"></strong></p>
          <!-- <p class="pt-3"><a class="btn btn-primary btn js-scroll px-4" href="#about" role="button">Learn More</a></p> -->
        </div>
      </div>
    </div>
  </div>
  <!--/ Intro Skew End /-->
  <div class="container text-center mt-5">
    <div class="row justify-content-center pt-4">
      <div class="col-md-5 mb-4">
        <a href="registration/groom_reg.php" class="btn btn-primary btn-lg btn-block py-4 shadow-lg rounded-pill hover-transform">
          <i class="fa fa-male fa-2x mb-2 d-block"></i>
          <span class="h4 font-weight-bold">ADD GROOM DETAILS</span>
        </a>
      </div>
      <div class="col-md-5 mb-4">
        <a href="registration/bride_reg.php" class="btn btn-danger btn-lg btn-block py-4 shadow-lg rounded-pill hover-transform" style="background: linear-gradient(45deg, #e83e8c, #fd7e14); border: none;">
          <i class="fa fa-female fa-2x mb-2 d-block"></i>
          <span class="h4 font-weight-bold">ADD BRIDE DETAILS</span>
        </a>
      </div>
    </div>
  </div>

  <style>
    .hover-transform { transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .hover-transform:hover { transform: translateY(-8px); }
    .rounded-pill { border-radius: 50rem !important; }
    .shadow-lg { box-shadow: 0 1rem 3rem rgba(0,0,0,0.175) !important; }
  </style>

  <h2 class="text-center mt-5 font-weight-bold">Registered Wedding Entries</h2>
  <br>
   <div class="container mt-4">
     <div class="card">
        <div class="card-header bg-dark text-white">
          <div class="row text-center font-weight-bold">
            <div class="col-md-2">Client Name</div>
            <div class="col-md-2">Type</div>
            <div class="col-md-2">Groom/Bride</div>
            <div class="col-md-2">Wedding Date</div>
            <div class="col-md-2">Guests</div>
            <div class="col-md-2">Total Cost</div>
          </div>
        </div>
        <div class="card-body">
           <?php
             if (isset($_SESSION['name'])) {
               $sql="SELECT * FROM registration ORDER BY reg_id DESC";
               $run=db_query($con,$sql);
               while($row=db_fetch_array($run)){
                 $name=$row['name'];
                 $type=$row['client_type'];
                 $gname=$row['dname'];
                 $bname=$row['dlname'];
                 $date=$row['wdate'];
                 $pno=$row['pno'];
                 $cost=$row['total_cost'];
                 
                 // Manual display logic: show the one that has a name
                 $couple_name = ($type == "Groom") ? $gname : $bname;
                 $badge_class = ($type == "Groom") ? "badge-primary" : "badge-danger";

                 echo "
                 <div class='row text-center align-items-center mb-3 py-2 border-bottom'>
                   <div class='col-md-2'><h6 class='mb-0'>$name</h6></div>
                   <div class='col-md-2'><span class='badge $badge_class px-3 py-2 rounded-pill'>$type</span></div>
                   <div class='col-md-2'><h6 class='mb-0'>" . ($couple_name ?: '-') . "</h6></div>
                   <div class='col-md-2'><h6 class='mb-0'>$date</h6></div>
                   <div class='col-md-2'><h6 class='mb-0'>$pno</h6></div>
                   <div class='col-md-2'><h6 class='mb-0 text-success font-weight-bold'>₹ $cost</h6></div>
                 </div>";
               }
             }
           ?>
       </div>
     </div>
   </div>
  

  <!--/ Section Services Star /-->

  <!--/ Section Blog Star /-->
  <!--/ Section Blog End /-->
  
  <!--/ Section Contact-Footer Star /-->
  <section class="paralax-mf footer-paralax bg-image sect-mt4 route" style="background-image: url(img/wed2.jpg)">
    <div class="overlay-mf"></div>
    <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="contact-mf">
            <div id="contact" class="box-shadow-full">
              <div class="row">
                <div class="col-md-6">
                  <div class="title-box-2 pt-4 pt-md-0">
                    <h5 class="title-left">
                      Get in Touch
                    </h5>
                  </div>
                  <div class="more-info">
                    <p class="lead">
                      Shetty's Wedding Headquater
                     </p>
                    <ul class="list-ico">
                      <li><span class="ion-ios-location"></span>Bengaluru</li>
                      <li><span class="ion-ios-telephone"></span> 6363849864</li>
                      <li><span class="ion-email"></span> shashankshetty3219@gmail.com</li>
                    </ul>
                  </div>
                  <div class="socials">
                    <ul>
                      <li><a href=""><span class="ico-circle"><i class="ion-social-facebook"></i></span></a></li>
                      <li><a href=""><span class="ico-circle"><i class="ion-social-instagram"></i></span></a></li>
                      <li><a href=""><span class="ico-circle"><i class="ion-social-twitter"></i></span></a></li>
                      <li><a href=""><span class="ico-circle"><i class="ion-social-pinterest"></i></span></a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <div class="copyright-box">
              <p class="copyright">&copy; Copyright <strong>Shetty's Wedding Planner</strong>. All Rights Reserved</p>
              <div class="credits">
                Designed by <a href="#">Rajesh Rathod and Rajeev Kumar</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </section>
  <!--/ Section Contact-footer End /-->

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
  <div id="preloader"></div>

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/popper/popper.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/counterup/jquery.waypoints.min.js"></script>
  <script src="lib/counterup/jquery.counterup.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/lightbox/js/lightbox.min.js"></script>
  <script src="lib/typed/typed.min.js"></script>
  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

</body>
</html>
