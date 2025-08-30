<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Edukate - Online Education Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
    body {  font-family: 'Open Sans', sans-serif; }

    /* Livre principal */
    .book-card {
        max-width: 700px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        overflow: hidden;
        margin: 40px auto;
        text-align: center;
        padding: 25px;
        animation: fadeIn 0.6s ease;
        position: relative;
    }
    .book-card img {
        width: 100%;
        max-height: 350px;
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    .book-card img:hover {
        transform: scale(1.05);
    }
    .book-title {
        font-size: 2rem;
        font-weight: 700;
        margin: 15px 0;
        color: #007bff;
    }
    .book-meta {
        font-size: 1rem;
        color: #6c757d;
        margin-bottom: 15px;
    }
    .book-description {
        margin-top: 10px;
        font-size: 1rem;
        line-height: 1.6;
        color: #495057;
        margin-bottom: 20px;
    }
    .book-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 15px;
    }
    .export-btn {
        background: linear-gradient(90deg, #007bff, #00bfff);
        color: #fff;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 8px;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        margin-bottom: 10px;
    }
    .export-btn:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,123,255,0.3); }

    /* Related Books */
    .related-books { margin-top: 60px; }
    .related-books h3 { margin-bottom: 30px; font-weight: 700; font-size: 2rem; text-align: center; }
    .related-books .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
    }
    .related-books .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }
    .related-books .card img {
        height: 200px;
        object-fit: cover;
    }
    .related-books .card-body { padding: 15px; }
    .related-books .card-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 5px; }
    .related-books .card-price { font-weight: 700; color: #007bff; margin-bottom: 10px; }
    .related-books .btn { font-size: 0.85rem; }

    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }

</style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-dark">
        <div class="row py-2 px-lg-5">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white px-2" href="">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a class="text-white pl-2" href="">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
            <a href="index.html" class="navbar-brand ml-lg-3">
                <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-book-reader mr-3"></i>Edukate</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="index.html" class="nav-item nav-link">Accueil</a>
                    <a href="books.php" class="nav-item nav-link">Livres</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu m-0">
                            <a href="detail.html" class="dropdown-item active">Course Detail</a>
                            <a href="feature.html" class="dropdown-item">Our Features</a>
                            <a href="team.html" class="dropdown-item">Instructors</a>
                            <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        </div>
                    </div>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                </div>
                <a href="" class="btn btn-primary py-2 px-4 d-none d-lg-block">Join Us</a>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Header Start -->
    <div class="jumbotron jumbotron-fluid page-header position-relative overlay-bottom" style="margin-bottom: "0px;">
        <div class="container text-center py-5">
            <h1 class="text-white display-1">Détails du livre</h1>
            <div class="d-inline-flex text-white mb-5">
                <p class="m-0 text-uppercase"><a class="text-white" href="">Accueil</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Détails du livre</p>
            </div>
            
        </div>
    </div>
    <!-- Header End -->


    <?php
include __DIR__ . '/../db.php';

$pdo = config::getConnexion();

// Récupérer l'id du livre
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM sarraed WHERE id = :id");
$stmt->execute([':id' => $bookId]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    echo "<h2 class='text-center mt-5'>Livre introuvable</h2>";
    exit;
}

// PDF associé (on suppose un dossier /pdf_books avec nom = id.pdf)
$pdfPath = "../books/{$book['id']}.pdf";
?>

<body>

<div class="container">

    <!-- Livre principal -->
    <div class="book-card">
        <h1 class="book-title"><?= htmlspecialchars($book['title']) ?></h1>
        <div class="book-meta">
            Date de sortie: <?= htmlspecialchars(date("d/m/Y", strtotime($book['date']))) ?> | Prix: <span class="book-price"><?= number_format($book['price'],0) ?> DT</span>
        </div>
        <img src="../assets/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
        <p class="book-description"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
        <?php if(file_exists($pdfPath)): ?>
            <a href="<?= $pdfPath ?>" target="_blank" class="export-btn"><i class="fa fa-file-pdf"></i> Exporter PDF</a>
        <?php else: ?>
            <p class="text-danger">PDF non disponible</p>
        <?php endif; ?>
    </div>

    <!-- Livres Similaires -->
<div class="related-books">
    <h3>Livres Similaires</h3>
    <div class="row justify-content-center">
        <?php
        $relatedStmt = $pdo->prepare("SELECT * FROM sarraed WHERE id != :id ORDER BY RAND() LIMIT 4");
        $relatedStmt->execute([':id' => $bookId]);
        $relatedBooks = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($relatedBooks as $rbook):
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
            <div class="card" style="width: 100%; max-width: 250px;">
                <img src="../assets/<?= htmlspecialchars($rbook['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($rbook['title']) ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= htmlspecialchars($rbook['title']) ?></h5>
                    <p class="card-price"><?= number_format($rbook['price'],0) ?> DT</p>
                    <a href="view_book.php?id=<?= $rbook['id'] ?>" class="btn btn-outline-primary btn-sm">Voir Détails</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>


</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>



    <!-- Footer Start -->
    <div class="container-fluid position-relative overlay-top bg-dark text-white-50 py-5" style="margin-top: 90px;">
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-6 mb-5">
                    <a href="index.html" class="navbar-brand">
                        <h1 class="mt-n2 text-uppercase text-white"><i class="fa fa-book-reader mr-3"></i>Easy Edition</h1>
                    </a>
                    <p class="m-0">Accusam nonumy clita sed rebum kasd eirmod elitr. Ipsum ea lorem at et diam est, tempor rebum ipsum sit ea tempor stet et consetetur dolores. Justo stet diam ipsum lorem vero clita diam</p>
                </div>
                <div class="col-md-6 mb-5">
                    <h3 class="text-white mb-4">Newsletter</h3>
                    <div class="w-100">
                        <div class="input-group">
                            <input type="text" class="form-control border-light" style="padding: 30px;" placeholder="Your Email Address">
                            <div class="input-group-append">
                                <button class="btn btn-primary px-4">Sign Up</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Contact</h3>
                    <p><i class="fa fa-map-marker-alt mr-2"></i>123 Street, New York, USA</p>
                    <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
                    <p><i class="fa fa-envelope mr-2"></i>info@example.com</p>
                    <div class="d-flex justify-content-start mt-4">
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-twitter"></i></a>
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-facebook-f"></i></a>
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-linkedin-in"></i></a>
                        <a class="text-white" href="#"><i class="fab fa-2x fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Quick Links</h3>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Privacy Policy</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Terms & Condition</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Regular FAQs</a>
                        <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Help & Support</a>
                        <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white-50 border-top py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                    <p class="m-0">Copyright &copy; <a class="text-white" href="#">Easy communication & edition</a>. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <p class="m-0">Designed by <a class="text-white" href="https://htmlcodex.com">islem darghouth</a> Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>