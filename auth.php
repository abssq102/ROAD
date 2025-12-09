<?php
/**
 * API المصادقة والمستخدمين
 * Authentication & Users API
 */

require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

try {
    $pdo = getDbConnection();
    
    switch ($request) {
        case 'login':
            handleLogin($pdo);
            break;
            
        case 'register':
            handleRegister($pdo);
            break;
            
        case 'get_user':
            handleGetUser($pdo);
            break;
            
        case 'update_user':
            handleUpdateUser($pdo);
            break;
            
        case 'get_all_users':
            handleGetAllUsers($pdo);
            break;
            
        case 'delete_user':
            handleDeleteUser($pdo);
            break;
            
        default:
            sendResponse(false, 'طلب غير صحيح');
    }
    
} catch (Exception $e) {
    sendResponse(false, 'خطأ في الخادم: ' . $e->getMessage());
}

// تسجيل الدخول
function handleLogin($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendResponse(false, 'الرجاء إدخال البريد الإلكتروني وكلمة المرور');
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']);
        sendResponse(true, 'تم تسجيل الدخول بنجاح', ['user' => $user]);
    } else {
        sendResponse(false, 'البريد الإلكتروني أو كلمة المرور غير صحيحة');
    }
}

// تسجيل حساب جديد
function handleRegister($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $role = $data['role'] ?? '';
    $fullname = trim($data['fullname'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $company = trim($data['company'] ?? '');
    $license = trim($data['license'] ?? '');
    
    // التحقق من البيانات
    if (empty($role) || empty($fullname) || empty($phone) || empty($email) || empty($password)) {
        sendResponse(false, 'جميع الحقول مطلوبة');
    }
    
    if (!in_array($role, ['citizen', 'contractor'])) {
        sendResponse(false, 'نوع الحساب غير صحيح');
    }
    
    if ($role === 'contractor' && (empty($company) || empty($license))) {
        sendResponse(false, 'اسم الشركة ورقم الترخيص مطلوبان للمقاولين');
    }
    
    // التحقق من وجود البريد الإلكتروني
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendResponse(false, 'البريد الإلكتروني مستخدم مسبقاً');
    }
    
    // إنشاء معرف فريد
    $user_id = 'user_' . uniqid();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (user_id, role, fullname, phone, email, password, company, license)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $user_id, $role, $fullname, $phone, $email, 
        $hashed_password, $company, $license
    ]);
    
    $user = [
        'user_id' => $user_id,
        'role' => $role,
        'fullname' => $fullname,
        'phone' => $phone,
        'email' => $email,
        'company' => $company,
        'license' => $license,
        'points' => 0
    ];
    
    sendResponse(true, 'تم إنشاء الحساب بنجاح', ['user' => $user]);
}

// الحصول على بيانات مستخدم
function handleGetUser($pdo) {
    $user_id = $_GET['user_id'] ?? '';
    
    if (empty($user_id)) {
        sendResponse(false, 'معرف المستخدم مطلوب');
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if ($user) {
        unset($user['password']);
        sendResponse(true, 'تم جلب البيانات', ['user' => $user]);
    } else {
        sendResponse(false, 'المستخدم غير موجود');
    }
}

// تحديث بيانات مستخدم
function handleUpdateUser($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = $data['user_id'] ?? '';
    $fullname = trim($data['fullname'] ?? '');
    $phone = trim($data['phone'] ?? '');
    
    if (empty($user_id)) {
        sendResponse(false, 'معرف المستخدم مطلوب');
    }
    
    $stmt = $pdo->prepare("UPDATE users SET fullname = ?, phone = ? WHERE user_id = ?");
    $stmt->execute([$fullname, $phone, $user_id]);
    
    sendResponse(true, 'تم تحديث البيانات بنجاح');
}

// الحصول على جميع المستخدمين (للإدارة)
function handleGetAllUsers($pdo) {
    $stmt = $pdo->query("SELECT user_id, role, fullname, phone, email, company, license, points, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    sendResponse(true, 'تم جلب البيانات', ['users' => $users]);
}

// حذف مستخدم (للإدارة)
function handleDeleteUser($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $data['user_id'] ?? '';
    
    if (empty($user_id)) {
        sendResponse(false, 'معرف المستخدم مطلوب');
    }
    
    // منع حذف الحساب التجريبي للإدارة
    if ($user_id === 'user_admin_demo') {
        sendResponse(false, 'لا يمكن حذف حساب المدير الرئيسي');
    }
    
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    
    sendResponse(true, 'تم حذف المستخدم بنجاح');
}

// إرسال الاستجابة
function sendResponse($success, $message, $data = []) {
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit;
}
?>
