<?php
session_start();
include('includes/config.php');
//Genrating CSRF Token
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['submit'])) {
    //Verifying CSRF Token
    if (!empty($_POST['csrftoken'])) {
        if (hash_equals($_SESSION['token'], $_POST['csrftoken'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $comment = $_POST['comment'];
            $postid = intval($_GET['nid']);
            $st1 = '0';
            $query = mysqli_query($con, "insert into tblcomments(postId,name,email,comment,status) values('$postid','$name','$email','$comment','$st1')");
            if ($query) :
                echo "<script>alert('O seu comentário foi enviado com sucesso e será exibido após aprovação do administrador. ');</script>";
                unset($_SESSION['token']);
            else :
                echo "<script>alert('Algo deu errado. Por favor, tente novamente.');</script>";

            endif;
        }
    }
}
$postid = intval($_GET['nid']);

$sql = "SELECT viewCounter FROM tblposts WHERE id = '$postid'";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $visits = $row["viewCounter"];
        $sql = "UPDATE tblposts SET viewCounter = $visits+1 WHERE id ='$postid'";
        $con->query($sql);
    }
} else {
    echo "no results";
}



?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Portal de Noticias | Pagina Inicial</title>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <!--link href="css/stilosearch.css" rel="stylesheet"-->
</head>

<body>

    <!-- Navigation -->
    <?php include('includes/header.php'); ?>

    <!-- Page Content -->
    <div class="container" style="padding-top: 10%;">



        <div class="row" style="margin-top: 4%">

            <!-- Blog Entries Column -->
            <div class="col-md-8">

                <!-- Blog Post -->
                <?php
                $pid = intval($_GET['nid']);
                $currenturl = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];;
                $query = mysqli_query($con, "select tblposts.PostTitle as posttitle,tblposts.PostImage,tblcategory.CategoryName as category,tblcategory.id as cid,tblsubcategory.Subcategory as subcategory,tblposts.PostDetails as postdetails,tblposts.PostingDate as postingdate,tblposts.PostUrl as url,tblposts.postedBy,tblposts.lastUpdatedBy,tblposts.UpdationDate from tblposts left join tblcategory on tblcategory.id=tblposts.CategoryId left join  tblsubcategory on  tblsubcategory.SubCategoryId=tblposts.SubCategoryId where tblposts.id='$pid'");
                while ($row = mysqli_fetch_array($query)) {
                ?>

                <div class="card mb-4">

                    <div class="card-body">
                        <h2 class="card-title"><?php echo htmlentities($row['posttitle']); ?></h2>
                        <!--category-->
                        <a class="badge bg-secondary text-decoration-none link-light"
                            href="category.php?catid=<?php echo htmlentities($row['cid']) ?>"
                            style="color:#fff"><?php echo htmlentities($row['category']); ?></a>
                        <!--Subcategory--->
                        <a class="badge bg-secondary text-decoration-none link-light"
                            style="color:#fff"><?php echo htmlentities($row['subcategory']); ?></a>


                        <p>

                            <b>Postado por </b> <?php echo htmlentities($row['postedBy']); ?> on
                            </b><?php echo htmlentities($row['postingdate']); ?> |
                            <?php if ($row['lastUpdatedBy'] != '') : ?>
                            <b>Ultima Atualização </b> <?php echo htmlentities($row['lastUpdatedBy']); ?> on
                            </b><?php echo htmlentities($row['UpdationDate']); ?>
                        </p>
                        <?php endif; ?>
                        <p><strong>Partilhar: </strong> <a
                                href="http://https://www.facebook.com/IPPPde/share.php?u=<?php echo $currenturl; ?>"
                                target="_blank">Facebook</a> |
                            <a href="https://twitter.com/share?url=<?php echo $currenturl; ?>"
                                target="_blank">Twitter</a> |
                            <a href="https://web.whatsapp.com/send?text=<?php echo $currenturl; ?>"
                                target="_blank">Whatsapp</a> |
                            <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo $currenturl; ?>"
                                target="_blank">Linkedin</a> <b>Visto por :</b> <?php print $visits; ?>
                        </p>
                        <hr />

                        <img class="img-fluid rounded"
                            src="admin/postimages/<?php echo htmlentities($row['PostImage']); ?>"
                            alt="<?php echo htmlentities($row['posttitle']); ?>">

                        <p class="card-text"><?php
                                                $pt = $row['postdetails'];
                                                echo (substr($pt, 0)); ?></p>

                    </div>
                    <div class="card-footer text-muted">


                    </div>
                </div>
                <?php } ?>






            </div>

            <!-- Sidebar Widgets Column -->
            <?php include('includes/sidebar.php'); ?>
        </div>
        <!-- /.row -->
        <!---Comment Section --->

      <div class="row" style="margin-top: -8%">
    <div class="col-md-8">
        <div class="card my-4">
            <h5 class="card-header">Deixe um comentário:</h5>
            <div class="card-body">

                <!-- Mensagens de sucesso ou erro -->
                <?php if(!empty($msg)){ ?>
    <div class="alert alert-success" role="alert">
        <?php echo htmlentities($msg ?? ''); ?>
    </div>
<?php } else if(!empty($error)){ ?>
    <div class="alert alert-danger" role="alert">
        <?php echo htmlentities($error ?? ''); ?>
    </div>
<?php } ?>


                <form name="Comment" method="post">
                   <input type="hidden" name="csrftoken"
                    value="<?php echo htmlentities($_SESSION['token'] ?? ''); ?>">


                    <div class="form-group">
                        <label>Nome Completo:</label><br>
                        <input type="text" name="name" class="form-control" placeholder="Digite o seu nome completo" required>
                    </div>
                    <br>

                    <div class="form-group">
                        <label>Email:</label><br>
                        <input type="email" name="email" class="form-control" placeholder="Digite o seu email válido" required>
                    </div>
                    <br>

                    <div class="form-group">
                        <label>Comentário:</label><br>
                        <textarea class="form-control" name="comment" rows="3" placeholder="Escreva o seu comentário" required></textarea>
                    </div>
                    <br>

                    <button type="submit" class="btn btn-primary" name="submit">Enviar</button>
                </form>
            </div>
        </div>
    </div>
</div>


                <!---Depois de comentar aqui onde sera exibida --->

                <?php
                $sts = 1;
                $query = mysqli_query($con, "select name,comment,postingDate from  tblcomments where postId='$pid' and status='$sts'");
                while ($row = mysqli_fetch_array($query)) {
                ?>
                <div class="media mb-4">
                    <img class="d-flex mr-3 rounded-circle" src="images/usericon.png" alt="">
                    <div class="media-body">
                        <h5 class="mt-0"><?php echo htmlentities($row['name']); ?> <br />
                            <span style="font-size:11px;"><b>at</b>
                                <?php echo htmlentities($row['postingDate']); ?></span>
                        </h5>

                        <?php echo htmlentities($row['comment']); ?>
                    </div>
                </div>
                <?php } ?>

            </div>
        </div>
    </div>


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