    <div class="blog-card" data-aos="fade-up">
        <div class="blog-card-image">
            <img src="<?php echo isset($blogImage) ? $blogImage : 'assets/images/Rectangle 40193_compressed.webp'; ?>" alt="<?php echo isset($blogTitle) ? $blogTitle : 'Blog Post'; ?>">
            <span class="blog-category"><?php echo isset($blogCategory) ? $blogCategory : 'Publishing Tips'; ?></span>
        </div>
        <div class="blog-card-content">
            <div class="blog-meta">
                <span class="blog-date"><i class="far fa-calendar-alt"></i> <?php echo isset($blogDate) ? $blogDate : 'Jan 1, 2026'; ?></span>
                <span class="blog-author"><i class="far fa-user"></i> <?php echo isset($blogAuthor) ? $blogAuthor : 'Heritage Crest'; ?></span>
            </div>
            <h3 class="blog-title"><?php echo isset($blogTitle) ? $blogTitle : 'Blog Post Title Here'; ?></h3>
            <p class="blog-excerpt"><?php echo isset($blogExcerpt) ? $blogExcerpt : 'Discover insights, tips, and resources to help you navigate your publishing journey with confidence.'; ?></p>
            <a href="<?php echo isset($blogLink) ? $blogLink : 'blog-single.php'; ?>" class="blog-read-more">Read More <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
