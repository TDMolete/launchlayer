<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Disclaimer – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .disclaimer-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        .disclaimer-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
        }
        .disclaimer-card h1, .disclaimer-card h2 {
            color: var(--white);
        }
        .disclaimer-card h2 {
            margin-top: var(--space-lg);
            margin-bottom: var(--space-sm);
            font-size: 1.5rem;
        }
        .disclaimer-card p, .disclaimer-card li {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }
        .disclaimer-card ul {
            margin-left: var(--space-lg);
            margin-bottom: var(--space-md);
        }
        .disclaimer-card .last-updated {
            font-style: italic;
            margin-top: var(--space-xl);
            padding-top: var(--space-md);
            border-top: 1px solid var(--glass-border);
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }
        @media (max-width: 768px) {
            .disclaimer-card {
                padding: var(--space-lg);
            }
            .disclaimer-card h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="disclaimer-container">
                <div class="disclaimer-card">
                    <h1>Disclaimer</h1>
                    <p>The information provided on this website is for general informational purposes only. By accessing and using this website, you accept and agree to be bound by the terms of this disclaimer. If you do not agree, please refrain from using our website or services.</p>

                    <h2>1. No Professional Advice</h2>
                    <p>The content on this website does not constitute professional advice (legal, financial, or otherwise). You should not rely on any information on this website as a substitute for professional consultation. We recommend seeking independent advice tailored to your specific circumstances before making any decisions based on our content.</p>

                    <h2>2. Accuracy and Completeness</h2>
                    <p>We strive to ensure that the information on our website is accurate and up‑to‑date. However, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability, or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose. Any reliance you place on such information is strictly at your own risk.</p>

                    <h2>3. Limitation of Liability</h2>
                    <p>To the fullest extent permitted by South African law (including the Consumer Protection Act 68 of 2008), <?= SITE_NAME ?> (including its directors, employees, and agents) shall not be liable for any direct, indirect, incidental, special, consequential, or punitive damages arising out of or in connection with your use of this website or our services, even if we have been advised of the possibility of such damages. This includes, but is not limited to, damages for loss of profits, data, business interruption, or any other commercial or personal loss.</p>
                    <p>Our total aggregate liability for any claim arising under these Terms or the Services is limited to the amount you paid for the Service in question.</p>

                    <h2>4. External Links</h2>
                    <p>Through this website you may be able to link to other websites which are not under our control. We have no control over the nature, content, and availability of those sites. The inclusion of any links does not necessarily imply a recommendation or endorsement of the views expressed within them. We are not responsible for the privacy practices or content of third‑party websites.</p>

                    <h2>5. Website Availability</h2>
                    <p>We take reasonable steps to ensure that the website is available 24/7. However, we may need to interrupt access for maintenance, updates, or due to circumstances beyond our control. We do not warrant that the website will be uninterrupted, secure, or error‑free. We reserve the right to modify, suspend, or discontinue any part of the website without notice.</p>

                    <h2>6. Third‑Party Services</h2>
                    <p>Our services may incorporate third‑party tools or services (e.g., PayFast, Google Analytics). We do not control these third parties and are not liable for any issues arising from their services. You should review their respective terms and privacy policies.</p>

                    <h2>7. Indemnification</h2>
                    <p>You agree to indemnify and hold harmless <?= SITE_NAME ?> and its affiliates, officers, directors, employees, and agents from any claim, demand, loss, liability, or expense (including reasonable legal fees) arising out of your use of the website, your violation of these terms, or your violation of any rights of a third party.</p>

                    <h2>8. Governing Law</h2>
                    <p>This disclaimer and your use of this website are governed by the laws of the Republic of South Africa. Any dispute arising from or in connection with this disclaimer or the website shall be subject to the exclusive jurisdiction of the courts of South Africa.</p>

                    <h2>9. Changes to This Disclaimer</h2>
                    <p>We may update this disclaimer from time to time. The latest version will be posted on this page, and the "Last Updated" date will be revised. Your continued use of the website after any changes constitutes acceptance of the updated disclaimer.</p>

                    <h2>10. Contact Us</h2>
                    <p>If you have any questions about this disclaimer, please contact us at:</p>
                    <ul>
                        <li>Email: <a href="mailto:legal@launchlayer.co.za">legal@launchlayer.co.za</a></li>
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