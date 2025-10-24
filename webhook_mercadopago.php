<?php
http_response_code(200);

$body = file_get_contents("php://input");
file_put_contents(__DIR__ . "/log.txt", date("Y-m-d H:i:s") . " => " . $body . "\n", FILE_APPEND);

$event = json_decode($body, true);
if (!$event || empty($event['type'])) exit('ok');

$access_token = "APP_USR-1614295670718962-101615-947e2d91a38d344c5ffe59fb23b23750-48122529";

// Se for notificação de pagamento
if ($event['type'] === 'payment' && isset($event['data']['id'])) {
    $paymentId = $event['data']['id'];

    $ch = curl_init("https://api.mercadopago.com/v1/payments/{$paymentId}");
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $access_token"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    file_put_contents(__DIR__ . "/log.txt", "\nRESPONSE: " . $response . "\n", FILE_APPEND);
}
exit('ok');
?>