<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy Policy – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .privacy-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        .privacy-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
        }
        .privacy-card h1, .privacy-card h2 {
            color: var(--white);
        }
        .privacy-card h2 {
            margin-top: var(--space-lg);
            margin-bottom: var(--space-sm);
            font-size: 1.5rem;
        }
        .privacy-card p, .privacy-card li {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }
        .privacy-card ul {
            margin-left: var(--space-lg);
            margin-bottom: var(--space-md);
        }
        .privacy-card .last-updated {
            font-style: italic;
            margin-top: var(--space-xl);
            padding-top: var(--space-md);
            border-top: 1px solid var(--glass-border);
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }
        @media (max-width: 768px) {
            .privacy-card {
                padding: var(--space-lg);
            }
            .privacy-card h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="privacy-container">
                <div class="privacy-card">
                    <h1>Privacy Policy</h1>
                    <p>At <?= SITE_NAME ?> ("we", "us", "our"), we respect your privacy and are committed to protecting your personal information in accordance with the Protection of Personal Information Act 4 of 2013 (POPIA) and other applicable South African laws. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you use our website and services.</p>

                    <h2>1. Definitions</h2>
                    <ul>
                        <li><strong>"Personal Information"</strong> means information that identifies you or can be used to identify you, such as your name, email address, phone number, and payment details.</li>
                        <li><strong>"Processing"</strong> means any operation or set of operations performed on personal information, including collection, storage, use, and deletion.</li>
                        <li><strong>"Responsible Party"</strong> means us, as the entity that determines the purpose and means of processing your personal information.</li>
                        <li><strong>"Operator"</strong> means a third party that processes personal information on our behalf (e.g., payment gateway, hosting provider).</li>
                    </ul>

                    <h2>2. Information We Collect</h2>
                    <p>We may collect the following types of personal information:</p>
                    <ul>
                        <li><strong>Contact Information:</strong> Name, email address, phone number, company name.</li>
                        <li><strong>Account Information:</strong> Username, password, preferences.</li>
                        <li><strong>Payment Information:</strong> Billing details (processed by our third‑party payment gateway, PayFast; we do not store full payment card details).</li>
                        <li><strong>Website Usage Data:</strong> IP address, browser type, pages visited, time spent, and referral URLs.</li>
                        <li><strong>Communications:</strong> Any messages you send us via contact forms, email, or support channels.</li>
                    </ul>

                    <h2>3. How We Collect Information</h2>
                    <p>We collect personal information directly from you when you:</p>
                    <ul>
                        <li>Register for an account or purchase a package;</li>
                        <li>Complete a contact form or send us an email;</li>
                        <li>Subscribe to our newsletter;</li>
                        <li>Use our website and interact with our services.</li>
                    </ul>
                    <p>We may also automatically collect certain technical information through cookies and similar technologies (see our Cookie Policy for details).</p>

                    <h2>4. Purpose of Processing</h2>
                    <p>We process your personal information for the following purposes:</p>
                    <ul>
                        <li>To provide, maintain, and improve our services;</li>
                        <li>To process payments and deliver orders;</li>
                        <li>To communicate with you, including sending order confirmations, support messages, and service updates;</li>
                        <li>To comply with legal obligations (e.g., tax, anti‑fraud);</li>
                        <li>To analyse website usage and enhance user experience;</li>
                        <li>To send marketing communications (only if you have opted in).</li>
                    </ul>

                    <h2>5. Lawful Basis for Processing</h2>
                    <p>Under POPIA, we rely on the following grounds for processing your personal information:</p>
                    <ul>
                        <li><strong>Consent:</strong> You have given explicit consent for the processing (e.g., for marketing emails).</li>
                        <li><strong>Performance of a contract:</strong> Processing is necessary to fulfil the contract between you and us (e.g., delivering your website).</li>
                        <li><strong>Legal obligation:</strong> Processing is required to comply with a legal obligation (e.g., tax records).</li>
                        <li><strong>Legitimate interest:</strong> Processing is necessary for our legitimate business interests, provided your rights do not override those interests.</li>
                    </ul>

                    <h2>6. Sharing of Information</h2>
                    <p>We do not sell your personal information. We may share your information with:</p>
                    <ul>
                        <li><strong>Service Providers:</strong> Trusted third‑party operators who assist us in delivering our services (e.g., hosting, payment processing, email delivery). They are contractually bound to protect your information and may only use it for the specific services they provide to us.</li>
                        <li><strong>Legal Authorities:</strong> If required by law or to protect our rights, we may disclose your information to regulatory or law enforcement bodies.</li>
                        <li><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets, your information may be transferred to the new owner.</li>
                    </ul>

                    <h2>7. International Data Transfers</h2>
                    <p>We may use service providers located outside South Africa (e.g., cloud hosting). When we transfer your information across borders, we ensure that adequate safeguards are in place to protect your data in accordance with POPIA (e.g., binding corporate rules, standard contractual clauses).</p>

                    <h2>8. Data Security</h2>
                    <p>We implement appropriate technical and organisational measures to protect your personal information against unauthorised access, loss, or alteration. These include:</p>
                    <ul>
                        <li>Secure servers and encryption (SSL/TLS) for data in transit;</li>
                        <li>Access controls and restricted employee access;</li>
                        <li>Regular security reviews and updates.</li>
                    </ul>
                    <p>While we strive to protect your information, no method of transmission over the Internet is 100% secure. We encourage you to use strong passwords and to contact us immediately if you suspect any breach.</p>

                    <h2>9. Retention of Information</h2>
                    <p>We retain your personal information only for as long as necessary to fulfil the purposes outlined in this Privacy Policy, unless a longer retention period is required by law (e.g., tax records). After that, we will securely delete or anonymise your information.</p>

                    <h2>10. Your Rights Under POPIA</h2>
                    <p>You have the following rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Right to Access:</strong> You may request a copy of the personal information we hold about you.</li>
                        <li><strong>Right to Rectification:</strong> You may ask us to correct inaccurate or incomplete information.</li>
                        <li><strong>Right to Object:</strong> You may object to the processing of your information for direct marketing purposes or where processing is based on legitimate interests.</li>
                        <li><strong>Right to Erasure:</strong> You may request deletion of your personal information, subject to legal retention requirements.</li>
                        <li><strong>Right to Withdraw Consent:</strong> Where processing is based on consent, you may withdraw it at any time.</li>
                    </ul>
                    <p>To exercise these rights, please contact us at <a href="mailto:privacy@launchlayer.co.za">privacy@launchlayer.co.za</a>. We will respond within a reasonable timeframe (usually 30 days) and may ask for identification to verify your request.</p>

                    <h2>11. Cookies and Tracking Technologies</h2>
                    <p>We use cookies to enhance your browsing experience, analyse site traffic, and personalise content. You can manage cookie preferences through your browser settings. For more details, please see our Cookie Policy.</p>

                    <h2>12. Third‑Party Links</h2>
                    <p>Our website may contain links to third‑party sites. We are not responsible for the privacy practices of those sites, and we encourage you to review their policies before providing any personal information.</p>

                    <h2>13. Children’s Privacy</h2>
                    <p>Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If we become aware that a child has provided us with personal information, we will take steps to delete it.</p>

                    <h2>14. Changes to This Privacy Policy</h2>
                    <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. The latest version will be posted on this page, and the "Last Updated" date will be revised. Your continued use of our services after any changes constitutes acceptance of the updated policy.</p>

                    <h2>15. Information Officer</h2>
                    <p>In compliance with POPIA, we have appointed an Information Officer who is responsible for overseeing data protection matters. You may contact our Information Officer at:</p>
                    <ul>
                        <li>Email: <a href="mailto:infoofficer@launchlayer.co.za">infoofficer@launchlayer.co.za</a></li>
                        <li>Phone: +27 12 345 6789</li>
                        <li>Physical Address: 123 Main Street, Johannesburg, 2001, South Africa</li>
                    </ul>

                    <h2>16. Complaints</h2>
                    <p>If you believe that we have not complied with this Privacy Policy or POPIA, you have the right to lodge a complaint with the Information Regulator (South Africa). Contact details:</p>
                    <ul>
                        <li>Website: <a href="https://www.justice.gov.za/inforeg/" target="_blank" rel="noopener">https://www.justice.gov.za/inforeg/</a></li>
                        <li>Email: <a href="mailto:inforeg@justice.gov.za">inforeg@justice.gov.za</a></li>
                    </ul>
                    <p>We encourage you to first contact us so we can attempt to resolve the matter directly.</p>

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