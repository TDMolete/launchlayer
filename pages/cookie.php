<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cookie Policy – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .cookie-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        .cookie-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
        }
        .cookie-card h1, .cookie-card h2 {
            color: var(--white);
        }
        .cookie-card h2 {
            margin-top: var(--space-lg);
            margin-bottom: var(--space-sm);
            font-size: 1.5rem;
        }
        .cookie-card p, .cookie-card li {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }
        .cookie-card ul {
            margin-left: var(--space-lg);
            margin-bottom: var(--space-md);
        }
        .cookie-card .last-updated {
            font-style: italic;
            margin-top: var(--space-xl);
            padding-top: var(--space-md);
            border-top: 1px solid var(--glass-border);
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }
        @media (max-width: 768px) {
            .cookie-card {
                padding: var(--space-lg);
            }
            .cookie-card h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="cookie-container">
                <div class="cookie-card">
                    <h1>Cookie Policy</h1>
                    <p>This Cookie Policy explains how <?= SITE_NAME ?> ("we", "us", "our") uses cookies and similar tracking technologies on our website. It is intended to comply with the South African Protection of Personal Information Act (POPIA) and the Electronic Communications and Transactions Act (ECT Act), as well as to respect your privacy choices.</p>

                    <h2>1. What Are Cookies?</h2>
                    <p>Cookies are small text files that are placed on your device (computer, smartphone, tablet) when you visit a website. They are widely used to make websites work more efficiently, enhance user experience, and provide information to the website owners. Cookies may be "persistent" (remain on your device until deleted) or "session" (deleted when you close your browser).</p>

                    <h2>2. How We Use Cookies</h2>
                    <p>We use cookies for the following purposes:</p>
                    <ul>
                        <li><strong>Essential / Strictly Necessary:</strong> These cookies are required for the operation of our website. They enable you to navigate the site, log in, and use core features (e.g., adding items to the cart). Without them, our services cannot be provided.</li>
                        <li><strong>Functional:</strong> These cookies remember your preferences (e.g., language, region) to provide a more personalised experience.</li>
                        <li><strong>Analytical / Performance:</strong> We use tools like Google Analytics to collect information about how visitors use our site (e.g., pages visited, time on site). This helps us improve performance and content. These cookies do not identify you personally; they collect aggregated data.</li>
                        <li><strong>Marketing / Advertising:</strong> We may use cookies to deliver relevant advertisements (e.g., through Google Ads) and to measure the effectiveness of our marketing campaigns. These cookies may track your browsing habits across sites.</li>
                    </ul>

                    <h2>3. Cookies We Use</h2>
                    <p>The table below lists the main cookies used on our website:</p>
                    <ul>
                        <li><strong>session_id</strong> – Essential (session) – Stores your session ID for login and cart functionality.</li>
                        <li><strong>csrf_token</strong> – Essential – Helps prevent cross‑site request forgery attacks.</li>
                        <li><strong>remember_token</strong> – Functional – Allows "Remember Me" functionality for login.</li>
                        <li><strong>_ga, _gid</strong> – Analytical (Google Analytics) – Used to distinguish users and track site usage.</li>
                        <li><strong>_fbp, _fbc</strong> – Marketing (Facebook) – Tracks visits for Facebook advertising purposes.</li>
                        <li><strong>cookie_consent</strong> – Functional – Stores your cookie preference (accepted/declined).</li>
                    </ul>

                    <h2>4. Third-Party Cookies</h2>
                    <p>We may embed content from third‑party services (e.g., YouTube videos, social media buttons). These third parties may set their own cookies over which we have no control. We recommend that you check the privacy and cookie policies of those services.</p>

                    <h2>5. Your Consent</h2>
                    <p>When you first visit our website, we display a cookie banner that allows you to accept or decline non‑essential cookies. By clicking "Accept All", you consent to the use of all cookies described in this policy. You can change your preferences at any time through our cookie settings (link in the footer).</p>
                    <p>If you choose to decline non‑essential cookies, only strictly necessary cookies will be set. Some parts of the website may not function optimally if you disable certain cookies.</p>

                    <h2>6. How to Manage Cookies</h2>
                    <p>You can manage cookies in several ways:</p>
                    <ul>
                        <li><strong>Cookie Banner:</strong> Use the options presented when you first visit to accept or decline non‑essential cookies.</li>
                        <li><strong>Browser Settings:</strong> Most web browsers allow you to control cookies through their settings. You can block cookies, delete existing ones, or set alerts for when cookies are being set. For instructions, visit your browser's help page (e.g., Chrome, Firefox, Safari, Edge).</li>
                        <li><strong>Opt‑Out Tools:</strong> For analytics and advertising cookies, you can use opt‑out tools like the <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener">Google Analytics Opt‑out Browser Add‑on</a> or the <a href="https://optout.aboutads.info/" target="_blank" rel="noopener">Digital Advertising Alliance opt‑out page</a>.</li>
                    </ul>
                    <p>Please note that blocking certain cookies may impact your user experience and prevent some features from working correctly.</p>

                    <h2>7. Changes to This Cookie Policy</h2>
                    <p>We may update this Cookie Policy from time to time to reflect changes in technology, legal requirements, or our practices. The latest version will be posted on this page, and the "Last Updated" date will be revised. We encourage you to review it periodically.</p>

                    <h2>8. Contact Information</h2>
                    <p>If you have any questions about our use of cookies or this policy, please contact us at:</p>
                    <ul>
                        <li>Email: <a href="mailto:privacy@launchlayer.co.za">privacy@launchlayer.co.za</a></li>
                        <li>Phone: +27 12 345 6789</li>
                        <li>Physical Address: 123 Main Street, Johannesburg, 2001, South Africa</li>
                    </ul>

                    <div class="last-updated">
                        Last Updated: <?= date('d F Y') ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
</body>
</html>