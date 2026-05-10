<?php
/**
 * Response Helper
 * يساعد في إرسال الردود بصيغة JSON أو HTML
 */

class Response {
    
    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function success($message, $data = null, $statusCode = 200) {
        self::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
    
    public static function error($message, $errors = null, $statusCode = 400) {
        self::json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }
    
    public static function redirect($url, $message = null, $type = 'success') {
        if ($message) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['flash_message'] = $message;
            $_SESSION['flash_type'] = $type;
        }
        
        // التحقق من أن الهيدرز لم ترسل
        if (!headers_sent()) {
            header("Location: $url");
            exit;
        } else {
            // حل بديل باستخدام JS إذا كان الهيدر مرسل بالفعل
            echo "<script>window.location.href='$url';</script>";
            echo "<meta http-equiv='refresh' content='0;url=$url'>";
            exit;
        }
    }
    
    public static function getFlashMessage() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            $type = $_SESSION['flash_type'] ?? 'info';
            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']);
            return ['message' => $message, 'type' => $type];
        }
        return null;
    }
    
    public static function displayFlashMessage() {
        $flash = self::getFlashMessage();
        if ($flash) {
            $typeClass = $flash['type'];
            $message = htmlspecialchars($flash['message']);
            return "<div class='alert alert-{$typeClass}'>{$message}</div>";
        }
        return '';
    }
}
