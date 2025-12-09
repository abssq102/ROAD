<?php
/**
 * API الشكاوى
 * Complaints API
 */

require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

try {
    $pdo = getDbConnection();
    
    switch ($request) {
        case 'create':
            handleCreateComplaint($pdo);
            break;
            
        case 'get_all':
            handleGetAllComplaints($pdo);
            break;
            
        case 'resolve':
            handleResolveComplaint($pdo);
            break;
            
        default:
            sendResponse(false, 'طلب غير صحيح');
    }
    
} catch (Exception $e) {
    sendResponse(false, 'خطأ في الخادم: ' . $e->getMessage());
}

// إنشاء شكوى جديدة
function handleCreateComplaint($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $report_id = $data['report_id'] ?? '';
    $citizen_id = $data['citizen_id'] ?? '';
    $citizen_name = trim($data['citizen_name'] ?? '');
    $complaint_text = trim($data['complaint_text'] ?? '');
    
    if (empty($report_id) || empty($citizen_id) || empty($complaint_text)) {
        sendResponse(false, 'جميع الحقول مطلوبة');
    }
    
    // التحقق من وجود البلاغ
    $stmt = $pdo->prepare("SELECT * FROM reports WHERE report_id = ?");
    $stmt->execute([$report_id]);
    if (!$stmt->fetch()) {
        sendResponse(false, 'البلاغ غير موجود');
    }
    
    $complaint_id = 'complaint_' . uniqid();
    
    $stmt = $pdo->prepare("
        INSERT INTO complaints (complaint_id, report_id, citizen_id, citizen_name, complaint_text)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $complaint_id, $report_id, $citizen_id, $citizen_name, $complaint_text
    ]);
    
    sendResponse(true, 'تم إرسال الشكوى بنجاح', ['complaint_id' => $complaint_id]);
}

// الحصول على جميع الشكاوى (للإدارة)
function handleGetAllComplaints($pdo) {
    $stmt = $pdo->query("SELECT * FROM complaints ORDER BY created_at DESC");
    $complaints = $stmt->fetchAll();
    
    sendResponse(true, 'تم جلب الشكاوى', ['complaints' => $complaints]);
}

// حل شكوى (للإدارة)
function handleResolveComplaint($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $complaint_id = $data['complaint_id'] ?? '';
    
    if (empty($complaint_id)) {
        sendResponse(false, 'معرف الشكوى مطلوب');
    }
    
    $stmt = $pdo->prepare("
        UPDATE complaints 
        SET status = 'resolved', resolved_at = NOW()
        WHERE complaint_id = ?
    ");
    
    $stmt->execute([$complaint_id]);
    
    if ($stmt->rowCount() > 0) {
        sendResponse(true, 'تم حل الشكوى بنجاح');
    } else {
        sendResponse(false, 'فشل حل الشكوى');
    }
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
