<?php
/**
 * API البلاغات
 * Reports API
 */

require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_GET['action']) ? $_GET['action'] : '';

try {
    $pdo = getDbConnection();
    
    switch ($request) {
        case 'create':
            handleCreateReport($pdo);
            break;
            
        case 'get_all':
            handleGetAllReports($pdo);
            break;
            
        case 'get_by_citizen':
            handleGetByCitizen($pdo);
            break;
            
        case 'get_available':
            handleGetAvailableReports($pdo);
            break;
            
        case 'get_by_contractor':
            handleGetByContractor($pdo);
            break;
            
        case 'accept':
            handleAcceptReport($pdo);
            break;
            
        case 'complete':
            handleCompleteReport($pdo);
            break;
            
        case 'hide':
            handleHideReport($pdo);
            break;
            
        case 'delete':
            handleDeleteReport($pdo);
            break;
            
        default:
            sendResponse(false, 'طلب غير صحيح');
    }
    
} catch (Exception $e) {
    sendResponse(false, 'خطأ في الخادم: ' . $e->getMessage());
}

// إنشاء بلاغ جديد
function handleCreateReport($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $citizen_id = $data['citizen_id'] ?? '';
    $citizen_name = trim($data['citizen_name'] ?? '');
    $citizen_phone = trim($data['citizen_phone'] ?? '');
    $description = trim($data['description'] ?? '');
    $location = trim($data['location'] ?? '');
    $coordinates = trim($data['coordinates'] ?? '');
    $image = $data['image'] ?? '';
    
    if (empty($citizen_id) || empty($description) || empty($location)) {
        sendResponse(false, 'جميع الحقول مطلوبة');
    }
    
    $report_id = 'report_' . uniqid();
    
    $stmt = $pdo->prepare("
        INSERT INTO reports (report_id, citizen_id, citizen_name, citizen_phone, 
                           description, location, coordinates, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $report_id, $citizen_id, $citizen_name, $citizen_phone,
        $description, $location, $coordinates, $image
    ]);
    
    // إضافة 5 نقاط للمواطن
    $stmt = $pdo->prepare("UPDATE users SET points = points + 5 WHERE user_id = ?");
    $stmt->execute([$citizen_id]);
    
    sendResponse(true, 'تم إرسال البلاغ بنجاح', ['report_id' => $report_id]);
}

// الحصول على جميع البلاغات
function handleGetAllReports($pdo) {
    $stmt = $pdo->query("SELECT * FROM reports ORDER BY created_at DESC");
    $reports = $stmt->fetchAll();
    
    foreach ($reports as &$report) {
        $report['hiddenBy'] = getHiddenBy($pdo, $report['report_id']);
    }
    
    sendResponse(true, 'تم جلب البلاغات', ['reports' => $reports]);
}

// الحصول على بلاغات مواطن
function handleGetByCitizen($pdo) {
    $citizen_id = $_GET['citizen_id'] ?? '';
    
    if (empty($citizen_id)) {
        sendResponse(false, 'معرف المواطن مطلوب');
    }
    
    $stmt = $pdo->prepare("SELECT * FROM reports WHERE citizen_id = ? ORDER BY created_at DESC");
    $stmt->execute([$citizen_id]);
    $reports = $stmt->fetchAll();
    
    sendResponse(true, 'تم جلب البلاغات', ['reports' => $reports]);
}

// الحصول على البلاغات المتاحة (للمقاولين)
function handleGetAvailableReports($pdo) {
    $contractor_id = $_GET['contractor_id'] ?? '';
    
    $stmt = $pdo->query("SELECT * FROM reports WHERE status = 'pending' ORDER BY created_at DESC");
    $reports = $stmt->fetchAll();
    
    // فلترة البلاغات المخفية
    if (!empty($contractor_id)) {
        foreach ($reports as &$report) {
            $report['hiddenBy'] = getHiddenBy($pdo, $report['report_id']);
        }
    }
    
    sendResponse(true, 'تم جلب البلاغات', ['reports' => $reports]);
}

// الحصول على بلاغات مقاول
function handleGetByContractor($pdo) {
    $contractor_id = $_GET['contractor_id'] ?? '';
    
    if (empty($contractor_id)) {
        sendResponse(false, 'معرف المقاول مطلوب');
    }
    
    $stmt = $pdo->prepare("SELECT * FROM reports WHERE contractor_id = ? ORDER BY created_at DESC");
    $stmt->execute([$contractor_id]);
    $reports = $stmt->fetchAll();
    
    sendResponse(true, 'تم جلب البلاغات', ['reports' => $reports]);
}

// قبول بلاغ
function handleAcceptReport($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $report_id = $data['report_id'] ?? '';
    $contractor_id = $data['contractor_id'] ?? '';
    $contractor_name = $data['contractor_name'] ?? '';
    
    if (empty($report_id) || empty($contractor_id)) {
        sendResponse(false, 'البيانات غير مكتملة');
    }
    
    $stmt = $pdo->prepare("
        UPDATE reports 
        SET status = 'in-progress', 
            contractor_id = ?, 
            contractor_name = ?,
            accepted_at = NOW()
        WHERE report_id = ? AND status = 'pending'
    ");
    
    $stmt->execute([$contractor_id, $contractor_name, $report_id]);
    
    if ($stmt->rowCount() > 0) {
        sendResponse(true, 'تم قبول البلاغ بنجاح');
    } else {
        sendResponse(false, 'البلاغ غير متاح أو تم قبوله مسبقاً');
    }
}

// إتمام بلاغ
function handleCompleteReport($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $report_id = $data['report_id'] ?? '';
    $before_image = $data['before_image'] ?? '';
    $after_image = $data['after_image'] ?? '';
    $contractor_id = $data['contractor_id'] ?? '';
    
    if (empty($report_id) || empty($before_image) || empty($after_image)) {
        sendResponse(false, 'جميع الحقول مطلوبة');
    }
    
    $stmt = $pdo->prepare("
        UPDATE reports 
        SET status = 'completed', 
            before_image = ?, 
            after_image = ?,
            completed_at = NOW()
        WHERE report_id = ? AND contractor_id = ?
    ");
    
    $stmt->execute([$before_image, $after_image, $report_id, $contractor_id]);
    
    if ($stmt->rowCount() > 0) {
        // إضافة 10 نقاط للمقاول
        $stmt = $pdo->prepare("UPDATE users SET points = points + 10 WHERE user_id = ?");
        $stmt->execute([$contractor_id]);
        
        sendResponse(true, 'تم إتمام البلاغ بنجاح');
    } else {
        sendResponse(false, 'فشل إتمام البلاغ');
    }
}

// إخفاء بلاغ
function handleHideReport($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $user_id = $data['user_id'] ?? '';
    $report_id = $data['report_id'] ?? '';
    
    if (empty($user_id) || empty($report_id)) {
        sendResponse(false, 'البيانات غير مكتملة');
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO hidden_reports (user_id, report_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $report_id]);
        sendResponse(true, 'تم إخفاء البلاغ');
    } catch (PDOException $e) {
        // إذا كان مخفي مسبقاً
        sendResponse(true, 'البلاغ مخفي بالفعل');
    }
}

// حذف بلاغ (للإدارة)
function handleDeleteReport($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $report_id = $data['report_id'] ?? '';
    
    if (empty($report_id)) {
        sendResponse(false, 'معرف البلاغ مطلوب');
    }
    
    $stmt = $pdo->prepare("DELETE FROM reports WHERE report_id = ?");
    $stmt->execute([$report_id]);
    
    sendResponse(true, 'تم حذف البلاغ بنجاح');
}

// الحصول على قائمة من أخفى البلاغ
function getHiddenBy($pdo, $report_id) {
    $stmt = $pdo->prepare("SELECT user_id FROM hidden_reports WHERE report_id = ?");
    $stmt->execute([$report_id]);
    $hidden = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return $hidden;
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
