/**
 * ملف الاتصال بالـ API
 * API Connection Module
 */

// عنوان الـ API الأساسي
const API_BASE_URL = window.location.origin + '/api';

// دالة مساعدة لإرسال الطلبات
async function apiRequest(endpoint, options = {}) {
    try {
        const response = await fetch(`${API_BASE_URL}/${endpoint}`, {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });
        
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('API Error:', error);
        return {
            success: false,
            message: 'خطأ في الاتصال بالخادم'
        };
    }
}

// ===============================
// دوال المصادقة
// ===============================

// تسجيل الدخول
async function login(email, password) {
    return await apiRequest('auth.php?action=login', {
        method: 'POST',
        body: JSON.stringify({ email, password })
    });
}

// تسجيل حساب جديد
async function register(userData) {
    return await apiRequest('auth.php?action=register', {
        method: 'POST',
        body: JSON.stringify(userData)
    });
}

// الحصول على بيانات مستخدم
async function getUser(user_id) {
    return await apiRequest(`auth.php?action=get_user&user_id=${user_id}`);
}

// تحديث بيانات مستخدم
async function updateUser(user_id, fullname, phone) {
    return await apiRequest('auth.php?action=update_user', {
        method: 'POST',
        body: JSON.stringify({ user_id, fullname, phone })
    });
}

// الحصول على جميع المستخدمين (للإدارة)
async function getAllUsers() {
    return await apiRequest('auth.php?action=get_all_users');
}

// حذف مستخدم (للإدارة)
async function deleteUser(user_id) {
    return await apiRequest('auth.php?action=delete_user', {
        method: 'POST',
        body: JSON.stringify({ user_id })
    });
}

// ===============================
// دوال البلاغات
// ===============================

// إنشاء بلاغ جديد
async function createReport(reportData) {
    return await apiRequest('reports.php?action=create', {
        method: 'POST',
        body: JSON.stringify(reportData)
    });
}

// الحصول على جميع البلاغات
async function getAllReports() {
    return await apiRequest('reports.php?action=get_all');
}

// الحصول على بلاغات مواطن
async function getReportsByCitizen(citizen_id) {
    return await apiRequest(`reports.php?action=get_by_citizen&citizen_id=${citizen_id}`);
}

// الحصول على البلاغات المتاحة (للمقاولين)
async function getAvailableReports(contractor_id) {
    return await apiRequest(`reports.php?action=get_available&contractor_id=${contractor_id}`);
}

// الحصول على بلاغات مقاول
async function getReportsByContractor(contractor_id) {
    return await apiRequest(`reports.php?action=get_by_contractor&contractor_id=${contractor_id}`);
}

// قبول بلاغ
async function acceptReport(report_id, contractor_id, contractor_name) {
    return await apiRequest('reports.php?action=accept', {
        method: 'POST',
        body: JSON.stringify({ report_id, contractor_id, contractor_name })
    });
}

// إتمام بلاغ
async function completeReport(report_id, contractor_id, before_image, after_image) {
    return await apiRequest('reports.php?action=complete', {
        method: 'POST',
        body: JSON.stringify({ report_id, contractor_id, before_image, after_image })
    });
}

// إخفاء بلاغ
async function hideReport(user_id, report_id) {
    return await apiRequest('reports.php?action=hide', {
        method: 'POST',
        body: JSON.stringify({ user_id, report_id })
    });
}

// حذف بلاغ (للإدارة)
async function deleteReport(report_id) {
    return await apiRequest('reports.php?action=delete', {
        method: 'POST',
        body: JSON.stringify({ report_id })
    });
}

// ===============================
// دوال الشكاوى
// ===============================

// إنشاء شكوى
async function createComplaint(complaintData) {
    return await apiRequest('complaints.php?action=create', {
        method: 'POST',
        body: JSON.stringify(complaintData)
    });
}

// الحصول على جميع الشكاوى (للإدارة)
async function getAllComplaints() {
    return await apiRequest('complaints.php?action=get_all');
}

// حل شكوى (للإدارة)
async function resolveComplaint(complaint_id) {
    return await apiRequest('complaints.php?action=resolve', {
        method: 'POST',
        body: JSON.stringify({ complaint_id })
    });
}

// ===============================
// دوال المستخدم الحالي
// ===============================

// الحصول على المستخدم الحالي من localStorage
function getCurrentUser() {
    const userStr = localStorage.getItem('currentUser');
    return userStr ? JSON.parse(userStr) : null;
}

// حفظ المستخدم الحالي في localStorage
function setCurrentUser(user) {
    localStorage.setItem('currentUser', JSON.stringify(user));
}

// حذف المستخدم الحالي (تسجيل خروج)
function clearCurrentUser() {
    localStorage.removeItem('currentUser');
}

// التحقق من تسجيل الدخول
function isLoggedIn() {
    return getCurrentUser() !== null;
}

// التحقق من نوع المستخدم
function checkUserRole(requiredRole) {
    const user = getCurrentUser();
    if (!user) {
        window.location.href = 'login.html';
        return false;
    }
    if (user.role !== requiredRole) {
        alert('ليس لديك صلاحية الوصول لهذه الصفحة');
        window.location.href = 'index.html';
        return false;
    }
    return true;
}

// ===============================
// دوال رفع الصور
// ===============================

// تحويل الصورة إلى Base64
function imageToBase64(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = reject;
        reader.readAsDataURL(file);
    });
}

// رفع صورة وإرجاع Base64
async function uploadImage(fileInput) {
    const file = fileInput.files[0];
    if (!file) return null;
    
    // التحقق من نوع الملف
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!allowedTypes.includes(file.type)) {
        throw new Error('نوع الملف غير مدعوم. الرجاء اختيار صورة (JPG, PNG, GIF)');
    }
    
    // التحقق من حجم الملف (5MB)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
        throw new Error('حجم الملف كبير جداً. الحد الأقصى 5MB');
    }
    
    return await imageToBase64(file);
}

// ===============================
// دوال مساعدة
// ===============================

// عرض رسالة للمستخدم
function showMessage(message, type = 'info') {
    alert(message);
}

// تنسيق التاريخ
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-SA', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// تنسيق حالة البلاغ
function formatStatus(status) {
    const statusMap = {
        'pending': 'قيد الانتظار',
        'in-progress': 'قيد التنفيذ',
        'completed': 'مكتمل'
    };
    return statusMap[status] || status;
}

// الحصول على لون الحالة
function getStatusColor(status) {
    const colorMap = {
        'pending': '#fbbf24',
        'in-progress': '#3b82f6',
        'completed': '#22c55e'
    };
    return colorMap[status] || '#6b7280';
}

// ===============================
// تصدير الدوال للاستخدام العام
// ===============================

window.API = {
    // Auth
    login,
    register,
    getUser,
    updateUser,
    getAllUsers,
    deleteUser,
    
    // Reports
    createReport,
    getAllReports,
    getReportsByCitizen,
    getAvailableReports,
    getReportsByContractor,
    acceptReport,
    completeReport,
    hideReport,
    deleteReport,
    
    // Complaints
    createComplaint,
    getAllComplaints,
    resolveComplaint,
    
    // User
    getCurrentUser,
    setCurrentUser,
    clearCurrentUser,
    isLoggedIn,
    checkUserRole,
    
    // Upload
    uploadImage,
    imageToBase64,
    
    // Helpers
    showMessage,
    formatDate,
    formatStatus,
    getStatusColor
};

console.log('✅ API Module Loaded');
