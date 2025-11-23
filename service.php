<?php
include('includes/config.php');

// busca cursos ativos
$result = mysqli_query($con, "
    SELECT id, titulo, descricao, categoria, imagem, data_cadastro 
    FROM cursos 
    ORDER BY data_cadastro DESC
");

$cursos = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cursos[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Colégio Padre Builo - Cursos</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Bootstrap & Template Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
<div class="container-xxl bg-white p-0">

    <!-- Navbar Start -->
    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="index.php" class="navbar-brand p-0">
                <h1 class="text-warning"><span class="fs-5">Colégio Padre Builo</span></h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="index.php" class="nav-item nav-link">Página Inicial</a>
                    <a href="about.php" class="nav-item nav-link">Sobre</a>
                    <a href="service.php" class="nav-item nav-link active">Cursos</a>
                    <a href="contact.php" class="nav-item nav-link">Contactos</a>
                </div>
                <a href="admin/" class="btn btn-warning text-light rounded-pill py-2 px-4 ms-3">Admin</a>
            </div>
        </nav>

        <div class="container-xxl bg-gray hero-header mb-3">
            <div class="container px-lg-5">
                <div class="row">
                    <div class="col-12 text-center py-3">
                        <h1 class="text-white animated zoomInSoft mb-2">Nossos Cursos</h1>
                        <hr class="bg-white mx-auto mt-0" style="width: 90px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Cursos Start -->
    <div class="container-xxl py-5">
        <div class="container px-lg-5">
            <div class="section-title position-relative text-center mb-5 pb-2 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="position-relative d-inline text-black ps-4">Nossos Cursos</h1>
                <h2 class="mt-2">Veja os cursos disponíveis</h2>
            </div>

            <div class="row g-4 portfolio-container">
                <?php if (!empty($cursos)): ?>
                    <?php foreach ($cursos as $curso): ?>
                        <div class="col-lg-4 col-md-6 portfolio-item wow zoomIn" data-wow-delay="0.1s">
                            <div class="position-relative rounded overflow-hidden">
                                <?php if (!empty($curso['imagem'])): ?>
                                    <img class="img-fluid w-100" 
                                         src="admin/postimages/<?= htmlspecialchars($curso['imagem']) ?>" 
                                         alt="<?= htmlspecialchars($curso['titulo']) ?>" 
                                         style="height:250px; object-fit:cover;">
                                <?php else: ?>
                                    <img class="img-fluid w-100" src="https://via.placeholder.com/400x250?text=Sem+Imagem" alt="sem imagem">
                                <?php endif; ?>

                                <div class="portfolio-overlay d-flex flex-column justify-content-end">
                                    <a class="btn btn-light" href="admin/postimages/<?= htmlspecialchars($curso['imagem']) ?>" data-lightbox="portfolio">
                                        <i class="fa fa-plus fa-2x text-primary"></i>
                                    </a>
                                    <div class="mt-auto">
                                        <small class="text-white">
                                            <i class="fa fa-folder me-2"></i><?= htmlspecialchars($curso['categoria']) ?>
                                        </small>

                                        <!-- ✅ LINK ATUALIZADO -->
                                        <a class="h5 d-block text-white mt-1 mb-0" href="curso-detalhes.php?id=<?= $curso['id'] ?>">
                                            <?= htmlspecialchars($curso['titulo']) ?>
                                        </a>

                                        <p class="text-white small mt-2"><?= nl2br(htmlspecialchars($curso['descricao'])) ?></p>
                                        <small class="text-light">
                                            Criado em: <?= date("d/m/Y", strtotime($curso['data_cadastro'])) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">Nenhum curso disponível no momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Cursos End -->

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/isotope/isotope.pkgd.min.js"></script>
<script src="lib/lightbox/js/lightbox.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
