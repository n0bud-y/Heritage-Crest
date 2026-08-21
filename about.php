<?php
$pageTitle = 'About Heritage Crest Publishing | Professional Book & Ebook Publishing';
$pageDescription = 'Get to know Heritage Crest Publishing, a professional publishing company specializing in ebook publishing, ghostwriting, editing, book design, and marketing for authors worldwide.'    ;
include 'includes/header.php';
include 'includes/inner-banner.php';
?>

<section class="about-sec spacing">
    <div class="container">
        <div class="row">
            <div class="col-6">
                <div class="about-image-main">
                    <img src="assets/images/about-shape-1.png" class="about-shape-1" alt="">
                    <img src="assets/images/about-shape-2.png" class="about-shape-2" alt="">
                    <img src="assets/images/about-shape-3.png" class="about-shape-3" alt="">
                    <img src="assets/images/about-shape-4.png" class="about-shape-4" alt="">
                    <img src="assets/images/about-main-images.png" class="main-image" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <h3 class="main-sub-title">
                        About Brand
                    </h3>
                    <h2 class="main-title gsap-split-words">
                        WHERE STORIES ARE CRAFTED, REFINED, AND SHARED WITH THE WORLD.
                    </h2>
                    <p>Every book starts with an idea worth keeping. It may be a memoir, business advice, novel, or long-held dream coming into fruition; no matter the case, Heritage Crest Publishing believes that every book deserves the right attention.</p>
                    <p>At Heritage Crest Publishing, we bring together editorial expertise, creative craftsmanship consisting of dreamers, and publishing knowledge of bestselling specialists to help authors confidently bring their work to readers. Our goal isn't simply to publish books, it's to help every author share their story in its strongest, most authentic form.</p>
                    <div class="about-acccodians">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item" data-aos="fade-left">
                                <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                 OUR ViSSION
                                </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                   <p>To create a publishing experience catered to individual goals where every author feels heard, supported, and empowered to share stories that inform, inspire, and leave a lasting impact.</p>
                                </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-aos="fade-left">
                                <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                   OUR MISSION
                                </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                   <p>To empower authors to share their stories in the most authentic and impactful way possible, fostering a collaborative relationship that values creativity, quality, and individuality.</p>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main-btns">
                        <a href="javascript:void(0);" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#quoteModal">Request a Quote <i class="fas fa-chevron-right"></i></a>
                        <a href="about.php" class="btn-primary">Talk to a Publishing Expert <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="sponsors">
    <div class="sponsor-slider">
        <div class="brand-logo"><img src="assets/images/Group 1707487937_compressed.webp" alt="Brand Logo 1"></div> 
        <div class="brand-logo"><img src="assets/images/Group 1707487940_compressed.webp" alt="Brand Logo 2"></div> 
        <div class="brand-logo"><img src="assets/images/Group 1707487941_compressed.webp" alt="Brand Logo 3"></div> 
        <div class="brand-logo"><img src="assets/images/Group 1707487942_compressed.webp" alt="Brand Logo 4"></div> 
        <div class="brand-logo"><img src="assets/images/Group 1707487943_compressed.webp" alt="Brand Logo 5"></div> 
        <div class="brand-logo"><img src="assets/images/Group 1707487944_compressed.webp" alt="Brand Logo 6"></div> 
        <div class="brand-logo"><img src="assets/images/Mask group (1)_compressed.webp" alt="Brand Logo 7"></div> 
        <div class="brand-logo"><img src="assets/images/Mask group_compressed.webp" alt="Brand Logo 8"></div> 
        <!-- Added 9th item so infinite scroll works smoothly with slidesToShow: 7 -->
        <div class="brand-logo"><img src="assets/images/Group 1707487937_compressed.webp" alt="Brand Logo 9"></div> 
    </div>
</div>


<?php include 'includes/contact.php'; ?>
<?php include 'includes/footer.php'; ?>
