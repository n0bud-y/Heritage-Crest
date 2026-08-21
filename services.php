<?php
$pageTitle = 'Services';
$pageDescription = 'Explore Heritage Crest Publishing services including editing, ghostwriting, publishing, and marketing.';
include 'includes/header.php';
include 'includes/inner-banner.php';
?>

<section class="services-sec blue-sec spacing">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="services-title text-center">
                <h3 class="main-sub-title">
                    what we offer
                </h3>
                <h2 class="main-title gsap-split-words">
                    Professional Book Writing and Publishing Services You Can Trust
                </h2>
                </div>
            </div>
            <div class="col-12" data-aos="fade-up">
                <div class="services-slider">
                    <?php include 'includes/services-slider.php'; ?>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="main-btns">
                    <a href="javascript:void(0);" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#quoteModal">Request a Quote <i class="fas fa-chevron-right"></i></a>
                    <a href="about.php" class="btn-primary">Talk to a Publishing Expert <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

  <?php include 'includes/contact.php'; ?>

<?php include 'includes/footer.php'; ?>
