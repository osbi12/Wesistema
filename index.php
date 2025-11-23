<?php
session_start();
include('includes/config.php');

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="img/pb1.png">
    <title>Colégio Padre Builo</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/stilo.css" rel="stylesheet">

</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-warning" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <?php include('includes/header.php'); ?>
        <!-- Spinner End -->



        <!-- 
            <div class="container-xxl py-5 bg-primary hero-header mb-5">
                <div class="container my-5 py-5 px-lg-5">
                    <div class="row g-5 py-5">
                        <div class="col-lg-6 text-center text-lg-start">
                            <h1 class="text-white mb-4 animated zoomIn">All in one SEO tool need to grow your business rapidly</h1>
                            <p class="text-white pb-3 animated zoomIn">Tempor rebum no at dolore lorem clita rebum rebum ipsum rebum stet dolor sed justo kasd. Ut dolor sed magna dolor sea diam. Sit diam sit justo amet ipsum vero ipsum clita lorem</p>
                            <a href="" class="btn btn-light py-sm-3 px-sm-5 rounded-pill me-3 animated slideInLeft">Cadastrar-se</a>
                            <a href="" class="btn btn-outline-light py-sm-3 px-sm-5 rounded-pill animated slideInRight">Iniciar Sessão</a>
                        </div>
                        <div class="col-lg-6 text-center text-lg-start">
                            <img class="img-fluid" src="img/hero.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
        <!--section class="banner">
            <div class="text-box ">
                <p>Onde fazer o meu ensino médio profissional ? <br></p>
                <h1>Seja bem-vindo Ao Colégio Padre Buílo</h1>

                <a href="sobre.html" class="hero-btn">VISITE-NOS</a>
            </div>

        </section-->
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicadores -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" 
                class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" 
                aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" 
                aria-label="Slide 3"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="3000">
            <img src="img/IMG_7013.jpg" class="d-block w-100" alt="Slide 1" 
                 style="height:700px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
               
            </div>
        </div>
        <div class="carousel-item" data-bs-interval="3000">
            <img src="img/IMG_7014.jpg" class="d-block w-100" alt="Slide 2" 
                 style="height:700px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
               
            </div>
        </div>
        <div class="carousel-item" data-bs-interval="3000">
            <img src="img/IMG_7020.jpg" class="d-block w-100" alt="Slide 3" 
                 style="height:700px; object-fit:cover;">
            <div class="carousel-caption d-none d-md-block">
            
            </div>
        </div>
    </div>

    <!-- Botões de navegação -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Próximo</span>
    </button>
</div>

        <!-- Navbar & Hero End -->


        <!-- Full Screen Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content" style="background: rgba(29, 29, 39, 0.7);">
                    <div class="modal-header border-0">
                        <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center justify-content-center">
                        <div class="input-group" style="max-width: 600px;">
                            <input type="text" class="form-control bg-transparent border-light p-3" placeholder="Type search keyword">
                            <button class="btn btn-light px-4"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Full Screen Search End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container px-lg-5">
                <div class="row g-5">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="section-title position-relative mb-4 pb-2">
                            <h6 class="position-relative text-warning ps-4">Sobre o Colégio</h6>
                            <h2 class="mt-2">Um dos Melhores Colégio de ensino técnico a nível de Cabinda</h2>
                        </div>
                        <p class="mb-4">Somos uma das instiuições de referência em Cabinda, uma instituição de ensino
                            privado. Estamos localizados na Província e Município de Cabinda, Bairro Cabassango, depois
                            da retunda do cabassango. Primamos pela qualidade de ensino, para que os nossos alunos
                            tenham altos níveis de desempenho escolar e profissionais. </p>
                            <hr>
                            
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <h6 class="mb-3"><i class="fa fa-check text-warning me-2"></i>Melhores profissionais
                                </h6>
                                <h6 class="mb-0"><i class="fa fa-check text-warning me-2"></i>Staff administrativa
                                </h6>
                            </div>
                            <div class="col-sm-6">
                                <h6 class="mb-3"><i class="fa fa-check text-warning me-2"></i>Suporte 24/7</h6>
                                <h6 class="mb-0"><i class="fa fa-check text-warning me-2"></i>Os preçários Acessíveis
                                </h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-4">
                            <a class="btn btn-warning rounded-pill px-4 me-3" href="about.php">Ler Mais</a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-warning btn-square me-3" href=""><i class="fab fa-instagram"></i></a>
                            <a class="btn btn-outline-warning btn-square" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                  <div class="col-lg-6 text-center">
    <img class="img-fluid wow zoomIn w-50" data-wow-delay="0.5s" 
         src="img/PB.JPG" alt="Imagem do BP">
</div>


                </div>
            </div>
        </div>
        <!-- About End -->


        <!-- Newsletter Start -->
        <div class="container-xxl bg-dark text-white newsletter my-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container px-lg-5">
                <div class="row align-items-center" style="height: 250px;">
                    <div class="col-12 col-md-6">
                        <h3 class="text-white">Pronto Para começar?</h3>
                        <small class="text-white">Envia uma recado no nosso E-mail</small>
                        <div class="position-relative w-100 mt-3">
                            <input class="form-control border-0 rounded-pill w-100 ps-4 pe-5" type="text" placeholder="Enter Your Email" style="height: 48px;">
                            <button type="button" class="btn shadow-none position-absolute top-0 end-0 mt-1 me-2"><i class="fa fa-paper-plane text-primary fs-4"></i></button>
                        </div>
                    </div>
                    <div class="col-md-6 text-center mb-n5 d-none d-md-block">
                        <img class="img-fluid mt-5" style="height: 250px;" src="img/newsletter.png">
                    </div>
                </div>
            </div>
        </div>
        <!-- Newsletter End -->


        <!-- Service Start -->
        <div class="container-xxl py-5">
            <div class="container px-lg-5">
                <div class="section-title position-relative text-center mb-5 pb-2 wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="position-relative d-inline text-warning ps-4">Conheça os nossos cursos</h6>
                    <h2 class="mt-2">OS NOSSOS CURSOS</h2>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Técnico de Informática</h5>
                            <p>Descubra o caminho para o futuro na era digital com nosso curso técnico de informática!
                                Prepare-se para uma jornada emocionante onde você explorará as infinitas possibilidades
                                da tecnologia.</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Técnico de Electrónica</h5>
                            <p>Nossos instrutores especializados irão guiá-lo através de um currículo abrangente. Você
                                terá acesso a laboratórios equipados com as últimas tecnologias.</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Técnico de Petroquímica</h5>
                            <p>Deseja mergulhar em um universo de inovação, desafios e oportunidades ilimitadas? Então o
                                Curso Técnico em Petroquímica é o seu bilhete de entrada para um mundo de descobertas
                                emocionantes e crescimento profissional.</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.1s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Técnico de Finanças</h5>
                            <p>Desbloqueie o potencial da sua carreira com o Curso Técnico em Finanças! Entre no mundo
                                dinâmico e emocionante das finanças, onde cada número conta e cada decisão pode
                                transformar o destino de uma empresa.</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Desenho Projectista</h5>
                            <p>Você é apaixonado por design, fascinado pela precisão e alimenta um desejo incessante de
                                transformar ideias em realidade tangível? Então, nosso Curso Técnico de Desenho
                                Projetista é a sua porta de entrada para um mundo de oportunidades emocionantes!</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                        <div class="service-item d-flex flex-column justify-content-center text-center rounded">
                            <div class="service-icon flex-shrink-0">
                                <i class="fa fa-home fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Técnico de E.Instalações Electricas</h5>
                            <p>Descubra o seu caminho para uma carreira empolgante e cheia de energia com o nosso curso
                                técnico de Energia e Instalações Elétricas!</p>
                            <a class="btn px-3 mt-auto mx-auto" href="service.php">Saber mais</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->


        <!-- Portfolio Start -->

       
        <!-- Portfolio End -->


        <!-- Testimonial Start -->


        <!-- card info -->
        <div class="section-title position-relative text-center mb-5 pb-2 wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="position-relative d-inline text-warning ps-6">Acompanhe as Últimas Notícias do Mundo por aqui
            </h6>
            <h2 class="mt-2">Últimas Notícias</h2>
        </div>
        <!-- Blog Post -->
        <div class="card-container hidden" style="background-color: #1D1D27;">

            <?php
            if (isset($_GET['pageno'])) {
                $pageno = $_GET['pageno'];
            } else {
                $pageno = 1;
            }
            $no_of_records_per_page = 4;
            $offset = ($pageno - 1) * $no_of_records_per_page;


            $total_pages_sql = "SELECT COUNT(*) FROM tblposts";
            $result = mysqli_query($con, $total_pages_sql);
            $total_rows = mysqli_fetch_array($result)[0];
            $total_pages = ceil($total_rows / $no_of_records_per_page);

            $query = mysqli_query($con, "select tblposts.id as pid,tblposts.PostTitle as posttitle,tblposts.PostImage,tblcategory.CategoryName as category,tblcategory.id as cid,tblsubcategory.Subcategory as subcategory,tblposts.PostDetails as postdetails,tblposts.PostingDate as postingdate,tblposts.PostUrl as url from tblposts left join tblcategory on tblcategory.id=tblposts.CategoryId left join  tblsubcategory on  tblsubcategory.SubCategoryId=tblposts.SubCategoryId where tblposts.Is_Active=1 order by tblposts.id desc  LIMIT $offset, $no_of_records_per_page");
            while ($row = mysqli_fetch_array($query)) {
            ?>

                <div class="cardinfo hiddens2" style="     width: 18rem;">
                    <img src="admin/postimages/<?php echo htmlentities($row['PostImage']); ?>" class="card-img-top" alt="<?php echo htmlentities($row['posttitle']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlentities($row['posttitle']); ?></h5>
                        <!--p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card's content.</p-->
                        <p>
                            <!--category-->
                            <a class="badge bg-dark text-decoration-none link-light" href="category.php?catid=<?php echo htmlentities($row['cid']) ?>" style="color:#fff"><?php echo htmlentities($row['category']); ?></a>
                            <!--Subcategory--->
                            <a class="badge bg-dark text-decoration-none link-light" style="color:#fff"><?php echo htmlentities($row['subcategory']); ?></a>
                        </p>
                        <a href="news-details.php?nid=<?php echo htmlentities($row['pid']) ?>" class="btn btn-warning">Ler mais</a>
                    </div>
                    <div class="card-footer text-muted">
                        Postado em <?php echo htmlentities($row['postingdate']); ?>

                    </div>

                </div>

            <?php } ?>
        </div>
        <!-- Pagination -->


        <ul class="pagination justify-content-center mb-4 " style="margin-top: 20px;">
            <li class="page-item"><a href="?pageno=1" class="page-link">Primeiro</a></li>
            <li class="<?php if ($pageno <= 1) {
                            echo 'disabled';
                        } ?> page-item">
                <a href="<?php if ($pageno <= 1) {
                                echo '#';
                            } else {
                                echo "?pageno=" . ($pageno - 1);
                            } ?>" class="page-link">Antes</a>
            </li>
            <li class="<?php if ($pageno >= $total_pages) {
                            echo 'disabled';
                        } ?> page-item">
                <a href="<?php if ($pageno >= $total_pages) {
                                echo '#';
                            } else {
                                echo "?pageno=" . ($pageno + 1);
                            } ?> " class="page-link">Proximo</a>
            </li>
            <li class="page-item"><a href="?pageno=<?php echo $total_pages; ?>" class="page-link">Ultimo</a>
            </li>
        </ul>

    </div>
    <!-- card info End -->
    <!-- Testimonial End -->


    <!-- Team Start -->
    


    <!-- Footer Start -->
    <?php include('includes/footer.php'); ?>

    <!-- JavaScript Aparition -->
    <script src="js/script.js"></script>
    <script src="js/card.js"></script>
    <script src="js/card2.js"></script>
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