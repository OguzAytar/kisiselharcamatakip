<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$data = getJsonInput();

// Validasyon
$errors = validateRequired($data, ['ad', 'soyad', 'email', 'parola']);

if (!empty($errors)) {
    sendError('Lütfen tüm alanları doldurun', 400, $errors);
}

$ad = sanitize($data['ad']);
$soyad = sanitize($data['soyad']);
$email = sanitize($data['email']);
$parola = $data['parola'];

// E-posta formatı kontrolü
if (!validateEmail($email)) {
    sendError('Geçerli bir e-posta adresi girin', 400);
}

// Parola uzunluğu kontrolü
if (strlen($parola) < 6) {
    sendError('Parola en az 6 karakter olmalıdır', 400);
}

try {
    // E-posta kontrolü
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        sendError('Bu e-posta adresi zaten kullanılıyor', 400);
    }
    
    // Parola hash
    $hashedPassword = password_hash($parola, PASSWORD_DEFAULT);
    
    // Kullanıcı oluştur
    $stmt = $conn->prepare("INSERT INTO users (ad, soyad, email, parola) VALUES (?, ?, ?, ?)");
    $stmt->execute([$ad, $soyad, $email, $hashedPassword]);
    
    // Yeni kullanıcı ID'sini al
    $userId = $conn->lastInsertId();
    
    // Otomatik giriş yap
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = $ad . ' ' . $soyad;
    
    $token = session_id();
    
    sendSuccess('Kayıt başarılı', [
        'token' => $token,
        'user' => [
            'id' => $userId,
            'ad' => $ad,
            'soyad' => $soyad,
            'email' => $email
        ]
    ], 201);
    
} catch (PDOException $e) {
    sendError('Kayıt işlemi sırasında bir hata oluştu: ' . $e->getMessage(), 500);
}
?>
