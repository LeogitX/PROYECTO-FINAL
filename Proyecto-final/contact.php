<?php

include 'Formulario/EnvioForm.php';
$formulario = new Formulario();
$errores = $formulario->procesarForm();



?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Leandro Libros</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


  <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">

  <link rel="stylesheet" href="css/jquery.fancybox.min.css">

  <link rel="stylesheet" href="css/bootstrap-datepicker.css">

  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

  <link rel="stylesheet" href="css/aos.css">
  <link href="css/jquery.mb.YTPlayer.min.css" media="all" rel="stylesheet" type="text/css">

  <link rel="stylesheet" href="css/style.css">



</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>


    <div class="py-2 bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-9 d-none d-lg-block">
            <a href="#" class="small mr-3"><span class="icon-question-circle-o mr-2"></span> Tienes preguntas?</a> 
            <a href="#" class="small mr-3"><span class="icon-phone2 mr-2"></span> 829-801-9030</a> 
            <a href="#" class="small mr-3"><span class="icon-envelope-o mr-2"></span> leandrocalderon08@gmail.com</a> 
          </div>

        </div>
      </div>
    </div>
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">

      <div class="container">
        <div class="d-flex align-items-center">
          <div class="site-logo">
            <a href="index.php" class="d-block">
              <img src="images/logo.png" alt="Image" class="img-fluid">
            </a>
          </div>
          <div class="mr-auto">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li class="active">
                  <a href="index.php" class="nav-link text-left">Inicio</a>
                </li>
                <li>
                  <a href="about.php" class="nav-link text-left">Acerca de</a>
                </li>
                <li>
                  <a href="libros.php" class="nav-link text-left">Libros</a>
                </li>
                <li>
                  <a href="autores.php" class="nav-link text-left">Autores</a>
                </li>
                <li>
                  <a href="contact.php" class="nav-link text-left">Contacto</a>
                </li>
              </ul>                                                                
            </nav>

          </div>
          <div class="ml-auto">
            <div class="social-wrap">
              <a href="#"><span class="icon-facebook"></span></a>
              <a href="#"><span class="icon-twitter"></span></a>
              <a href="#"><span class="icon-linkedin"></span></a>

              <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black"><span
                class="icon-menu h3"></span></a>
              </div>
            </div>

          </div>
        </div>

      </header>


      <div class="intro-section small" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
          <div class="row align-items-center justify-content-center">
            <div class="col-md-7 mx-auto text-center" data-aos="fade-up">
              <div class="intro">
                <h1>Contactanos</h1>
                <p>Estamos aquí para ayudarte. Por favor, no dudes en ponerte en contacto con nosotros. </p>
                <p><a href="#" class="btn btn-primary">Empezar</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="site-section">
        <div class="container">
          <form method="POST">
            <?php $mensaje = isset($_GET['ok']) && $_GET['ok'] == 1; ?>
            <div class="row">
            <div class="col-md-6 form-group">
              <label for="nombre">Nombre</label>
              <input type="text" name="nombre" id="nombre" class="form-control form-control-lg">
            </div>
            <div class="col-md-6 form-group">
              <label for="apellido">Apellido</label>
              <input type="text" name="apellido" id="apellido" class="form-control form-control-lg">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label for="correo">Correo Electrónico</label>
              <input type="text" name="correo" id="correo" class="form-control form-control-lg">
            </div>
            <div class="col-md-6 form-group">
              <label for="tel">Número de Teléfono</label>
              <input type="text" name="tel" id="tel" class="form-control form-control-lg">
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 form-group">
              <label for="mensaje">Mensaje</label>
              <textarea name="mensaje" id="mensaje" cols="30" rows="10" class="form-control"></textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <input type="submit" name="boton" value="Enviar Mensaje" class="btn btn-primary btn-lg px-5">
            </div>
          </div>
          
        </form>   
        
        
        <?php
        if($mensaje): ?> <div class="alert alert-primary mt-3 container" role="alert">Informacion Enviada</div> 
        <script> window.history.replaceState({}, document.title, 'contact.php'); </script>
        <?php endif; ?>


      <?php if (!empty($errores)): ?>
      <div class="alert alert-danger container">
       <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach; ?>
       </ul>
      </div>
      <?php endif; ?>

        </div>
      </div>

      
      <div class="footer">
        <div class="container">
          <div class="row">
            <div class="col-lg-3">
              <p class="mb-4"><img src="images/logo_footer.png" alt="Image" class="img-fluid"></p>
            </div>
            <div class="col-lg-3">
              <h3 class="footer-heading"><span>Soluciones</span></h3>
              <ul class="list-unstyled">
                <li><a href="#">Inversión</a></li>
                <li><a href="#">Fondos Financieros</a></li>
                <li><a href="#">Crecimiento Empresarial</a></li>
                <li><a href="#">Soporte de por Vida</a></li>
                <li><a href="#">Contabilidad Avanzada</a></li>
              </ul>
            </div>
            <div class="col-lg-3">
              <h3 class="footer-heading"><span>Servicios</span></h3>
              <ul class="list-unstyled">
                <li><a href="#">Inversión</a></li>
                <li><a href="#">Fondos Financieros</a></li>
                <li><a href="#">Crecimiento Empresarial</a></li>
                <li><a href="#">Soporte de por Vida</a></li>
                <li><a href="#">Contabilidad Avanzada</a></li>
              </ul>
            </div>
            <div class="col-lg-3">
              <h3 class="footer-heading"><span>Contacto</span></h3>
              <ul class="list-unstyled">
                <li><a href="#">Centro de Ayuda</a></li>
                <li><a href="#">Comunidad de Soporte</a></li>
                <li><a href="#">Prensa</a></li>
                <li><a href="#">Comparte tu Historia</a></li>
                <li><a href="#">Nuestros Patrocinadores</a></li>
              </ul>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="copyright">
                <p>
                  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
                  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>


    </div>
    <!-- .site-wrap -->


    <!-- loader -->
    <div id="loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#51be78"/></svg></div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/bootstrap-datepicker.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.mb.YTPlayer.min.js"></script>




    <script src="js/main.js"></script>

  </body>

  </html>