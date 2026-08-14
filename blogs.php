<?php
$pageTitle = 'Blogs & Publishing Insights | Heritage Crest Publishing';
$pageDescription = 'Explore the latest publishing tips, author guides, book marketing strategies, and industry insights from Heritage Crest Publishing experts.';
include 'includes/header.php';
?>

<section class="blog-page-header spacing">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h3 class="main-sub-title gsap-split-words">OUR BLOG</h3>
                <h1 class="main-title gsap-split-words">Insights, Tips & Resources for Every Author</h1>
                <p>Stay up-to-date on the latest news, tips, and resources from the world of publishing. Whether you are at the beginning of your writing career or ready for your next release, we have got you covered!</p>
            </div>
        </div>
    </div>
</section>

<section class="blog-sec spacing-top">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/Rectangle 40193_compressed.webp';
                $blogCategory = 'Ghostwriting';
                $blogDate = 'Dec 28, 2025';
                $blogAuthor = 'Sarah Mitchell';
                $blogTitle = 'How to Choose the Right Ghostwriter for Your Book';
                $blogExcerpt = 'Finding the perfect ghostwriter is one of the most important decisions you will make on your publishing journey. Learn what to look for and how to ensure your voice shines through.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/image 1597_compressed.webp';
                $blogCategory = 'Book Marketing';
                $blogDate = 'Dec 20, 2025';
                $blogAuthor = 'Daniel Brooks';
                $blogTitle = '5 Book Marketing Strategies That Actually Work in 2026';
                $blogExcerpt = 'The publishing landscape is evolving. Discover the most effective marketing strategies to get your book in front of the right readers and build your author brand.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/Group 2085664483.png';
                $blogCategory = 'Publishing Tips';
                $blogDate = 'Dec 15, 2025';
                $blogAuthor = 'Olivia Carter';
                $blogTitle = 'Ebook vs Paperback: Which Format Is Right for You?';
                $blogExcerpt = 'Not sure whether to publish your book as an ebook, paperback, or both? We break down the pros and cons of each format to help you make the best choice.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/Rectangle 40191_compressed.webp';
                $blogCategory = 'Author Guidance';
                $blogDate = 'Dec 10, 2025';
                $blogAuthor = 'Edward William';
                $blogTitle = 'A First-Time Author\'s Guide to the Publishing Process';
                $blogExcerpt = 'Publishing your first book can feel overwhelming. Our step-by-step guide walks you through everything from manuscript to published book.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/Group 1707491258_compressed.webp';
                $blogCategory = 'Editing';
                $blogDate = 'Dec 5, 2025';
                $blogAuthor = 'Heritage Crest';
                $blogTitle = 'The Importance of Professional Editing for Self-Published Authors';
                $blogExcerpt = 'Professional editing can make the difference between a good book and a great one. Find out why skipping this step could cost you readers and credibility.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/Rectangle 40190 (1)_compressed.webp';
                $blogCategory = 'Book Marketing';
                $blogDate = 'Nov 28, 2025';
                $blogAuthor = 'Sarah Mitchell';
                $blogTitle = 'Building Your Author Brand Before Your Book Launches';
                $blogExcerpt = 'Your author brand is just as important as your book. Learn how to build an audience and create buzz before your launch date arrives.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <nav aria-label="Blog pagination">
                    <ul class="pagination blog-pagination justify-content-center">
                        <li class="page-item disabled"><a class="page-link" href="#" aria-label="Previous"><i class="fas fa-chevron-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#" aria-label="Next"><i class="fas fa-chevron-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/contact.php'; ?>

<?php include 'includes/footer.php'; ?>
