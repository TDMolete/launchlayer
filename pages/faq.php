<?php
require_once '../includes/config.php';

$faqs = [
    [
        'question' => 'How long does it take to build a website?',
        'answer' => 'Most projects are completed within 2 weeks, depending on the package complexity. You’ll receive regular updates throughout the process.'
    ],
    [
        'question' => 'Do I need technical skills to manage my website?',
        'answer' => 'No! We provide an easy-to-use dashboard, and our support team is always available to help you with updates or questions.'
    ],
    [
        'question' => 'What payment methods do you accept?',
        'answer' => 'We accept credit/debit cards via PayFast (South Africa’s leading payment gateway). All payments are secure and processed instantly.'
    ],
    [
        'question' => 'Can I upgrade my package later?',
        'answer' => 'Yes, you can upgrade anytime. Just contact our support team, and we’ll handle the transition seamlessly.'
    ],
    [
        'question' => 'Do you offer ongoing support?',
        'answer' => 'Absolutely! All packages include 24/7 support via WhatsApp and email. We’re here to help you every step of the way.'
    ],
    [
        'question' => 'What if I’m not satisfied?',
        'answer' => 'Your satisfaction is guaranteed. We offer a 30-day money-back guarantee – no questions asked.'
    ],
    [
        'question' => 'Will my website be mobile‑friendly?',
        'answer' => 'Yes, all our websites are fully responsive and look great on any device – desktop, tablet, or mobile.'
    ],
    [
        'question' => 'Do you provide content writing?',
        'answer' => 'We can assist with basic content, but for SEO‑optimized copy we recommend our optional content writing service (available as an add‑on).'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQs – <?= SITE_NAME ?></title>
    <?= css('../assets/css/style.css') ?>
    <?= css('../assets/css/app.css') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* FAQ specific enhancements */
        .faq-container {
            max-width: 900px;
            margin: 2rem auto;
        }
        .faq-item {
            background: var(--glass-bg);
            backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            margin-bottom: var(--space-md);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .faq-question {
            padding: var(--space-md) var(--space-lg);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.1rem;
            background: rgba(0,0,0,0.2);
            transition: background 0.2s;
        }
        .faq-question:hover {
            background: rgba(255,255,255,0.1);
        }
        .faq-question i {
            transition: transform 0.3s;
        }
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        .faq-answer {
            max-height: 0;
            padding: 0 var(--space-lg);
            overflow: hidden;
            transition: max-height 0.4s ease-out, padding 0.2s;
            color: rgba(255,255,255,0.8);
            border-top: 0 solid var(--glass-border);
        }
        .faq-item.active .faq-answer {
            max-height: 300px; /* enough for most answers */
            padding: var(--space-md) var(--space-lg);
            border-top-width: 1px;
        }
        .faq-search {
            margin-bottom: var(--space-xl);
        }
        .faq-search input {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-full);
            padding: var(--space-sm) var(--space-md);
            color: var(--white);
            font-size: 1rem;
        }
        .faq-search input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .no-results {
            text-align: center;
            padding: var(--space-xl);
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>
    <?php include '../assets/header.php'; ?>
    <main>
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <div class="faq-container">
                <div class="faq-search">
                    <input type="text" id="faqSearch" placeholder="Search questions..." autocomplete="off">
                </div>
                <div id="faqList">
                    <?php foreach ($faqs as $index => $faq): ?>
                        <div class="faq-item" data-question="<?= htmlspecialchars(strtolower($faq['question'])) ?>" data-answer="<?= htmlspecialchars(strtolower($faq['answer'])) ?>">
                            <div class="faq-question">
                                <?= htmlspecialchars($faq['question']) ?>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <?= nl2br(htmlspecialchars($faq['answer'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="noResults" class="no-results" style="display: none;">
                    <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>No matching questions found. Try a different keyword.</p>
                </div>
            </div>
        </div>
    </main>
    <?php include '../assets/footer.php'; ?>
    <script>
        // Accordion functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.closest('.faq-item');
                item.classList.toggle('active');
            });
        });

        // Search filter
        const searchInput = document.getElementById('faqSearch');
        const faqItems = document.querySelectorAll('.faq-item');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;

            faqItems.forEach(item => {
                const question = item.getAttribute('data-question');
                const answer = item.getAttribute('data-answer');
                if (searchTerm === '' || question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        });
    </script>
</body>
</html>