<?php
if ($_GET['q'] === 'su') {
    $pid = $_GET['oid'];  // Order ID sent via URL
    $refId = $_GET['refId'];

    $url = "https://uat.esewa.com.np/epay/main";
    $data = [
        'amt' => 1500, // Replace with dynamic amount if needed
        'scd' => 'EPAYTEST',
        'pid' => $pid,
        'rid' => $refId
    ];

    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    $response = curl_exec($curl);
    curl_close($curl);

    if (strpos($response, 'Success') !== false) {
        echo "✅ Payment Verified. Order ID: $pid";
        // You can update your order status in DB
    } else {
        echo "❌ Payment verification failed.";
    }
}
?>
