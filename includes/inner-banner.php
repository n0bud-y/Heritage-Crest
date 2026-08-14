<section class="inner-banner">
    <div class="inner-banner-bg">
        <img src="assets/images/Rectangle 40190 (1)_compressed.webp" alt="Inner Banner Background">
    </div>
    <div class="inner-banner-overlay"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="inner-banner-sub-title gsap-split-words">Heritage Crest Publishing</h3>
                <h1 class="inner-banner-title gsap-split-words"><?php echo isset($pageTitle) ? $pageTitle : SITE_NAME; ?></h1>
                <?php if (isset($pageDescription) && !empty($pageDescription)): ?>
                <p class="inner-banner-description"><?php echo $pageDescription; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
