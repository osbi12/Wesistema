<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Pesquisa de cursos - Colégio Padre Builo">
    <meta name="author" content="">

    <title>Pesquisa de Cursos | Colégio Padre Builo</title>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php include('includes/header.php'); ?>

    <div class="container" style="padding-top: 7%;">
        <div class="row" style="margin-top: 4%">

            <!-- Resultados de pesquisa -->
            <div class="col-md-8">

                <?php
                // Captura o termo de pesquisa
                if (!empty($_POST['searchtitle'])) {
                    $st = $_SESSION['searchtitle'] = mysqli_real_escape_string($con, $_POST['searchtitle']);
                } else {
                    $st = $_SESSION['searchtitle'];
                }

                // Paginação
                if (isset($_GET['pageno'])) {
                    $pageno = $_GET['pageno'];
                } else {
                    $pageno = 1;
                }

                $no_of_records_per_page = 6;
                $offset = ($pageno - 1) * $no_of_records_per_page;

                $total_pages_sql = "SELECT COUNT(*) FROM cursos WHERE titulo LIKE '%$st%'";
                $result = mysqli_query($con, $total_pages_sql);
                $total_rows = mysqli_fetch_array($result)[0];
                $total_pages = ceil($total_rows / $no_of_records_per_page);

                // Pesquisa de cursos
                $query = mysqli_query($con, "SELECT id, titulo, descricao, imagem, categoria, data_cadastro 
                                             FROM cursos 
                                             WHERE titulo LIKE '%$st%' OR descricao LIKE '%$st%' 
                                             ORDER BY data_cadastro DESC 
                                             LIMIT $offset, $no_of_records_per_page");

                $rowcount = mysqli_num_rows($query);

                if ($rowcount == 0) {
                    echo "<div class='alert alert-warning'>Nenhum curso encontrado com o termo <strong>" . htmlspecialchars($st) . "</strong>.</div>";
                } else {
                    while ($row = mysqli_fetch_assoc($query)) {
                ?>

                <div class="card mb-4 shadow-sm">
                    <?php if (!empty($row['imagem'])): ?>
                    <img src="admin/postimages/<?php echo htmlentities($row['imagem']); ?>" class="card-img-top"
                        alt="<?php echo htmlentities($row['titulo']); ?>"
                        style="object-fit:cover; height:300px; width:100%;">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <?php echo htmlentities($row['titulo']); ?>
                        </h5>
                        <p class="card-text">
                            <?php echo substr(htmlentities($row['descricao']), 0, 200) . '...'; ?>
                        </p>
                        <p>
                            <span class="badge bg-secondary"><?php echo htmlentities($row['categoria']); ?></span>
                        </p>
                        <a href="service.php?id=<?php echo htmlentities($row['id']); ?>" class="btn btn-outline-primary">
                            Ver detalhes
                        </a>
                    </div>
                    <div class="card-footer text-muted">
                        Publicado em <?php echo date("d/m/Y", strtotime($row['data_cadastro'])); ?>
                    </div>
                </div>

                <?php } ?>

                <!-- Paginação -->
                <ul class="pagination justify-content-center mb-4">
                    <li class="page-item"><a href="?pageno=1" class="page-link">Primeiro</a></li>

                    <li class="page-item <?php if ($pageno <= 1) echo 'disabled'; ?>">
                        <a href="<?php if ($pageno <= 1) { echo '#'; } else { echo '?pageno=' . ($pageno - 1); } ?>"
                            class="page-link">Anterior</a>
                    </li>

                    <li class="page-item <?php if ($pageno >= $total_pages) echo 'disabled'; ?>">
                        <a href="<?php if ($pageno >= $total_pages) { echo '#'; } else { echo '?pageno=' . ($pageno + 1); } ?>"
                            class="page-link">Próximo</a>
                    </li>

                    <li class="page-item"><a href="?pageno=<?php echo $total_pages; ?>" class="page-link">Último</a></li>
                </ul>

                <?php } ?>
            </div>

            <!-- Sidebar -->
            <?php include('includes/sidebar1.php'); ?>

        </div>
    </div>

    <?php include('includes/footer.php'); ?>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
