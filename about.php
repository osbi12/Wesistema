<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Colégio Padre Builo</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-warning" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0 ">
                    <h1 class="text-warning"> <span class="fs-5">Colegio Padre Builo</span></h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.php" class="nav-item nav-link ">Página Inicial</a>
                        <a href="about.php" class="nav-item nav-link active">Sobre</a>
                        <a href="service.php" class="nav-item nav-link">Cursos</a>
                       
                        <!--div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Páginas</a>
                            <div class="dropdown-menu m-0">
                                <a href="team.html" class="dropdown-item">Nossa Direcção</a>
                                <a href="testimonial.html" class="dropdown-item">Testemunhas</a>
                                <<a href="404.html" class="dropdown-item">404 Page</a>>
                            </div-->
                    </div>
                    <a href="contact.php" class="nav-item text-light nav-link">Contactos</a>
                </div>
                <form name="search" action="search.php" method="post">
                    <div class="input-group">

                        <input type="text" name="searchtitle" class="form-control" placeholder="Pesquise aqui..."
                            required>
                        <span class="input-group-btn">
                            <button class="btn btn-warning  py-2 px-4 ms-3  " type="submit">Vai!</button>
                        </span>
                </form>
                <!--button action="search.php" method="post" type="submit" class="btn text-secondary ms-3"
                data-bs-toggle="modal" data-bs-target="#searchModal">
                <i class="fa fa-search"></i>
            </button-->

                <a href="admin/" class="btn btn-warning text-light rounded-pill py-2 px-4 ms-3">Admin</a>
        </div>
        </nav>


        <!-- Full Screen Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content" style="background: rgba(29, 29, 39, 0.7); ">
                    <div class="modal-header border-0">
                        <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center justify-content-center">
                        <div class="input-group" style="max-width: 600px;">
                            <input type="text" class="form-control bg-transparent border-light p-3"
                                placeholder="Type search keyword">
                            <button class="btn btn-light px-4"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Full Screen Search End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container px-lg-5" style="padding-top: 7%;">
                <div class="row g-5">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="section-title position-relative mb-4 pb-2">
                            <h6 class="position-relative text-warning ps-4">Sobre nós</h6>
                            <h2 class="mt-2">Um dos Melhores Colégio de ensino técnico a nível de Cabinda</h2>
                        </div>
                        <p class="mb-4">Somos uma das instiuições de referência em Cabinda, uma instituição de
                            ensino
                            privado. Estamos localizados na Província e Município de Cabinda, Bairro Cabassango,
                            depois
                            da retunda do cabassango. Primamos pela qualidade de ensino, para que os nossos alunos
                            tenham altos níveis de desempenho escolar e profissionais. </p>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <h6 class="mb-3"><i class="fa fa-check text-warning me-2"></i>Melhores profissionais
                                </h6>
                                <h6 class="mb-0"><i class="fa fa-check text-warning me-2"></i>Equipa administrativa
                                </h6>
                            </div>
                            <div class="col-sm-6">
                                <h6 class="mb-3"><i class="fa fa-check text-warning me-2"></i>Suporte 24/7</h6>
                                <h6 class="mb-0"><i class="fa fa-check text-warning me-2"></i>Os preçários
                                    Acessíveis
                                </h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <a class="btn btn-warning rounded-pill px-4 me-3" href="">Ler Mais</a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i
                                    class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i
                                    class="fab fa-instagram"></i></a>
                            <a class="btn btn-outline-warning btn-square" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img class="img-fluid wow zoomIn" data-wow-delay="0.5s" src="img/IMG_7015.png" width="300px">
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Newsletter Start -->
        <div class="container-xxl bg-warning newsletter my-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container px-lg-5">
                <div class="row align-items-center" style="height: 250px;">
                    <div class="col-12 col-md-6">
                        <h3 class="text-white">Pronto Para começar?</h3>
                        <small class="text-white">Envia uma recado no nosso E-mail</small>
                        <div class="position-relative w-100 mt-3">
                            <input class="form-control border-0 rounded-pill w-100 ps-4 pe-5" type="text"
                                placeholder="Enter Your Email" style="height: 48px;">
                            <button type="button" class="btn shadow-none position-absolute top-0 end-0 mt-1 me-2"><i
                                    class="fa fa-paper-plane text-primary fs-4"></i></button>
                        </div>
                    </div>
                    <div class="col-md-6 text-center mb-n5 d-none d-md-block">
                        <img class="img-fluid mt-5" style="height: 250px;" src="img/newsletter.png">
                    </div>
                </div>
            </div>
        </div>


        <!-- Team Start -->
      <!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container px-lg-5">
        <div class="section-title position-relative text-center mb-5 pb-2">
            <h6 class="position-relative d-inline text-warning ps-4">Equipa administrativa</h6>
            <h2 class="mt-2">Conheça os nossos membros</h2>
        </div>
        <div class="row g-4">
            <?php 
            include('admin/includes/config.php');
            $query=mysqli_query($con,"SELECT * FROM tblteam WHERE Is_Active=1");
            while($row=mysqli_fetch_array($query)){ ?>
            <div class="col-lg-4 wow fadeInUp">
                <div class="team-item">
                    <div class="d-flex">
                        <div class="flex-shrink-0 d-flex flex-column align-items-center mt-4 pt-5" style="width: 75px;">
                            <?php if($row['Facebook']){ ?><a class="btn btn-square text-primary bg-white my-1" href="<?php echo $row['Facebook'];?>" target="_blank"><i class="fab fa-facebook-f"></i></a><?php } ?>
                            <?php if($row['Twitter']){ ?><a class="btn btn-square text-primary bg-white my-1" href="<?php echo $row['Twitter'];?>" target="_blank"><i class="fab fa-twitter"></i></a><?php } ?>
                            <?php if($row['Instagram']){ ?><a class="btn btn-square text-warning bg-white my-1" href="<?php echo $row['Instagram'];?>" target="_blank"><i class="fab fa-instagram"></i></a><?php } ?>
                            <?php if($row['Linkedin']){ ?><a class="btn btn-square text-primary bg-white my-1" href="<?php echo $row['Linkedin'];?>" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php } ?>
                        </div>
                        <img class="img-fluid rounded w-100" src="admin/<?php echo $row['Image'];?>" alt="">
                    </div>
                    <div class="px-4 py-3">
                        <h5 class="fw-bold m-0"><?php echo $row['Name'];?></h5>
                        <small><?php echo $row['Position'];?></small>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- Team End -->

        <!-- Team End -->


        <!-- Footer Start -->
        <?php include('includes/footer.php'); ?>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top pt-2"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/isotope/isotope.pkgd.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>