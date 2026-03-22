<?php
function generateInvoice($order) {
    // Ensure Dompdf is installed
    if (!class_exists('Dompdf\Dompdf')) {
        die('Dompdf not installed. Run "composer require dompdf/dompdf"');
    }

    // Fetch order details, user, etc. (you may pass them as parameters)
    // For demo, we assume $order contains order data and we have user info

    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Invoice #' . $order['id'] . '</title>
        <style>
            body { font-family: sans-serif; margin: 40px; }
            .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
            .header { text-align: center; margin-bottom: 30px; }
            .company { font-size: 24px; font-weight: bold; color: #2e7d32; }
            .invoice-title { font-size: 20px; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            .total { font-weight: bold; font-size: 18px; margin-top: 20px; text-align: right; }
        </style>
    </head>
    <body>
        <div class="invoice-box">
            <div class="header">
                <div class="company">' . SITE_NAME . '</div>
                <div>Invoice #' . $order['id'] . '</div>
                <div>Date: ' . date('d M Y', strtotime($order['created_at'])) . '</div>
            </div>
            <div class="invoice-title">Order Summary</div>
            <table>
                <tr><th>Item</th><th>Amount</th></tr>
                <tr><td>' . htmlspecialchars($order['industry_name'] . ' – ' . $order['tier']) . '</td><td>' . format_price($order['total']) . '</td></tr>
            </table>
            <div class="total">Total: ' . format_price($order['total']) . '</div>
        </div>
    </body>
    </html>';

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("invoice_{$order['id']}.pdf", array("Attachment" => false));
    exit;
}