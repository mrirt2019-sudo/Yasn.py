<?php
header('Content-Type: application/json');

$subscriptions_file = 'subscriptions.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'check_token') {
        $token = $_POST['token'] ?? '';
        
        if (file_exists($subscriptions_file)) {
            $data = json_decode(file_get_contents($subscriptions_file), true);
            
            foreach ($data as $user_id => $user_data) {
                if ($user_data['token'] === $token && $user_data['active']) {
                    // التحقق من انتهاء الصلاحية
                    if (strtotime($user_data['expires']) > time()) {
                        echo json_encode([
                            'valid' => true,
                            'plan' => $user_data['plan'],
                            'expires' => $user_data['expires'],
                            'username' => 'مستخدم مميز'
                        ]);
                        exit;
                    }
                }
            }
        }
        
        echo json_encode(['valid' => false]);
        exit;
    }
    
    elseif ($action === 'create_subscription') {
        // هذا للاستخدام من قبل المطور فقط
        $admin_key = $_POST['admin_key'] ?? '';
        $user_id = $_POST['user_id'] ?? '';
        $plan = $_POST['plan'] ?? 'pro';
        
        if ($admin_key !== 'YASIN_ADMIN_123') {
            echo json_encode(['error' => 'غير مصرح']);
            exit;
        }
        
        if (empty($user_id)) {
            echo json_encode(['error' => 'معرف المستخدم مطلوب']);
            exit;
        }
        
        $data = [];
        if (file_exists($subscriptions_file)) {
            $data = json_decode(file_get_contents($subscriptions_file), true);
        }
        
        $token = "YASIN_" . strtoupper(bin2hex(random_bytes(4))) . "_" . $user_id;
        
        $data[$user_id] = [
            'active' => true,
            'plan' => $plan,
            'token' => $token,
            'created' => date('Y-m-d H:i:s'),
            'expires' => date('Y-m-d H:i:s', strtotime("+1 month"))
        ];
        
        file_put_contents($subscriptions_file, json_encode($data, JSON_PRETTY_PRINT));
        
        echo json_encode([
            'success' => true,
            'token' => $token,
            'message' => 'تم إنشاء الاشتراك بنجاح'
        ]);
        exit;
    }
}

echo json_encode(['error' => 'طلب غير صالح']);
?>