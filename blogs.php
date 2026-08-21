<?php
$pageTitle = 'Blogs & Publishing Insights | Heritage Crest Publishing';
$pageDescription = 'Explore the latest publishing tips, author guides, book marketing strategies, and industry insights from Heritage Crest Publishing experts.';
include 'includes/header.php';
include 'includes/inner-banner.php';
?>

<section class="blog-sec spacing-top">
    <div class="container">
         <div class="row">
            <div class="col-lg-11 mx-auto text-center">
                <div class="blog-sec-title">
                <h3 class="main-sub-title gsap-split-words">OUR BLOG</h3>
                <h2 class="main-title gsap-split-words">Insights, Tips & Resources for Every Author</h2>
                <p>Stay up-to-date on the latest news, tips, and resources from the world of publishing. Whether you are at the beginning of your writing career or ready for your next release, we have got you covered!</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/80222.jpg';
                $blogCategory = 'Author Mindset';
                $blogDate = 'Jan 5, 2026';
                $blogAuthor = 'Heritage Crest Editorial';
                $blogTitle = 'How Successful Authors Think Differently About Publishing';
                $blogExcerpt = 'Finishing a manuscript is a remarkable achievement. It takes months and even years of commitment, imagination, and rewrites. For many authors, it is the culmination of all their efforts. The truth is that this is just the starting point. One of the main things that set an amateur writer apart from a bestselling author is not their talent, skills or style of writing. It is the perception of what publishing means.';
                $blogLink = 'blog-single.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/63192.jpg';
                $blogCategory = 'Publishing Tips';
                $blogDate = 'Jan 12, 2026';
                $blogAuthor = 'Heritage Crest Editorial';
                $blogTitle = 'Ebook vs Paperback: Which Should You Publish First?';
                $blogExcerpt = 'One of the first decisions authors face after completing a manuscript is choosing the right publishing format. Would you choose to publish your book in ebook format, print your book into paperback or do both at once? Selecting the more commonly used option is definitely not the best way to proceed. You have to think about your goals, your target audience, budget and the experience that you want your reader to have.';
                $blogLink = 'blog-single-2.php';
                include 'includes/blog-card.php';
                ?>
            </div>
            <div class="col-lg-4 col-md-6">
                <?php
                $blogImage = 'assets/images/21321.jpg';
                $blogCategory = 'Book Design';
                $blogDate = 'Jan 20, 2026';
                $blogAuthor = 'Heritage Crest Editorial';
                $blogTitle = 'The Hidden Psychology Behind Great Book Covers';
                $blogExcerpt = 'Most readers would like to believe they never judge a book by its cover. Yet the reality is quite different. Before a reader scans the title, reads the synopsis, or downloads a sample chapter, they notice the cover. They will be forming their first opinion about the book, its genre, quality and overall worthiness within just a few seconds of looking at it.';
                $blogLink = 'blog-single-3.php';
                include 'includes/blog-card.php';
                ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/contact.php'; ?>

<?php include 'includes/footer.php'; ?>
