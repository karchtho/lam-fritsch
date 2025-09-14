<?php
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

header('Content-Type: application/json');

try {
// Vérifie que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // --- RECAPTCHA v3 verification ---
    $recaptchaToken = $data['recaptchaToken'] ?? '';
    $recaptchaSecret = $captchaKeyServer;

    // reCAPTCHA verification
    if (true) {
        $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $recaptchaResponse = file_get_contents($recaptchaUrl . '?secret=' . urlencode($recaptchaSecret) . '&response=' . urlencode($recaptchaToken));
        $recaptchaResult = json_decode($recaptchaResponse, true);

        if (!$recaptchaResult['success'] || ($recaptchaResult['score'] ?? 0) < 0.5) {
            echo json_encode(['success' => false, 'error' => 'Vérification de sécurité échouée. Veuillez réessayer.']);
            exit();
        }
    }
    // --- END RECAPTCHA ---

    $lastName = trim($data['lastName'] ?? '');
    $firstName = trim($data['firstName'] ?? '');
    $email = trim($data['email'] ?? '');
    $phoneNumber = trim($data['phoneNumber'] ?? '');
    $dateTime = trim($data['dateTime'] ?? '');
    $eventType = trim($data['eventType'] ?? '');
    $message = trim($data['message'] ?? '');
    $subscribeNews = !empty($data['check']) ? 1 : 0;

    // Prépare la requête d'insertion
    $stmt = $pdo->prepare("INSERT INTO contact_messages 
        (lastName, firstName, email, phoneNumber, dateTime, eventType, message, subscribeNews)
        VALUES (:lastName, :firstName, :email, :phoneNumber, :dateTime, :eventType, :message, :subscribeNews)");

    $ok = $stmt->execute([
        ':lastName' => $lastName,
        ':firstName' => $firstName,
        ':email' => $email,
        ':phoneNumber' => $phoneNumber,
        ':dateTime' => $dateTime ? date('Y-m-d H:i:s', strtotime($dateTime)) : null,
        ':eventType' => $eventType,
        ':message' => $message,
        ':subscribeNews' => $subscribeNews
    ]);

    echo json_encode(['success' => $ok]);
    exit();
} else {
    echo json_encode(['success' => false]);
    exit();
}

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
    error_log($e->getMessage());
    echo "<script>console.error(" . json_encode($e->getMessage()) . ");</script>";
    echo "<div style='color:red;'>Erreur : " . htmlspecialchars($e->getMessage()) . "</div>";
}

?>