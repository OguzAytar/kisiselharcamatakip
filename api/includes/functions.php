<?php
/**
 * API Yardımcı Fonksiyonlar
 */

/**
 * JSON response gönder
 */
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Hata response gönder
 */
function sendError($message, $statusCode = 400, $errors = null) {
    $response = [
        'success' => false,
        'message' => $message
    ];
    
    if ($errors !== null) {
        $response['errors'] = $errors;
    }
    
    sendResponse($response, $statusCode);
}

/**
 * Başarılı response gönder
 */
function sendSuccess($message, $data = null, $statusCode = 200) {
    $response = [
        'success' => true,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    sendResponse($response, $statusCode);
}

/**
 * Input sanitize et
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * JSON input al
 */
function getJsonInput() {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendError('Geçersiz JSON formatı', 400);
    }
    
    return $data ?? [];
}

/**
 * Token doğrula (Basit session-based auth)
 */
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        // Header'dan token kontrol et
        $headers = getallheaders();
        $token = $headers['Authorization'] ?? '';
        
        if (empty($token)) {
            sendError('Oturum bulunamadı. Lütfen giriş yapın.', 401);
        }
        
        // Token'dan session'ı restore et
        $token = str_replace('Bearer ', '', $token);
        session_id($token);
        session_start();
        
        if (!isset($_SESSION['user_id'])) {
            sendError('Geçersiz oturum. Lütfen tekrar giriş yapın.', 401);
        }
    }
    
    return $_SESSION['user_id'];
}

/**
 * Kullanıcı bilgilerini al
 */
function getUserInfo($conn, $userId) {
    $stmt = $conn->prepare("SELECT id, ad, soyad, email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user) {
        sendError('Kullanıcı bulunamadı', 404);
    }
    
    return $user;
}

/**
 * Validasyon: E-posta
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validasyon: Gerekli alanlar
 */
function validateRequired($data, $fields) {
    $errors = [];
    
    foreach ($fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $errors[$field] = ucfirst($field) . ' alanı zorunludur';
        }
    }
    
    return $errors;
}

/**
 * Validasyon: Tarih formatı
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validasyon: Sayı
 */
function validateNumber($value, $min = null, $max = null) {
    if (!is_numeric($value)) {
        return false;
    }
    
    if ($min !== null && $value < $min) {
        return false;
    }
    
    if ($max !== null && $value > $max) {
        return false;
    }
    
    return true;
}
?>
