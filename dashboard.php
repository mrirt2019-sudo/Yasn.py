<?php
session_start();

// التحقق من هوية المطور
$admin_password = 'YASIN_ADMIN_123';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    }
}

if (!isset($_SESSION['admin_logged_in'])) {
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>لوحة تحكم YASIN.PY</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Cairo', sans-serif;
            }
            
            body {
                background: linear-gradient(135deg, #0A1929 0%, #1a3a5f 100%);
                color: white;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                direction: rtl;
            }
            
            .login-container {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 2rem;
                border-radius: 12px;
                width: 90%;
                max-width: 400px;
                border: 1px solid rgba(48, 105, 152, 0.3);
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            }
            
            h1 {
                text-align: center;
                margin-bottom: 2rem;
                color: #FFD43B;
            }
            
            .form-group {
                margin-bottom: 1.5rem;
            }
            
            label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 600;
            }
            
            input {
                width: 100%;
                padding: 0.75rem;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 6px;
                color: white;
                font-size: 1rem;
            }
            
            input:focus {
                outline: none;
                border-color: #306998;
            }
            
            button {
                width: 100%;
                padding: 1rem;
                background: #306998;
                color: white;
                border: none;
                border-radius: 6px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            button:hover {
                background: #FFD43B;
                color: #0A1929;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h1><i class="fas fa-lock"></i> لوحة تحكم المطور</h1>
            <form method="POST">
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">تسجيل الدخول</button>
            </form>
            <p style="text-align: center; margin-top: 1rem; color: rgba(255, 255, 255, 0.7);">
                المطور: @YASIN_VIPXIT
            </p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// لوحة التحكم الرئيسية
$subscriptions_file = 'subscriptions.json';
$chat_logs_file = 'chat_logs.txt';

// قراءة البيانات
$subscriptions = [];
if (file_exists($subscriptions_file)) {
    $subscriptions = json_decode(file_get_contents($subscriptions_file), true);
}

$chat_logs = '';
if (file_exists($chat_logs_file)) {
    $chat_logs = file_get_contents($chat_logs_file);
}

// معالجة الإجراءات
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'create_token') {
        $user_id = $_GET['user_id'] ?? '';
        $plan = $_GET['plan'] ?? 'pro';
        
        if (!empty($user_id)) {
            $token = "YASIN_" . strtoupper(bin2hex(random_bytes(4))) . "_" . $user_id;
            
            $subscriptions[$user_id] = [
                'active' => true,
                'plan' => $plan,
                'token' => $token,
                'created' => date('Y-m-d H:i:s'),
                'expires' => date('Y-m-d H:i:s', strtotime("+1 month"))
            ];
            
            file_put_contents($subscriptions_file, json_encode($subscriptions, JSON_PRETTY_PRINT));
            
            header('Location: dashboard.php?success=تم إنشاء الرمز بنجاح');
            exit;
        }
    }
    
    elseif ($_GET['action'] === 'delete_user') {
        $user_id = $_GET['user_id'] ?? '';
        
        if (isset($subscriptions[$user_id])) {
            unset($subscriptions[$user_id]);
            file_put_contents($subscriptions_file, json_encode($subscriptions, JSON_PRETTY_PRINT));
            
            header('Location: dashboard.php?success=تم حذف المستخدم بنجاح');
            exit;
        }
    }
    
    elseif ($_GET['action'] === 'logout') {
        session_destroy();
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم YASIN.PY</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #306998;
            --secondary-color: #FFD43B;
            --dark-color: #0A1929;
            --light-color: #F8F9FA;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0A1929 0%, #1a3a5f 100%);
            color: var(--light-color);
            min-height: 100vh;
            direction: rtl;
        }
        
        .dashboard {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header h1 {
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logout-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #d32f2f;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .stat-card p {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        @media (max-width: 1024px) {
            .sections {
                grid-template-columns: 1fr;
            }
        }
        
        .section-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
        
        .section-header {
            background: rgba(48, 105, 152, 0.2);
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-body {
            padding: 1rem;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .users-table th,
        .users-table td {
            padding: 0.75rem;
            text-align: right;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .users-table th {
            background: rgba(0, 0, 0, 0.2);
            color: var(--secondary-color);
        }
        
        .btn-action {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            margin: 0 2px;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            background: var(--secondary-color);
            color: var(--dark-color);
        }
        
        .btn-delete {
            background: var(--danger-color);
        }
        
        .create-form {
            background: rgba(0, 0, 0, 0.2);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            color: white;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .btn-submit {
            background: var(--secondary-color);
            color: var(--dark-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background: #ffed99;
        }
        
        .logs {
            white-space: pre-wrap;
            font-family: monospace;
            font-size: 0.9rem;
            line-height: 1.5;
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem;
            border-radius: 6px;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.5);
            color: #4CAF50;
        }
        
        .footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1><i class="fas fa-cogs"></i> لوحة تحكم YASIN.PY</h1>
            <button class="logout-btn" onclick="window.location.href='dashboard.php?action=logout'">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </button>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <h3>عدد المشتركين</h3>
                <p><?php echo count($subscriptions); ?></p>
            </div>
            <div class="stat-card">
                <h3>المشتركون النشطون</h3>
                <p>
                    <?php
                    $active = 0;
                    foreach ($subscriptions as $user) {
                        if ($user['active'] && strtotime($user['expires']) > time()) {
                            $active++;
                        }
                    }
                    echo $active;
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>إجمالي الإيرادات</h3>
                <p>
                    <?php
                    $revenue = 0;
                    foreach ($subscriptions as $user) {
                        if ($user['plan'] === 'pro') $revenue += 5;
                        elseif ($user['plan'] === 'premium') $revenue += 10;
                    }
                    echo "$" . $revenue;
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>المطور</h3>
                <p>@YASIN_VIPXIT</p>
            </div>
        </div>
        
        <div class="sections">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-users"></i> إدارة المشتركين</h3>
                </div>
                <div class="section-body">
                    <div class="create-form">
                        <form method="GET">
                            <input type="hidden" name="action" value="create_token">
                            <div class="form-group">
                                <label for="user_id">معرف المستخدم:</label>
                                <input type="text" id="user_id" name="user_id" required placeholder="مثال: 123456789">
                            </div>
                            <div class="form-group">
                                <label for="plan">خطة الاشتراك:</label>
                                <select id="plan" name="plan" required>
                                    <option value="pro">محترف (5$)</option>
                                    <option value="premium">متميز (10$)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-submit">إنشاء رمز جديد</button>
                        </form>
                    </div>
                    
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>المستخدم</th>
                                <th>الخطة</th>
                                <th>الرمز</th>
                                <th>ينتهي في</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subscriptions as $user_id => $user): ?>
                            <tr>
                                <td><?php echo $user_id; ?></td>
                                <td>
                                    <span style="color: <?php echo $user['plan'] === 'premium' ? '#FFD43B' : '#4CAF50'; ?>">
                                        <?php echo $user['plan']; ?>
                                    </span>
                                </td>
                                <td><code><?php echo $user['token']; ?></code></td>
                                <td><?php echo $user['expires']; ?></td>
                                <td>
                                    <button class="btn-action btn-delete" 
                                            onclick="if(confirm('هل أنت متأكد من حذف هذا المستخدم؟')) window.location.href='dashboard.php?action=delete_user&user_id=<?php echo $user_id; ?>'">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-history"></i> سجل المحادثات</h3>
                </div>
                <div class="section-body">
                    <div class="logs">
                        <?php echo htmlspecialchars($chat_logs); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>تم التطوير بواسطة @YASIN_VIPXIT | YASIN.PY &copy; 2023</p>
            <p>تواصل مع المطور: <a href="https://t.me/YASIN_VIPXIT" style="color: #0088cc;">@YASIN_VIPXIT على تيليجرام</a></p>
        </div>
    </div>
</body>
</html>