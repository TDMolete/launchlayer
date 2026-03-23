<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terms of Service – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .terms-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        .terms-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
        }
        .terms-card h1, .terms-card h2 {
            color: var(--white);
        }
        .terms-card h2 {
            margin-top: var(--space-lg);
            margin-bottom: var(--space-sm);
            font-size: 1.5rem;
        }
        .terms-card p, .terms-card li {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }
        .terms-card ul {
            margin-left: var(--space-lg);
            margin-bottom: var(--space-md);
        }
        .terms-card .last-updated {
            font-style: italic;
            margin-top: var(--space-xl);
            padding-top: var(--space-md);
            border-top: 1px solid var(--glass-border);
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }
        @media (max-width: 768px) {
            .terms-card {
                padding: var(--space-lg);
            }
            .terms-card h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="terms-container">
                <div class="terms-card">
                    <h1>Terms of Service</h1>
                    <p>Welcome to <?= SITE_NAME ?> (hereinafter referred to as "LaunchLayer", "we", "us" or "our"). These Terms of Service ("Terms") govern your use of our website and digital services. By accessing or using our services, you agree to be bound by these Terms. If you do not agree, please do not use our services.</p>
                    
                    <h2>1. Definitions</h2>
                    <ul>
                        <li><strong>"Services"</strong> means the website development, digital packages, and related services offered by LaunchLayer.</li>
                        <li><strong>"Customer"</strong> means any individual or entity that purchases or uses our Services.</li>
                        <li><strong>"Order"</strong> means a request for Services placed through our website.</li>
                        <li><strong>"Package"</strong> means a predefined service offering (Basic, Standard, Pro) as described on our website.</li>
                    </ul>

                    <h2>2. Application of South African Law</h2>
                    <p>These Terms are governed by the laws of the Republic of South Africa. Any dispute arising from these Terms or your use of the Services shall be subject to the exclusive jurisdiction of the courts of South Africa.</p>
                    <p>We comply with the following South African legislation:</p>
                    <ul>
                        <li><strong>Consumer Protection Act 68 of 2008 (CPA):</strong> We respect your rights as a consumer, including the right to cancel a transaction within the cooling‑off period (if applicable) and to receive goods and services of satisfactory quality.</li>
                        <li><strong>Electronic Communications and Transactions Act 25 of 2002 (ECT Act):</strong> We ensure that electronic transactions are secure, and we provide the required information about our business (including our physical address, contact details, and dispute resolution mechanisms).</li>
                        <li><strong>Protection of Personal Information Act 4 of 2013 (POPIA):</strong> We process your personal information lawfully and transparently. See our Privacy Policy for details.</li>
                    </ul>

                    <h2>3. Placing an Order</h2>
                    <p>To place an Order, you must:</p>
                    <ul>
                        <li>Select your industry and Package;</li>
                        <li>Provide accurate and complete information;</li>
                        <li>Complete payment through our secure payment gateway (PayFast).</li>
                    </ul>
                    <p>Once your Order is placed and payment is confirmed, we will begin work on your website. You will receive a confirmation email with the details of your Order.</p>

                    <h2>4. Pricing, Payment and VAT</h2>
                    <p>All prices are displayed in South African Rand (ZAR) and include Value Added Tax (VAT) at the applicable rate (currently 15%). Payment is required in full before we commence work.</p>
                    <p>We use PayFast as our payment processor. PayFast handles all payment security; we do not store your credit card details.</p>

                    <h2>5. Delivery / Commencement of Services</h2>
                    <p>We aim to deliver your website within the timeframe specified for your chosen Package (typically 2–4 weeks). Delivery is deemed to occur when we provide you with access to the completed website (or when we notify you that it is ready).</p>
                    <p>You agree to provide timely feedback and content where required. Delays caused by your failure to cooperate will extend the delivery date.</p>

                    <h2>6. Intellectual Property</h2>
                    <p>Upon full payment, you own the final website design and content. However, we retain ownership of any underlying code, frameworks, or proprietary tools used in the development of your website (including, but not limited to, our CMS or custom‑built components).</p>
                    <p>You grant us permission to include a credit link to LaunchLayer in the footer of your website (unless a higher package explicitly removes this requirement).</p>

                    <h2>7. Right to Cancel (Cooling‑off Period)</h2>
                    <p>In accordance with the CPA, you may cancel a transaction within 7 days of placing an Order, provided no work has commenced. To cancel, please contact us at <a href="mailto:support@launchlayer.co.za">support@launchlayer.co.za</a>. A full refund will be issued.</p>
                    <p>Once work has begun, we do not offer refunds, but we are committed to resolving any issues through our support channels or under the warranty provisions below.</p>

                    <h2>8. Refund Policy</h2>
                    <p>We offer a 30‑day money‑back guarantee if you are not satisfied with the initial design presented. To qualify, you must request a refund in writing within 30 days of the first design delivery. Refunds are processed within 14 days. No refund is available after the website has been launched or after the 30‑day period.</p>
                    <p>Refunds do not apply to any third‑party costs (e.g., domain registration, hosting) that we may have procured on your behalf; these are non‑refundable.</p>

                    <h2>9. Warranties and Liability</h2>
                    <p>We warrant that our Services will be performed with reasonable skill and care. We do not warrant that the website will be uninterrupted or error‑free, or that it will meet all your specific requirements.</p>
                    <p>To the maximum extent permitted by law, our total liability to you for any claim arising out of or relating to these Terms or the Services is limited to the amount you paid for the Service in question. We are not liable for any indirect, incidental, or consequential damages, including loss of profits, data, or business interruption.</p>

                    <h2>10. Your Responsibilities</h2>
                    <p>You are responsible for:</p>
                    <ul>
                        <li>Providing accurate and lawful content;</li>
                        <li>Obtaining any necessary consents for third‑party content;</li>
                        <li>Maintaining the security of any access credentials we provide;</li>
                        <li>Ensuring compliance with all applicable laws relating to your website.</li>
                    </ul>

                    <h2>11. Dispute Resolution</h2>
                    <p>If a dispute arises, we encourage you to contact us first to seek a resolution. If we cannot resolve the dispute informally, either party may refer the matter to arbitration or the appropriate court in accordance with South African law.</p>

                    <h2>12. Changes to Terms</h2>
                    <p>We may update these Terms from time to time. The latest version will be posted on this page, and the "Last Updated" date will be revised. Your continued use of the Services after any changes constitutes acceptance of the new Terms.</p>

                    <h2>13. Contact Information</h2>
                    <p>If you have any questions about these Terms, please contact us at:</p>
                    <ul>
                        <li>Email: <a href="mailto:legal@launchlayer.co.za">legal@launchlayer.co.za</a></li>
                        <li>Physical address: 123 Main Street, Johannesburg, 2001, South Africa</li>
                        <li>Phone: +27 12 345 6789</li>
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