<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .about-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        .about-card {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
        }
        .about-card h1, .about-card h2 {
            color: var(--white);
        }
        .about-card h2 {
            margin-top: var(--space-lg);
            margin-bottom: var(--space-sm);
            font-size: 1.5rem;
            border-left: 3px solid var(--primary);
            padding-left: var(--space-sm);
        }
        .about-card p, .about-card li {
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }
        .about-card ul {
            margin-left: var(--space-lg);
            margin-bottom: var(--space-md);
        }
        .about-card .compliance-note {
            background: rgba(79,195,247,0.1);
            border-left: 3px solid var(--primary);
            padding: var(--space-md);
            border-radius: var(--radius-md);
            margin: var(--space-lg) 0;
        }
        .about-card .last-updated {
            font-style: italic;
            margin-top: var(--space-xl);
            padding-top: var(--space-md);
            border-top: 1px solid var(--glass-border);
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.6);
        }
        @media (max-width: 768px) {
            .about-card {
                padding: var(--space-lg);
            }
            .about-card h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <div class="about-container">
                <div class="about-card">
                    <h1>About <?= SITE_NAME ?></h1>

                    <h2>Our Mission</h2>
                    <p><?= SITE_NAME ?> was founded with a clear mission: to empower businesses with modern, scalable, and accessible digital solutions that transform ideas into measurable growth. We believe technology should not feel complicated or exclusive; instead, it should act as a launchpad that helps brands move forward confidently in a competitive digital economy.</p>

                    <h2>Our Philosophy</h2>
                    <p>At the core of <?= SITE_NAME ?> is a philosophy built around clarity and simplicity. Many organizations struggle with fragmented tools, outdated websites, and disconnected systems that slow down operations. We solve this by creating unified digital environments where branding, customer interaction, payments, and analytics work seamlessly together. Our approach prioritizes clean architecture, intuitive interfaces, and optimized performance across all devices.</p>

                    <h2>What We Do</h2>
                    <p><?= SITE_NAME ?> specializes in web applications, business websites, and digital service platforms tailored to industry requirements. We design systems that include secure payment integrations, customer dashboards, administrative analytics, and automation workflows. Each project follows modern development standards to ensure reliability, security, and adaptability. Rather than offering generic templates, we engineer solutions aligned with business goals and operational models.</p>

                    <h2>Design & Development</h2>
                    <p>Our team operates at the intersection of design, development, and digital strategy. We combine modern UI/UX principles with backend engineering practices to produce platforms that are both visually compelling and technically robust. Every interface is created with user behavior in mind, ensuring smooth navigation and engagement. Accessibility and mobile responsiveness are standard components of every project.</p>

                    <h2>Security & Compliance</h2>
                    <p>Security and compliance play a central role in our service delivery. <?= SITE_NAME ?> integrates trusted payment gateways, data protection practices, and secure authentication systems to safeguard both businesses and customers. We design platforms aligned with modern privacy expectations and regulatory considerations, including South Africa’s <strong>Protection of Personal Information Act (POPIA)</strong> and the <strong>Electronic Communications and Transactions Act (ECT Act)</strong>. Businesses can operate confidently knowing their digital infrastructure follows best practices.</p>

                    <h2>Beyond Development</h2>
                    <p>We also understand that digital success extends beyond development alone. <?= SITE_NAME ?> supports businesses through branding alignment, SEO foundations, and digital optimization strategies that improve online visibility. Our systems are structured to integrate seamlessly with social media platforms, communication tools, and marketing channels. By combining technology with strategic thinking, we help brands strengthen their digital identity.</p>

                    <h2>Industries We Serve</h2>
                    <p><?= SITE_NAME ?> proudly serves a diverse range of industries, from local service providers and retail businesses to professional firms and emerging startups. Each industry presents unique operational challenges, and we adapt our solutions accordingly. We analyze workflows, customer journeys, and service delivery models before designing any system, ensuring every platform aligns with how the business actually operates in the real world.</p>

                    <h2>Innovation & Collaboration</h2>
                    <p>Innovation remains a continuous process within <?= SITE_NAME ?>. We actively explore new technologies, modern frameworks, and automation opportunities to enhance our offerings. Customer collaboration is a defining part of our workflow — we maintain transparent communication throughout each project phase, from planning to deployment and post‑launch support. Clients are involved in decision‑making to ensure outcomes align with their vision and objectives.</p>

                    <div class="compliance-note">
                        <i class="fas fa-shield-alt" style="margin-right: 0.5rem; color: var(--primary);"></i>
                        <strong>Committed to South African Standards</strong><br>
                        <?= SITE_NAME ?> operates in full compliance with South African laws, including the Consumer Protection Act (CPA), POPIA, and the ECT Act. We treat your data with the utmost care, ensuring secure transactions, transparent processes, and a trustworthy digital environment.
                    </div>

                    <p><?= SITE_NAME ?> ultimately exists to help businesses take confident steps into the digital future. We believe every organization deserves access to professional, scalable technology that unlocks opportunity and growth. Through thoughtful design, structured development, and strategic insight, we transform ideas into powerful digital experiences. We are more than a service provider — we are a digital growth partner committed to helping brands launch their next layer of success.</p>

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