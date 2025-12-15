<?php
header('Content-Type: application/json');

$telegram_bot_token = "8507470118:AAGXiWwxQyWkdIToAZFZSta2GmLetxos2-A";
$admin_id = "6808885369";

// ملف قاعدة بيانات بسيط (يمكن استبداله بقاعدة بيانات حقيقية)
$subscriptions_file = 'subscriptions.json';

// قراءة الطلب من تيليجرام
$content = file_get_contents("php://input");
$update = json_decode($content, true);

if (!$update) {
    exit;
}

// معالجة الرسالة
if (isset($update["message"])) {
    $message = $update["message"];
    $chat_id = $message["chat"]["id"];
    $text = $message["text"] ?? '';
    $user_id = $message["from"]["id"];
    $username = $message["from"]["username"] ?? "مستخدم";

    // الأوامر
    if ($text === "/start") {
        sendMessage($chat_id, "مرحباً بك في بوت YASIN.PY! 👨‍💻\n\nاستخدم /subscribe للاشتراك في الخدمة.\nاستخدم /mytoken لمعرفة رمز الدخول الخاص بك.\n\nالمطور: @YASIN_VIPXIT");
    }
    
    elseif ($text === "/subscribe") {
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => 'اشتراك شهري (5$)', 'callback_data' => 'sub_monthly'],
                    ['text' => 'اشتراك سنوي (50$)', 'callback_data' => 'sub_yearly']
                ],
                [
                    ['text' => 'المطور @YASIN_VIPXIT', 'url' => 'https://t.me/YASIN_VIPXIT']
                ]
            ]
        ];
        
        sendMessage($chat_id, "اختر خطة الاشتراك المناسبة لك:", $keyboard);
    }
    
    elseif ($text === "/mytoken") {
        $token = getUserToken($user_id);
        
        if ($token) {
            sendMessage($chat_id, "رمز الدخول الخاص بك هو:\n\n`$token`\n\nاستخدم هذا الرمز في موقع YASIN.PY للوصول إلى حسابك المميز.", null, true);
        } else {
            sendMessage($chat_id, "ليس لديك اشتراك نشط. استخدم /subscribe للاشتراك.");
        }
    }
    
    elseif (strpos($text, "/activate") === 0) {
        // هذا الأمر للإدارة فقط
        if ($user_id == $admin_id) {
            $parts = explode(" ", $text);
            if (count($parts) === 3) {
                $target_user = $parts[1];
                $plan = $parts[2];
                
                $token = activateSubscription($target_user, $plan);
                sendMessage($chat_id, "تم تفعيل الاشتراك!\n\nالمستخدم: $target_user\nالخطة: $plan\nالرمز: $token");
            }
        }
    }
}

// معالجة Callback Queries
if (isset($update["callback_query"])) {
    $callback = $update["callback_query"];
    $data = $callback["data"];
    $chat_id = $callback["message"]["chat"]["id"];
    $user_id = $callback["from"]["id"];
    
    if ($data === "sub_monthly") {
        sendMessage($chat_id, "لإكمال الاشتراك الشهري (5$):\n\n1. أرسل المبلغ إلى معرف: 6808885369\n2. أرسل إيصال الدفع إلى @YASIN_VIPXIT\n3. ستصلك رسالة بالرمز عند التأكيد");
    }
    
    elseif ($data === "sub_yearly") {
        sendMessage($chat_id, "لإكمال الاشتراك السنوي (50$):\n\n1. أرسل المبلغ إلى معرف: 6808885369\n2. أرسل إيصال الدفع إلى @YASIN_VIPXIT\n3. ستصلك رسالة بالرمز عند التأكيد");
    }
    
    // إجابة على callback
    answerCallbackQuery($callback["id"]);
}

// وظائف مساعدة
function sendMessage($chat_id, $text, $keyboard = null, $parse_mode = null) {
    global $telegram_bot_token;
    
    $url = "https://api.telegram.org/bot$telegram_bot_token/sendMessage";
    $data = [
        'chat_id' => $chat_id,
        'text' => $text
    ];
    
    if ($keyboard) {
        $data['reply_markup'] = json_encode($keyboard);
    }
    
    if ($parse_mode) {
        $data['parse_mode'] = 'Markdown';
    }
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    file_get_contents($url, false, $context);
}

function answerCallbackQuery($callback_id) {
    global $telegram_bot_token;
    
    $url = "https://api.telegram.org/bot$telegram_bot_token/answerCallbackQuery";
    $data = ['callback_query_id' => $callback_id];
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    file_get_contents($url, false, $context);
}

function getUserToken($user_id) {
    global $subscriptions_file;
    
    if (!file_exists($subscriptions_file)) {
        return false;
    }
    
    $data = json_decode(file_get_contents($subscriptions_file), true);
    
    if (isset($data[$user_id]) && $data[$user_id]['active']) {
        return $data[$user_id]['token'];
    }
    
    return false;
}

function activateSubscription($user_id, $plan) {
    global $subscriptions_file;
    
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
    
    // إرسال رسالة للمستخدم برمزه
    $message = "🎉 تم تفعيل اشتراكك في YASIN.PY!\n\n";
    $message .= "رمز الدخول الخاص بك:\n`$token`\n\n";
    $message .= "استخدم هذا الرمز في موقع YASIN.PY\n";
    $message .= "الخطة: $plan\n";
    $message .= "ينتهي في: " . date('Y-m-d', strtotime("+1 month"));
    
    sendMessage($user_id, $message, null, true);
    
    return $token;
}
?>