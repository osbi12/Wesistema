<?php
include('includes/config.php');
session_start();

$id = intval($_GET['id']); // id do curso

// busca os detalhes do curso
$query = mysqli_query($con, "SELECT * FROM cursos WHERE id='$id'");
$curso = mysqli_fetch_assoc($query);

if (!$curso) {
    echo "<h2 style='text-align:center; margin-top:50px;'>Curso não encontrado.</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($curso['titulo']) ?> | Colégio Padre Builo</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Icon Font -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Bootstrap & Custom CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php include('includes/header.php'); ?>

    <div class="container py-5" style="margin-top:rem;">
        <div class="row">
            <div class="col-lg-8">

                <div class="card mb-7 shadow-sm">
                    <?php if (!empty($curso['imagem'])): ?>
                        <img class="card-img-top mb-4" src="admin/postimages/<?= htmlspecialchars($curso['imagem']) ?>" alt="<?= htmlspecialchars($curso['titulo']) ?>" style="object-fit:cover; max-height:400px; margin-bottom:30px;">
                    <?php endif; ?>

                    <div class="card-body">
                        <h2 class="card-title text-primary"><?= htmlspecialchars($curso['titulo']) ?></h2>
                        <span class="badge bg-secondary mb-3"><?= htmlspecialchars($curso['categoria']) ?></span>

                        <p class="text-muted mb-1">
                            <i class="bi bi-calendar3"></i>
                            Publicado em <?= date("d/m/Y", strtotime($curso['data_cadastro'])) ?>
                        </p>
                        <hr>

                        <p class="card-text fs-5"><?= nl2br(htmlspecialchars($curso['descricao'])) ?></p>

                        <hr>
                        <p>
                            <strong>Partilhar:</strong>
                            <?php $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $url ?>" target="_blank">Facebook</a> |
                            <a href="https://twitter.com/share?url=<?= $url ?>" target="_blank">Twitter</a> |
                            <a href="https://web.whatsapp.com/send?text=<?= $url ?>" target="_blank">Whatsapp</a> |
                            <a href="http://www.linkedin.com/shareArticle?mini=true&url=<?= $url ?>" target="_blank">LinkedIn</a>
                        </p>
                    </div>
                </div>

                <!-- Comentários -->
                <div class="card my-4">
                    <h5 class="card-header">Deixe um comentário:</h5>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3">
                                <label>Nome Completo</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Comentário</label>
                                <textarea name="comment" rows="3" class="form-control" required></textarea>
                            </div>

                            <button type="submit" name="submit" class="btn btn-primary">Enviar</button>
                        </form>
                    </div>
                </div>

                <?php
                // Inserir comentário
                if (isset($_POST['submit'])) {
                    $name = mysqli_real_escape_string($con, $_POST['name']);
                    $email = mysqli_real_escape_string($con, $_POST['email']);
                    $comment = mysqli_real_escape_string($con, $_POST['comment']);

                    $query = "INSERT INTO comentarios_cursos (curso_id, nome, email, comentario, data_postagem, status) 
                              VALUES ('$id', '$name', '$email', '$comment', NOW(), 0)";
                    mysqli_query($con, $query);

                    echo "<div class='alert alert-success mt-3'>Comentário enviado para aprovação!</div>";
                }

                // Exibir comentários aprovados
                $comentarios = mysqli_query($con, "SELECT nome, comentario, data_postagem FROM comentarios_cursos WHERE curso_id='$id' AND status=1 ORDER BY data_postagem DESC");
                while ($row = mysqli_fetch_assoc($comentarios)): ?>
                    <div class="media mb-4 border-bottom pb-3">
                        <img class="d-flex mr-3 rounded-circle" src="images/usericon.png" alt="" width="50">
                        <div class="media-body">
                            <h6 class="mt-0"><?= htmlspecialchars($row['nome']) ?> 
                                <small class="text-muted">(<?= date("d/m/Y H:i", strtotime($row['data_postagem'])) ?>)</small>
                            </h6>
                            <?= htmlspecialchars($row['comentario']) ?>
                        </div>
                    </div>
                <?php endwhile; ?>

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

