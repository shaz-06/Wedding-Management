<?php
  include('action.php');
  if(!isset($_SESSION['uname'])){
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
            <a class="nav-link js-scroll active" href="#home">Home</a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link js-scroll" href="#service">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link js-scroll" href="registration/registration.php">Wedding Registration</a>
          </li>
           <li class="nav-item">
            <a class="nav-link js-scroll" href="#das"><?php echo $_SESSION['urname']; ?></a>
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
<div id="das" class="container-fluid pt-5">
  <h2 class="text-center font-weight-bold mb-5">Registered Wedding Management</h2>
  
  <!-- Groom Clients Section -->
  <div class="row mb-5 px-3">
    <div class="col-md-12">
      <div class="card shadow border-0 rounded-lg overflow-hidden">
        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
          <h4 class="mb-0 font-weight-bold"><i class="fa fa-male mr-2"></i> Groom Clients</h4>
          <span class="badge badge-light rounded-pill px-3 py-2 text-primary font-weight-bold">Registered Groom Records</span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="bg-light">
                <tr class="text-secondary small text-uppercase">
                  <th class="px-4 py-3">Client Name</th>
                  <th class="px-4 py-3">Groom Name</th>
                  <th class="px-4 py-3">Wedding Date</th>
                  <th class="px-4 py-3 text-center">Persons</th>
                  <th class="px-4 py-3 text-right">Total Cost</th>
                  <th class="px-4 py-3 text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  if (isset($_SESSION['uname'])) {
                    $sql_groom = "SELECT * FROM registration WHERE client_type='Groom'";
                    $run_groom = db_query($con, $sql_groom);
                    if (db_num_rows($run_groom) == 0) {
                      echo "<tr><td colspan='6' class='text-center py-5 text-muted'>No Groom clients registered yet.</td></tr>";
                    } else {
                      while ($row = db_fetch_array($run_groom)) {
                        $reg_id = $row['reg_id'];
                        echo "
                        <tr class='align-middle'>
                          <td class='px-4 py-4 font-weight-bold text-dark'>{$row['name']}</td>
                          <td class='px-4 py-4'>{$row['dname']}</td>
                          <td class='px-4 py-4'><i class='fa fa-calendar-o mr-2 text-primary'></i>{$row['wdate']}</td>
                          <td class='px-4 py-4 text-center'><span class='badge badge-soft-primary px-3 py-2 rounded'>{$row['pno']}</span></td>
                          <td class='px-4 py-4 text-right font-weight-bold text-success h5 mb-0'>₹ {$row['total_cost']}</td>
                          <td class='px-4 py-4 text-center'>
                            <button class='btn btn-link text-danger del' rid='$reg_id' title='Delete Record'><i class='fa fa-trash-o fa-lg'></i></button>
                          </td>
                        </tr>";
                      }
                    }
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bride Clients Section -->
  <div class="row mb-5 px-3">
    <div class="col-md-12">
      <div class="card shadow border-0 rounded-lg overflow-hidden">
        <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(45deg, #e83e8c, #fd7e14);">
          <h4 class="mb-0 font-weight-bold text-white"><i class="fa fa-female mr-2 text-white"></i> Bride Clients</h4>
          <span class="badge badge-light rounded-pill px-3 py-2 text-danger font-weight-bold">Registered Bride Records</span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead class="bg-light">
                <tr class="text-secondary small text-uppercase">
                  <th class="px-4 py-3">Client Name</th>
                  <th class="px-4 py-3">Bride Name</th>
                  <th class="px-4 py-3">Wedding Date</th>
                  <th class="px-4 py-3 text-center">Persons</th>
                  <th class="px-4 py-3 text-right">Total Cost</th>
                  <th class="px-4 py-3 text-center">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  if (isset($_SESSION['uname'])) {
                    $sql_bride = "SELECT * FROM registration WHERE client_type='Bride'";
                    $run_bride = db_query($con, $sql_bride);
                    if (db_num_rows($run_bride) == 0) {
                      echo "<tr><td colspan='6' class='text-center py-5 text-muted'>No Bride clients registered yet.</td></tr>";
                    } else {
                      while ($row = db_fetch_array($run_bride)) {
                        $reg_id = $row['reg_id'];
                        echo "
                        <tr class='align-middle'>
                          <td class='px-4 py-4 font-weight-bold text-dark'>{$row['name']}</td>
                          <td class='px-4 py-4'>{$row['dlname']}</td>
                          <td class='px-4 py-4'><i class='fa fa-calendar-o mr-2 text-danger'></i>{$row['wdate']}</td>
                          <td class='px-4 py-4 text-center'><span class='badge badge-soft-danger px-3 py-2 rounded'>{$row['pno']}</span></td>
                          <td class='px-4 py-4 text-right font-weight-bold text-success h5 mb-0'>₹ {$row['total_cost']}</td>
                          <td class='px-4 py-4 text-center'>
                            <button class='btn btn-link text-danger del' rid='$reg_id' title='Delete Record'><i class='fa fa-trash-o fa-lg'></i></button>
                          </td>
                        </tr>";
                      }
                    }
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .badge-soft-primary { background-color: #e0f2ff; color: #007bff; }
  .badge-soft-danger { background-color: #fff0f5; color: #e83e8c; }
  .rounded-lg { border-radius: 1rem !important; }
  .shadow { box-shadow: 0 10px 30px rgba(0,0,0,0.075) !important; }
</style>
              
              $sql="SELECT * FROM photoshop WHERE pid='$pid' ";
              $run=db_query($con,$sql);
              $price4 = 0;
              $pname='';
              if(db_num_rows($run)!=0){
                $row=db_fetch_array($run);
                $price4=$row['price'];
                $pname=$row['name'];
              }
             
              $sql="SELECT * FROM decoration WHERE did='$did' ";
              $run=db_query($con,$sql);
              $price5=0;
              $dname = '';
              if(db_num_rows($run) !=0){
                $row=db_fetch_array($run);
                $price5=$row['price'];
                $dname=$row['name'];
              }
              $sql="SELECT * FROM venue WHERE vid='$vid' ";
              $run=db_query($con,$sql);
              $price6 = 0;
              $vname ='';
              if(db_num_rows($run)!=0){
                $row=db_fetch_array($run);
                $price6=$row['price'];
                $vname=$row['name'];
              }
              $sum=$price1+$price2+$price3+$price4+$price5+$price6+$s; 
               echo " <div class='card-body'>
      <h4 class='text-center'>Wedding Couple Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Groom Name :</h5>
          <h5>Bride Name :</h5>
          <h5>Wedding Date :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$d1name</h5>
          <h5>$dlname</h5>
          <h5>$date</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Catering Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Catering Name :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$cname</h5>
          <h5>$price1</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Decoration Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Decoration  :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$dname</h5>
          <h5>$price5</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Music Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Music Style :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$mname</h5>
          <h5>$price3</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Venue Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Venue :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$vname</h5>
          <h5>$price6</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Theme Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Theme Type :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$tname</h5>
          <h5>$price2</h5>
        </div>
      </div><br>
      <h4 class='text-center'>Photoshop Details</h4><hr>
      <div class='row'>
        <div class='col-md-6'>
          <h5>Photo :</h5>
          <h5>Price :</h5>
        </div>
        <div class='col-md-6'>
          <h5>$pname</h5>
          <h5>$price4</h5>
        </div>
      </div>
    </div>
    <div class='card-footer'>
      <h3 class='text-center'>Total Fare :$sum </h3>
    </div>";
            }
          }
          ?>
  
  </div>
</div>
  <!--/ Section Services Star /-->
  <section id="service" class="services-mf route mt-4">
    <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="title-box text-center">
            <h3 class="title-a">
            Select  Services
            </h3>
            <p class="subtitle-a">
             
            </p>
            <div class="line-mf"></div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <a href="venue.php">
          <div class="service-box" style="background-image:url(img/venue.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Venue</b></h2>
              <p class="s-description text-center text-white"><b>
                </b>
              </p>
            </div>
          </div></a>
        </div>
        <div class="col-md-4">
          <a href="theme.php">
           <div class="service-box" style="background-image:url(img/theme.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Theme</b></h2>
              <p class="s-description text-center text-white"><b>
               </b>
              </p>
            </div>
          </div></a>
        </div>
        <div class="col-md-4">
             <a href="cat.php">
           <div class="service-box" style="background-image:url(img/cat.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Catering</b></h2>
              <p class="s-description text-center text-white"><b>
                </b>
              </p>
            </div>
          </div></a>
        </div>
        <div class="col-md-4">
             <a href="music.php">
           <div class="service-box" style="background-image:url(img/dj.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Music</b></h2>
              <p class="s-description text-center text-white"><b>
               </b>
              </p>
            </div>
          </div>
        </div></a>
        <div class="col-md-4">
           <a href="photo.php">
           <div class="service-box" style="background-image:url(img/photo.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Photoshop</b></h2>
              <p class="s-description text-center text-white"><b>
                
              </p>
            </div>
          </div></a>
        </div>
        <div class="col-md-4">
             <a href="decoration.php">
          <div class="service-box" style="background-image:url(img/decoration.jpg); background-size: cover;">
            <div class="service-ico">
            </div>
            <div class="service-content ">
              <h2 class="s-title text-white"> <b>Decoration</b></h2>
              <p class="s-description text-center text-white"><b></b>
                
              </p>
            </div>
          </div></a>
        </div>
      </div>
    </div>
  </section>
  <!--/ Section Services End /-->
   
  <div class="section-counter paralax-mf bg-image" style="background-image: url(img/wed.jpg)">
    <div class="overlay-mf"></div>
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-lg-3">
          <div class="counter-box counter-box pt-4 pt-md-0">
            <div class="counter-ico">
              <span class="ico-circle"><i class="ion-checkmark-round"></i></span>
            </div>
            <div class="counter-num">
              <p class="counter">450</p>
              <span class="counter-text">WORKS COMPLETED</span>
            </div>
          </div>
        </div>
        <div class="col-sm-3 col-lg-3">
          <div class="counter-box pt-4 pt-md-0">
            <div class="counter-ico">
              <span class="ico-circle"><i class="ion-ios-calendar-outline"></i></span>
            </div>
            <div class="counter-num">
              <p class="counter">3</p>
              <span class="counter-text">YEARS OF EXPERIENCE</span>
            </div>
          </div>
        </div>
        <div class="col-sm-3 col-lg-3">
          <div class="counter-box pt-4 pt-md-0">
            <div class="counter-ico">
              <span class="ico-circle"><i class="ion-ios-people"></i></span>
            </div>
            <div class="counter-num">
              <p class="counter">550</p>
              <span class="counter-text">TOTAL CLIENTS</span>
            </div>
          </div>
        </div>
        <div class="col-sm-3 col-lg-3">
          <div class="counter-box pt-4 pt-md-0">
            <div class="counter-ico">
              <span class="ico-circle"><i class="ion-ribbon-a"></i></span>
            </div>
            <div class="counter-num">
              <p class="counter">36</p>
              <span class="counter-text">AWARD WON</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--/ Section Portfolio Star /-->
 

 <section id="about" class="about-mf sect-pt4 route">
    <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="box-shadow-full">
            <div class="row">
              <div class="col-md-6">
                    <div class="about-img">
                      <img src="img/wed2.jpg" class="img-fluid rounded b-shadow-a" alt="">
                    </div>
                 
              </div>
              <div class="col-md-6">
                <div class="about-me pt-4 pt-md-0">
                  <div class="title-box-2">
                    <h5 class="title-left">
                      About me
                    </h5>
                  </div>
                  <p class="lead">
                    
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--/ Section Testimonials Star /-->
  <div class="testimonials paralax-mf bg-image" style="background-image: url(img/wed1.jpeg)">
    <div class="overlay-mf"></div>
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div id="testimonial-mf" class="owl-carousel owl-theme">
            <div class="testimonial-box">
              <div class="author-test">
                <img src="img/rajesh.jpeg" alt="" class="rounded-circle b-shadow-a" style="height: 250px; width: 250px;">
                <span class="author">Shetty's </span>
              </div>
              <div class="content-test">
                <p class="description lead">
                 
                </p>
                <span class="comit"><i class="fa fa-quote-right"></i></span>
              </div>
            </div>
            <div class="testimonial-box">
              <div class="author-test">
                <img src="img/rajeev.jpeg" alt="" class="rounded-circle b-shadow-a" style="height: 250px; width: 250px;">
                <span class="author">Rajeev Kumar</span>
              </div>
              <div class="content-test">
                <p class="description lead">
                  
                </p>
                <span class="comit"><i class="fa fa-quote-right"></i></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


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
                <!--
                  All the links in the footer should remain intact.
                  You can delete the links only if you purchased the pro version.
                  Licensing information: https://bootstrapmade.com/license/
                  Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=DevFolio
                -->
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
