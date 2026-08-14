<?php
/**
 * Site Header
 * Heritage Crest Publishing
 */
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Heritage Crest Publishing');
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Heritage Crest Publishing - crafting timeless stories, one page at a time.'; ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Font Awesome 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Slick Carousel CSS (Core + Theme) -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

    <!-- Theme CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="pagePreloader" class="page-preloader" aria-hidden="true">
        <div class="preloader-ring">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="preloader-text">
            <span>Heritage</span>
            <span>Crest</span>
        </div>
    </div>
    <div class="wrapper">

   
    <div class="cursor1"></div>
    <div class="cursor2"></div>

<!-- ===== Header ===== -->
<header class="site-header" id="siteHeader">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-lg-6">
                    <p class="top-bar-text">Bringing Stories to Life with Professional Publishing Excellence.</p>
                </div>
                <div class="col-lg-6">
                    <div class="row align-items-center justify-content-lg-end gy-2">
                        <div class="col-auto">
                            <a href="tel:+12345678901" class="top-bar-phone">
                                <span class="top-bar-phone-icon"><i class="fas fa-phone-alt"></i></span>
                                +1 (234) 567 8901
                            </a>
                        </div>
                        <div class="col-auto">
                            <a href="contact.php" class="btn-chat">
                                Chat Now
                                <span class="btn-chat-arrow"><i class="fas fa-arrow-right"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Nav -->
    <nav class="navbar navbar-expand-lg navbar-dark main-nav">
        <div class="container">
            <a class="navbar-brand d-lg-none" href="index.php">
                <img src="assets/images/logo.png" alt="Heritage Crest Publishing">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <div class="row align-items-center w-100 gy-3">
                    <div class="col-lg-4">
                        <ul class="navbar-nav main-nav-left">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'about.php' ? 'active' : ''; ?>" href="about.php">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'services.php' ? 'active' : ''; ?>" href="services.php">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'books.php' ? 'active' : ''; ?>" href="javascript:;">Portfolio</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <div class="logo-wrapper">
                            <a class="navbar-brand-logo" href="index.php">
                                <img src="assets/images/logo.png" alt="Heritage Crest Publishing">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <ul class="navbar-nav main-nav-right justify-content-lg-end">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'testimonials.php' ? 'active' : ''; ?>" href="testimonials.php">Testimonials</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo ($currentPage === 'blogs.php' || $currentPage === 'blog-single.php' || $currentPage === 'blog-single-2.php' || $currentPage === 'blog-single-3.php') ? 'active' : ''; ?>" href="blogs.php">Our Blogs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
<!-- ===== /Header ===== -->
