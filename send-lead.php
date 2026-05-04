<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$name = htmlspecialchars($data['name'] ?? '');
$email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone = htmlspecialchars($data['phone'] ?? '');
$params = $data['params'] ?? [];

if (!$name || !$email) {
    http_response_code(400);
    echo json_encode(['error' => 'Name and email are required']);
    exit;
}

$to = 'gabriel@robonnement.com';
$subject = "YAM Calculator Lead: $name";

$body = "Nou lead din Calculator YAM\n";
$body .= "================================\n\n";
$body .= "Nume: $name\n";
$body .= "Email: $email\n";
$body .= "Telefon: " . ($phone ?: 'N/A') . "\n\n";
$body .= "Parametri simulare:\n";
$body .= "--------------------------------\n";
$body .= "Avans total: €" . number_format($params['upfront'] ?? 15000, 0, ',', '.') . "\n";
$body .= "Bauturi/zi: " . ($params['bauturi'] ?? 100) . "\n";
$body .= "Pret bautura: €" . number_format(($params['pret'] ?? 200) / 100, 2, ',', '.') . "\n";
$body .= "EBITDA/luna: €" . number_format($params['ebitda'] ?? 0, 0, ',', '.') . "\n";
$body .= "Recuperare: " . ($params['recuperare'] ?? 'N/A') . "\n";
$body .= "Break-even: " . ($params['breakeven'] ?? 'N/A') . " bauturi/zi\n\n";
$body .= "Link simulare: " . ($params['link'] ?? 'N/A') . "\n";
$body .= "================================\n";
$body .= "Generat: " . date('d.m.Y H:i') . "\n";

$headers = "From: noreply@you-are-more.ro\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$sent = mail($to, $subject, $body, $headers);

if ($sent) {
    echo json_encode(['success' => true, 'message' => 'Lead saved']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Email send failed']);
}
