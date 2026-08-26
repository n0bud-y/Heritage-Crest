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
    <link rel="stylesheet" href="css/responsive.css">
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
          
         
            <div class=" navbar-collapse" id="mainNav">
                <div class="row align-items-center w-100 gy-3">
                    <div class="col-xxl-4 col-xl-5 col-lg-5 d-none d-xl-block">
                        <ul class="navbar-nav main-nav-left">
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'about.php' ? 'active' : ''; ?>" href="about.php">About Us</a>
                            </li>
                            <li class="nav-item dropdown-has-menu">
                                <a class="nav-link dropdown-toggle-link <?php echo (in_array($currentPage, ['services.php', 'professional-ebook-publishing.php', 'book-ghostwriting.php', 'manuscript-editing.php', 'book-cover-design.php', 'ebook-formatting.php', 'book-marketing.php', 'amazon-kdp-publishing.php', 'audiobook-production.php', 'author-website.php'])) ? 'active' : ''; ?>" href="services.php">
                                    Services <i class="fas fa-chevron-down nav-chevron ms-1"></i>
                                </a>
                                <div class="services-dropdown-menu">
                                    <ul class="services-dropdown-list">
                                        <li>
                                            <a href="book-ghostwriting.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-user-edit"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Book Ghostwriting</span>
                                                    <span class="service-desc">Turn your ideas into a professionally written manuscript</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="manuscript-editing.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-file-signature"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Manuscript Editing</span>
                                                    <span class="service-desc">Refine clarity, structure, and preserve author voice</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="book-cover-design.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-palette"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Cover Design</span>
                                                    <span class="service-desc">Custom artwork designed to hook readers</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="ebook-formatting.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-align-left"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Ebook Formatting</span>
                                                    <span class="service-desc">Optimized for Kindle, EPUB & all platforms</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="professional-ebook-publishing.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-book-open"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Ebook Publishing</span>
                                                    <span class="service-desc">End-to-end publishing & global distribution</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="amazon-kdp-publishing.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fab fa-amazon"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Amazon KDP</span>
                                                    <span class="service-desc">Expert KDP setup, metadata & launch strategy</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="audiobook-production.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-headphones"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Audiobook Production</span>
                                                    <span class="service-desc">Professional narration & audio mastering</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="book-marketing.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-bullhorn"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Book Marketing</span>
                                                    <span class="service-desc">Strategic promotion & author brand visibility</span>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="author-website.php" class="services-dropdown-item">
                                                <div class="service-icon-box">
                                                    <i class="fas fa-globe"></i>
                                                </div>
                                                <div class="service-content">
                                                    <span class="service-title">Author Website</span>
                                                    <span class="service-desc">Custom website to showcase your books & brand</span>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $currentPage === 'books.php' ? 'active' : ''; ?>" href="javascript:;">Portfolio</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-xxl-4 col-xl-2 col-lg-4">
                        <div class="logo-wrapper">
                            <a class="navbar-brand-logo" href="index.php">
                                <img src="assets/images/logo.png" alt="Heritage Crest Publishing">
                            </a>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-5 col-lg-5 d-none d-xl-block">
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

                            <!-- Responsive Menu Button  -->
                      <div class=" col-md-12 d-xl-none col-sm-12 col-1x2">
                            <div class="responsive-btn ">
                                <a href="javascript:;" class="open-menu" id="mobileMenuToggle" aria-expanded="false" aria-controls="mobileMenu" aria-label="Open menu">
                                    <i class="fas fa-bars"></i>
                                </a>
                            </div>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    <!-- ===== Mobile Menu ===== -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <a class="mobile-menu-logo" href="index.php">
                <img src="assets/images/logo.png" alt="Heritage Crest Publishing">
            </a>
            <button type="button" class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <ul class="mobile-nav-list">
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'about.php' ? 'active' : ''; ?>" href="about.php">About Us</a>
            </li>
            <li class="nav-item mobile-dropdown-has-menu">
                <div class="mobile-dropdown-toggle-row">
                    <a class="nav-link <?php echo (in_array($currentPage, ['services.php', 'professional-ebook-publishing.php', 'book-ghostwriting.php', 'manuscript-editing.php', 'book-cover-design.php', 'ebook-formatting.php', 'book-marketing.php', 'amazon-kdp-publishing.php', 'audiobook-production.php', 'author-website.php'])) ? 'active' : ''; ?>" href="services.php">Services</a>
                    <button type="button" class="mobile-dropdown-toggle" aria-expanded="false" aria-label="Toggle services submenu">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <ul class="mobile-dropdown-menu">
                    <li><a href="book-ghostwriting.php"><i class="fas fa-user-edit"></i> Book Ghostwriting</a></li>
                    <li><a href="manuscript-editing.php"><i class="fas fa-file-signature"></i> Manuscript Editing</a></li>
                    <li><a href="book-cover-design.php"><i class="fas fa-palette"></i> Cover Design</a></li>
                    <li><a href="ebook-formatting.php"><i class="fas fa-align-left"></i> Ebook Formatting</a></li>
                    <li><a href="professional-ebook-publishing.php"><i class="fas fa-book-open"></i> Ebook Publishing</a></li>
                    <li><a href="amazon-kdp-publishing.php"><i class="fab fa-amazon"></i> Amazon KDP</a></li>
                    <li><a href="audiobook-production.php"><i class="fas fa-headphones"></i> Audiobook Production</a></li>
                    <li><a href="book-marketing.php"><i class="fas fa-bullhorn"></i> Book Marketing</a></li>
                    <li><a href="author-website.php"><i class="fas fa-globe"></i> Author Website</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $currentPage === 'books.php' ? 'active' : ''; ?>" href="javascript:;">Portfolio</a>
            </li>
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
        <div class="mobile-menu-footer">
            <a href="tel:+12345678901" class="top-bar-phone">
                <span class="top-bar-phone-icon"><i class="fas fa-phone-alt"></i></span>
                +1 (234) 567 8901
            </a>
            <a href="contact.php" class="btn-chat">
                Chat Now
                <span class="btn-chat-arrow"><i class="fas fa-arrow-right"></i></span>
            </a>
        </div>
    </div>
    <!-- ===== /Mobile Menu ===== -->
</header>
<!-- ===== /Header ===== -->
