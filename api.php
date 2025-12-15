<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// بيانات الإعدادات
$telegram_bot_token = "8507470118:AAGXiWwxQyWkdIToAZFZSta2GmLetxos2-A";
$telegram_chat_id = "6808885369";
$admin_id = "@YASIN_VIPXIT";

// معالجة طلبات POST فقط
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $question = $input['question'] ?? '';
    $userId = $input['userId'] ?? 'guest';
    $subscription = $input['subscription'] ?? 'free';
    
    if (empty($question)) {
        echo json_encode(['error' => 'لم يتم تقديم سؤال']);
        exit;
    }
    
    // توليد رد ذكي بناءً على السؤال
    $response = generateAIResponse($question, $subscription);
    
    // تسجيل السؤال في سجل (يمكن تطويره لقاعدة بيانات)
    logQuestion($userId, $question, $response);
    
    // إذا كان المستخدم مشتركاً مدفوعاً، إرسال إشعار للتليجرام
    if ($subscription !== 'free') {
        sendTelegramNotification($userId, $question);
    }
    
    echo json_encode(['response' => $response]);
    exit;
}

// وظيفة توليد رد الذكاء الاصطناعي
function generateAIResponse($question, $subscription) {
    // كلمات مفتاحية للبايثون
    $python_keywords = [
        'list' => 'القوائم (Lists) في بايثون هي هياكل بيانات قابلة للتغيير وتخزن عناصر متسلسلة.',
        'tuple' => 'الصفوف (Tuples) تشبه القوائم لكنها غير قابلة للتغيير بعد الإنشاء.',
        'dictionary' => 'القواميس (Dictionaries) تخزن بيانات على شكل أزواج مفتاح-قيمة.',
        'function' => 'الدوال (Functions) كتل كود قابلة لإعادة الاستخدام.',
        'class' => 'الصفوف (Classes) هي أساس البرمجة كائنية التوجه في بايثون.',
        'loop' => 'الحلقات (Loops) تستخدم لتكرار تنفيذ كتلة من الكود.',
        'import' => 'استيراد المكتبات (Import) يسمح باستخدام وظائف إضافية.',
        'error' => 'معالجة الأخطاء (Error Handling) تستخدم try-except blocks.',
        'decorator' => 'المزخرفات (Decorators) تعدل سلوك الدوال.',
        'generator' => 'المولدات (Generators) تُرجع قيمة واحدة في كل مرة.'
    ];
    
    // تحويل السؤال إلى حروف صغيرة للبحث
    $lower_question = strtolower($question);
    
    // البحث عن كلمات مفتاحية
    foreach ($python_keywords as $keyword => $explanation) {
        if (strpos($lower_question, $keyword) !== false) {
            $base_response = $explanation . "\n\n";
            
            // إضافة أمثلة للمشتركين المميزين
            if ($subscription !== 'free') {
                $examples = [
                    'list' => "مثال:\n```python\nmy_list = [1, 2, 3, 'python', True]\nprint(my_list[3])  # 'python'\nmy_list.append(4)  # إضافة عنصر\n```",
                    'tuple' => "مثال:\n```python\nmy_tuple = (1, 2, 3, 'python')\n# my_tuple[0] = 5  # خطأ! الصفوف غير قابلة للتغيير\nprint(my_tuple[3])  # 'python'\n```",
                    'dictionary' => "مثال:\n```python\nstudent = {'name': 'أحمد', 'age': 20, 'major': 'CS'}\nprint(student['name'])  # 'أحمد'\nstudent['grade'] = 'A'  # إضافة مفتاح جديد\n```"
                ];
                
                if (isset($examples[$keyword])) {
                    $base_response .= $examples[$keyword];
                }
            }
            
            return $base_response . "\n\nتم التطوير بواسطة @YASIN_VIPXIT - YASIN.PY";
        }
    }
    
    // رد افتراضي مع أمثلة كود للمشتركين المميزين
    $default_responses = [
        "سؤالك مهم عن البايثون. بشكل عام، أنصحك بـ:\n1. قراءة التوثيق الرسمي لبايثون\n2. تجربة الكود خطوة بخطوة\n3. استخدام print() لتصحيح الأخطاء\n\nلتلقي مساعدة أكثر تفصيلاً، يرجى ترقية حسابك.",
        "لحل مشكلتك في البايثون، يمكنك استخدام:\n- المكتبات القياسية مثل os, sys, math\n- بيئات التطوير مثل PyCharm أو VS Code\n- منصات مثل Stack Overflow للأسئلة\n\nلمساعدة متقدمة، اشترك في الخطة المميزة."
    ];
    
    $response = $default_responses[array_rand($default_responses)];
    
    // إضافة مثال كود للمشتركين المدفوعين
    if ($subscription !== 'free') {
        $code_examples = [
            "\n\nمثال عملي:\n```python\n# حساب الأعداد الأولية\ndef primes_up_to(n):\n    primes = []\n    for num in range(2, n+1):\n        is_prime = True\n        for i in range(2, int(num**0.5) + 1):\n            if num % i == 0:\n                is_prime = False\n                break\n        if is_prime:\n            primes.append(num)\n    return primes\n\nprint(primes_up_to(20))\n```",
            "\n\nمثال على class:\n```python\nclass Student:\n    def __init__(self, name, age):\n        self.name = name\n        self.age = age\n    \n    def display(self):\n        return f'الاسم: {self.name}, العمر: {self.age}'\n\n# استخدام\ns1 = Student('أحمد', 20)\nprint(s1.display())\n```"
        ];
        
        $response .= $code_examples[array_rand($code_examples)];
    }
    
    return $response . "\n\nتم التطوير بواسطة @YASIN_VIPXIT - YASIN.PY";
}

// تسجيل السؤال في السجل
function logQuestion($userId, $question, $response) {
    $log_file = 'chat_logs.txt';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] User: $userId\nQ: $question\nA: " . substr($response, 0, 100) . "...\n\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

// إرسال إشعار للتليجرام
function sendTelegramNotification($userId, $question) {
    global $telegram_bot_token, $telegram_chat_id;
    
    $message = "سؤال جديد من مستخدم مميز:\n\n";
    $message .= "المستخدم: $userId\n";
    $message .= "السؤال: " . substr($question, 0, 200) . "...\n\n";
    $message .= "تاريخ: " . date('Y-m-d H:i:s');
    
    $url = "https://api.telegram.org/bot$telegram_bot_token/sendMessage";
    $data = [
        'chat_id' => $telegram_chat_id,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    @file_get_contents($url, false, $context);
}

// إذا كان الطلب غير POST
echo json_encode(['error' => 'طريقة غير مسموحة']);
?>