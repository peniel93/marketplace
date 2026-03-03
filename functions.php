<?php
function uploadImage($file) {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    if (getimagesize($file["tmp_name"]) === false) return false;
    if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) return false;
    
    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        // Resize using GD
        list($width, $height) = getimagesize($targetFile);
        $newWidth = 300;  // Thumbnail size
        $newHeight = ($height / $width) * $newWidth;
        $thumb = imagecreatetruecolor($newWidth, $newHeight);
        $source = ($imageFileType == 'jpg' || $imageFileType == 'jpeg') ? imagecreatefromjpeg($targetFile) : imagecreatefrompng($targetFile);
        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagejpeg($thumb, $targetFile . '_thumb.jpg', 80);  // Save thumbnail
        return $targetFile;
    }
    return false;
}

function sendEmail($to, $subject, $message) {
    $headers = "From: no-reply@marketplace.com\r\n";
    mail($to, $subject, $message, $headers);
}

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function getUserRole($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

// CSRF Token (basic)
function generateCSRF() {
    return $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function validateCSRF($token) {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}
?>