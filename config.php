<?php
/**
 * ملف إعدادات قاعدة البيانات
 * Database Configuration File
 */

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'u286646455_road_platform');
define('DB_USER', 'u286646455_abssq');
define('DB_PASS', '100%100%Prof');
define('DB_CHARSET', 'utf8mb4');

// إنشاء اتصال بقاعدة البيانات
function getDbConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // في حالة الإنتاج، لا تعرض تفاصيل الخطأ
        error_log("Database Connection Error: " . $e->getMessage());
        die(json_encode([
            'success' => false,
            'message' => 'فشل الاتصال بقاعدة البيانات'
        ]));
    }
}

// إعدادات عامة
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// إنشاء مجلد الرفع إذا لم يكن موجود
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// تفعيل عرض الأخطاء للتطوير فقط - احذف في الإنتاج
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// السماح بـ CORS للتطوير المحلي
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
