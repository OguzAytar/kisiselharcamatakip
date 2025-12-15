<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$data = getJsonInput();

// Validasyon
$errors = validateRequired($data, ['email', 'parola']);

if (!empty($errors)) {
    sendError('Lütfen tüm alanları doldurun', 400, $errors);
}

$email = sanitize($data['email']);
$parola = $data['parola'];

// E-posta formatı kontrolü
if (!validateEmail($email)) {
    sendError('Geçerli bir e-posta adresi girin', 400);
}

try {
    // Kullanıcıyı bul
    $stmt = $conn->prepare("SELECT id, ad, soyad, email, parola FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        sendError('E-posta veya parola hatalı', 401);
    }
    
    // Parola kontrolü
    if (!password_verify($parola, $user['parola'])) {
        sendError('E-posta veya parola hatalı', 401);
    }
    
    // Session oluştur
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['ad'] . ' ' . $user['soyad'];
    
    // Session ID'yi token olarak gönder
    $token = session_id();
    
    sendSuccess('Giriş başarılı', [
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'ad' => $user['ad'],
            'soyad' => $user['soyad'],
            'email' => $user['email']
        ]
    ]);
    
} catch (PDOException $e) {
    sendError('Giriş işlemi sırasında bir hata oluştu', 500);
}
?>
