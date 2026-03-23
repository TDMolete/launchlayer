<?php
// includes/helpers/pdf.php

/**
 * Generate an invoice PDF for an order using Dompdf.
 * 
 * @param array $order Order data (from Subscription::getOrder)
 * @param array $user User data (from Auth::getUser)
 * @param string $output 'inline' (view in browser), 'download' (force download), or 'string' (return PDF content)
 * @return string|bool Returns PDF content if output='string', else sends headers and exits; returns false on error.
 */
function generate_invoice_pdf($order, $user, $output = 'download') {
    // Ensure Dompdf is available
    if (!class_exists('Dompdf\Dompdf')) {
        error_log("Dompdf not installed. Please run 'composer require dompdf/dompdf'");
        return false;
    }

    // Build invoice HTML
    $html = '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Invoice #' . $order['id'] . ' – ' . SITE_NAME . '</title>
        <style>
            body {
                font-family: "Helvetica", "Arial", sans-serif;
                margin: 0;
                padding: 40px;
                color: #333;
                line-height: 1.4;
            }
            .invoice-box {
                max-width: 800px;
                margin: 0 auto;
                border: 1px solid #ddd;
                padding: 30px;
                border-radius: 8px;
            }
            .header {
                display: flex;
                justify-content: space-between;
                margin-bottom: 30px;
                border-bottom: 1px solid #eee;
                padding-bottom: 20px;
            }
            .logo h1 {
                margin: 0;
                color: #2e7d32;
            }
            .company-details {
                text-align: right;
            }
            .invoice-details {
                margin: 20px 0;
                background: #f9f9f9;
                padding: 15px;
                border-radius: 6px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            th, td {
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            th {
                background-color: #f5f5f5;
                font-weight: bold;
            }
            .total {
                text-align: right;
                font-size: 1.2em;
                font-weight: bold;
                margin-top: 20px;
                padding-top: 10px;
                border-top: 2px solid #eee;
            }
            .footer {
                margin-top: 40px;
                text-align: center;
                font-size: 0.8em;
                color: #777;
                border-top: 1px solid #eee;
                padding-top: 20px;
            }
            .specs {
                background: #fafafa;
                padding: 15px;
                border-radius: 6px;
                margin-top: 20px;
                font-size: 0.9em;
            }
            .specs pre {
                white-space: pre-wrap;
                font-family: monospace;
                margin: 0;
            }
        </style>
    </head>
    <body>
        <div class="invoice-box">
            <div class="header">
                <div class="logo">
                    <h1>' . htmlspecialchars(SITE_NAME) . '</h1>
                </div>
                <div class="company-details">
                    <div>Website: ' . SITE_URL . '</div>
                    <div>Email: ' . SMTP_FROM . '</div>
                    <div>Phone: +27 12 345 6789</div>
                </div>
            </div>

            <div class="invoice-details">
                <strong>Invoice #' . $order['id'] . '</strong><br>
                Date: ' . date('d M Y', strtotime($order['created_at'])) . '<br>
                Order Status: ' . ucfirst($order['status']) . '<br>
                Customer: ' . htmlspecialchars($user['name']) . '<br>
                Email: ' . htmlspecialchars($user['email']) . '
            </div>

            <h3>Order Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>' . htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) . '</td>
                        <td>' . format_price($order['total']) . '</td>
                    </tr>
                </tbody>
            </table>
            <div class="total">
                Total: ' . format_price($order['total']) . '
            </div>';

    // Add specifications if present
    if (!empty($order['specs']) && is_array($order['specs'])) {
        $html .= '<div class="specs">
                    <strong>Website Specifications</strong><br>
                    <pre>' . htmlspecialchars(json_encode($order['specs'], JSON_PRETTY_PRINT)) . '</pre>
                  </div>';
    }

    $html .= '<div class="footer">
                <p>Thank you for choosing ' . SITE_NAME . '. This is a system‑generated invoice.</p>
                <p>For any queries, contact support@launchlayer.co.za</p>
              </div>
        </div>
    </body>
    </html>';

    // Instantiate Dompdf and generate PDF
    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Handle output
    if ($output === 'string') {
        return $dompdf->output();
    } elseif ($output === 'download') {
        $dompdf->stream("invoice_{$order['id']}.pdf", ['Attachment' => true]);
        exit;
    } else { // inline
        $dompdf->stream("invoice_{$order['id']}.pdf", ['Attachment' => false]);
        exit;
    }
}