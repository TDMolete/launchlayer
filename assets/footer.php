<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <h3><?= SITE_NAME ?></h3>
                <p>Empowering South African businesses with modern websites and digital tools.</p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <a href="<?= url('pages/about.php') ?>">About</a>
                <a href="<?= url('pages/cookie.php') ?>">Cookie Policy</a>
                <a href="<?= url('pages/faq.php') ?>">FAQs</a>
                <a href="<?= url('pages/disclaimer.php') ?>">Disclaimer</a>
                <a href="<?= url('pages/privacy.php') ?>">Privacy Policy</a>
                <a href="<?= url('pages/terms.php') ?>">Terms of Service</a>
            </div>
            <div>
                <h3>Industries</h3>
                <a href="<?= url('pages/contact.php') ?>">Contact</a>
                <a href="<?= url('billing/plans.php?industry=1') ?>">Retail</a>
                <a href="<?= url('billing/plans.php?industry=2') ?>">Hospitality</a>
                <a href="<?= url('billing/plans.php?industry=3') ?>">Real Estate</a>
                <a href="<?= url('billing/plans.php?industry=4') ?>">Professional Services</a>
            </div>
            <div>
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://instagram.com/launchlayer" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://facebook.com/launchlayer" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com/launchlayer" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://tiktok.com/@launchlayer" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="https://youtube.com/@launchlayer" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
                <div class="newsletter">
                    <input type="email" placeholder="Your email for updates">
                    <button>Subscribe</button>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
        </div>
    </div>
</footer>

<?= js('main.js') ?>
<?= js('billing.js') ?>
</body>
</html>