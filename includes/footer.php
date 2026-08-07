<!-- ===== Footer ===== -->
<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <a class="footer-brand" href="index.php">Heritage <span class="brand-accent">Crest</span></a>
                <p class="footer-text">Crafting timeless stories, one page at a time. We help authors bring their manuscripts to life through expert editing, design, and publishing.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Explore</h5>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="books.php">Books</a></li>
                    <li><a href="authors.php">Authors</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Services</h5>
                <ul class="footer-links">
                    <li><a href="services.php">Editing</a></li>
                    <li><a href="services.php">Cover Design</a></li>
                    <li><a href="services.php">Publishing</a></li>
                    <li><a href="services.php">Marketing</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-heading">Newsletter</h5>
                <p class="footer-text">Subscribe for new releases and publishing tips.</p>
                <form class="newsletter-form" action="#" method="post">
                    <input type="email" name="newsletter_email" class="form-control" placeholder="Your email address" required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Heritage Crest Publishing. All rights reserved.</p>
            <ul class="footer-legal">
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>
    </div>
</footer>
<!-- ===== /Footer ===== -->

<!-- 1. jQuery (REQUIRED FIRST FOR SLICK) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- 2. Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- 3. Slick Carousel JS (Loaded AFTER jQuery) -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

<!-- 4. GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<!-- 5. Main JS (Loaded LAST) -->
<script src="js/main.js"></script>

</body>
</html>
