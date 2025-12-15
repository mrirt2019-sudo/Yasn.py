document.addEventListener('DOMContentLoaded', function() {
    // عناصر DOM
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');
    const clearChatBtn = document.getElementById('clearChat');
    const loginBtn = document.getElementById('loginBtn');
    const loginModal = document.getElementById('loginModal');
    const upgradeBtn = document.getElementById('upgradeBtn');
    const upgradeModal = document.getElementById('upgradeModal');
    const closeModals = document.querySelectorAll('.close-modal');
    const submitLogin = document.getElementById('submitLogin');
    const proSubscribeBtn = document.getElementById('proSubscribe');
    const premiumSubscribeBtn = document.getElementById('premiumSubscribe');
    const getTokenBtn = document.getElementById('getTokenBtn');
    const goToTelegramBtn = document.getElementById('goToTelegram');
    const openTelegramBtn = document.getElementById('openTelegram');
    const startChatBtn = document.getElementById('startChat');
    const tokenCount = document.getElementById('tokenCount');
    const userStatus = document.getElementById('userStatus');
    const username = document.getElementById('username');
    
    // بيانات المستخدم
    let user = {
        loggedIn: false,
        subscription: 'free',
        tokens: 10,
        username: 'زائر'
    };
    
    // تاريخ المحادثة
    let chatHistory = [];
    
    // تهيئة المحادثة
    function initChat() {
        const welcomeMessage = {
            sender: 'bot',
            text: 'مرحباً! أنا مساعدك الخاص للبرمجة بلغة بايثون. كيف يمكنني مساعدتك اليوم؟ يمكنك أن تسألني عن أي شيء يتعلق بالبايثون: كتابة كود، تصحيح أخطاء، شرح مفاهيم، أو حتى مشاريع متقدمة.',
            time: new Date().toLocaleTimeString('ar-EG')
        };
        
        chatHistory.push(welcomeMessage);
        updateChatDisplay();
    }
    
    // تحديث عرض المحادثة
    function updateChatDisplay() {
        chatMessages.innerHTML = '';
        
        chatHistory.forEach(msg => {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${msg.sender}`;
            
            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.innerHTML = `<i class="fas fa-${msg.sender === 'bot' ? 'robot' : 'user'}"></i>`;
            
            const content = document.createElement('div');
            content.className = 'message-content';
            
            const sender = document.createElement('div');
            sender.className = 'message-sender';
            sender.textContent = msg.sender === 'bot' ? 'YASIN.PY' : 'أنت';
            
            const text = document.createElement('div');
            text.className = 'message-text';
            
            // معالجة الكود المميز
            if (msg.text.includes('```')) {
                const parts = msg.text.split('```');
                parts.forEach((part, index) => {
                    if (index % 2 === 1) {
                        // هذا كود
                        const codeBlock = document.createElement('pre');
                        codeBlock.className = 'code-block';
                        codeBlock.textContent = part;
                        text.appendChild(codeBlock);
                    } else {
                        // هذا نص عادي
                        const textNode = document.createTextNode(part);
                        text.appendChild(textNode);
                    }
                });
            } else {
                text.textContent = msg.text;
            }
            
            const time = document.createElement('div');
            time.className = 'message-time';
            time.textContent = msg.time;
            
            content.appendChild(sender);
            content.appendChild(text);
            content.appendChild(time);
            
            messageDiv.appendChild(avatar);
            messageDiv.appendChild(content);
            
            chatMessages.appendChild(messageDiv);
        });
        
        // التمرير إلى الأسفل
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // إرسال رسالة
    function sendMessage() {
        const text = messageInput.value.trim();
        if (!text) return;
        
        if (!user.loggedIn && user.tokens <= 0) {
            showNotification('لقد استنفدت طلباتك المجانية. يرجى الاشتراك للحصول على المزيد.', 'error');
            return;
        }
        
        // إضافة رسالة المستخدم
        const userMessage = {
            sender: 'user',
            text: text,
            time: new Date().toLocaleTimeString('ar-EG')
        };
        
        chatHistory.push(userMessage);
        updateChatDisplay();
        
        // مسح حقل الإدخال
        messageInput.value = '';
        
        // تحديث الرصيد
        if (user.subscription === 'free') {
            user.tokens--;
            updateUserInfo();
        }
        
        // عرض رسالة الانتظار
        const waitingMessage = {
            sender: 'bot',
            text: 'جاري معالجة سؤالك...',
            time: new Date().toLocaleTimeString('ar-EG')
        };
        
        chatHistory.push(waitingMessage);
        updateChatDisplay();
        
        // إرسال السؤال إلى الخادم
        setTimeout(() => {
            // حذف رسالة الانتظار
            chatHistory.pop();
            
            // الحصول على الرد
            getAIResponse(text).then(response => {
                const botMessage = {
                    sender: 'bot',
                    text: response,
                    time: new Date().toLocaleTimeString('ar-EG')
                };
                
                chatHistory.push(botMessage);
                updateChatDisplay();
            });
        }, 1500);
    }
    
    // الحصول على رد الذكاء الاصطناعي
    async function getAIResponse(question) {
        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    question: question,
                    userId: user.loggedIn ? user.id : 'guest',
                    subscription: user.subscription
                })
            });
            
            const data = await response.json();
            return data.response || 'عذراً، حدث خطأ في معالجة سؤالك. يرجى المحاولة مرة أخرى.';
        } catch (error) {
            console.error('Error:', error);
            return generateFallbackResponse(question);
        }
    }
    
    // رد افتراضي في حالة فشل الاتصال
    function generateFallbackResponse(question) {
        const responses = [
            `بناءً على سؤالك عن "${question.substring(0, 50)}..."، في لغة بايثون يمكنك استخدام الدوال المدمجة مثل print() للإخراج و input() للإدخال.`,
            `بالنسبة لسؤالك عن البايثون، أنصحك بمراجعة توثيق بايثون الرسمي أو استخدام المكتبات المناسبة لمشروعك.`,
            `هذا سؤال مهم عن البايثون. هل يمكنك تقديم المزيد من التفاصيل حتى أتمكن من مساعدتك بشكل أفضل؟`,
            `في بايثون، يمكنك حل هذه المشكلة باستخدام الحلقات والتكرارات أو باستخدام دوال lambda إذا كانت العملية بسيطة.`,
            `للإجابة على سؤالك، تحتاج إلى استيراد المكتبات المناسبة أولاً باستخدام import ثم بناء الكود خطوة بخطوة.`
        ];
        
        return responses[Math.floor(Math.random() * responses.length)];
    }
    
    // تحديث معلومات المستخدم
    function updateUserInfo() {
        if (user.loggedIn) {
            username.textContent = user.username;
            userStatus.style.background = user.subscription === 'free' ? 'var(--danger-color)' : 'var(--success-color)';
            
            if (user.subscription === 'free') {
                tokenCount.textContent = `الرصيد: ${user.tokens} طلبات`;
                tokenCount.style.color = user.tokens < 5 ? 'var(--danger-color)' : 'var(--success-color)';
            } else {
                tokenCount.textContent = 'طلبات غير محدودة ✓';
                tokenCount.style.color = 'var(--success-color)';
            }
        } else {
            username.textContent = 'زائر';
            userStatus.style.background = 'var(--danger-color)';
            tokenCount.textContent = `الرصيد: ${user.tokens} طلبات`;
            tokenCount.style.color = user.tokens < 5 ? 'var(--danger-color)' : 'var(--success-color)';
        }
    }
    
    // تسجيل الدخول
    function login(token) {
        // محاكاة التحقق من الرمز
        if (token === 'YASIN123' || token === 'TESTTOKEN') {
            user.loggedIn = true;
            user.username = 'مستخدم متميز';
            user.subscription = token === 'YASIN123' ? 'pro' : 'free';
            user.tokens = token === 'YASIN123' ? 999 : 50;
            user.id = 'user_' + Date.now();
            
            localStorage.setItem('yasinpy_user', JSON.stringify(user));
            
            updateUserInfo();
            showNotification('تم تسجيل الدخول بنجاح!', 'success');
            loginModal.style.display = 'none';
            
            return true;
        }
        
        showNotification('رمز الدخول غير صحيح. يرجى المحاولة مرة أخرى.', 'error');
        return false;
    }
    
    // عرض الإشعارات
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // إضافة أنماط الإشعارات
    const notificationStyles = document.createElement('style');
    notificationStyles.textContent = `
        .notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(-100px);
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            color: white;
            font-weight: 600;
            z-index: 3000;
            transition: transform 0.3s ease;
            box-shadow: var(--box-shadow);
        }
        
        .notification.success {
            background: var(--success-color);
        }
        
        .notification.error {
            background: var(--danger-color);
        }
        
        .notification.show {
            transform: translateX(-50%) translateY(0);
        }
    `;
    document.head.appendChild(notificationStyles);
    
    // الأحداث
    sendBtn.addEventListener('click', sendMessage);
    
    messageInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    clearChatBtn.addEventListener('click', () => {
        chatHistory = [];
        initChat();
        showNotification('تم مسح المحادثة', 'success');
    });
    
    loginBtn.addEventListener('click', () => {
        loginModal.style.display = 'block';
    });
    
    upgradeBtn.addEventListener('click', () => {
        upgradeModal.style.display = 'block';
    });
    
    closeModals.forEach(btn => {
        btn.addEventListener('click', () => {
            loginModal.style.display = 'none';
            upgradeModal.style.display = 'none';
        });
    });
    
    window.addEventListener('click', (e) => {
        if (e.target === loginModal) {
            loginModal.style.display = 'none';
        }
        if (e.target === upgradeModal) {
            upgradeModal.style.display = 'none';
        }
    });
    
    submitLogin.addEventListener('click', () => {
        const token = document.getElementById('loginToken').value.trim();
        if (token) {
            login(token);
        }
    });
    
    proSubscribeBtn.addEventListener('click', () => {
        upgradeModal.style.display = 'block';
    });
    
    premiumSubscribeBtn.addEventListener('click', () => {
        upgradeModal.style.display = 'block';
    });
    
    getTokenBtn.addEventListener('click', () => {
        window.open('https://t.me/YASIN_VIP_BOT', '_blank');
    });
    
    goToTelegramBtn.addEventListener('click', () => {
        window.open('https://t.me/YASIN_VIP_BOT', '_blank');
    });
    
    openTelegramBtn.addEventListener('click', () => {
        window.open('https://t.me/YASIN_VIP_BOT', '_blank');
    });
    
    startChatBtn.addEventListener('click', () => {
        document.querySelector('.chat-section').scrollIntoView({ behavior: 'smooth' });
        messageInput.focus();
    });
    
    // الأزرار الإضافية
    document.getElementById('suggestCode').addEventListener('click', () => {
        const codeExamples = [
            '```python\n# حساب مجموع الأعداد من 1 إلى 10\nsum = 0\nfor i in range(1, 11):\n    sum += i\nprint(f"المجموع هو: {sum}")\n```',
            '```python\n# دالة للتحقق من إذا كان الرقم أولياً\ndef is_prime(n):\n    if n <= 1:\n        return False\n    for i in range(2, int(n**0.5) + 1):\n        if n % i == 0:\n            return False\n    return True\n\nprint(is_prime(17))  # True\n```',
            '```python\n# قراءة ملف وحساب عدد الكلمات\nwith open("file.txt", "r", encoding="utf-8") as file:\n    content = file.read()\n    words = content.split()\n    print(f"عدد الكلمات: {len(words)}")\n```'
        ];
        
        const randomCode = codeExamples[Math.floor(Math.random() * codeExamples.length)];
        messageInput.value = randomCode;
        showNotification('تم إدخال مثال كود في حقل النص', 'success');
    });
    
    document.getElementById('explainConcept').addEventListener('click', () => {
        const concepts = [
            'شرح لي مفهوم الـ List Comprehension في بايثون',
            'ما الفرق بين List و Tuple في بايثون؟',
            'كيف أعمل Decorator في بايثون؟',
            'شرح مفهوم الـ Generator functions'
        ];
        
        const randomConcept = concepts[Math.floor(Math.random() * concepts.length)];
        messageInput.value = randomConcept;
        showNotification('تم إدخال سؤال عن مفهوم في حقل النص', 'success');
    });
    
    // تحميل بيانات المستخدم من localStorage
    const savedUser = localStorage.getItem('yasinpy_user');
    if (savedUser) {
        user = JSON.parse(savedUser);
    }
    
    // تهيئة الموقع
    updateUserInfo();
    initChat();
    
    // إضافة تأثيرات للكود
    const style = document.createElement('style');
    style.textContent = `
        .code-block {
            background: rgba(0, 0, 0, 0.3);
            color: #f8f8f2;
            padding: 1rem;
            border-radius: 5px;
            overflow-x: auto;
            margin: 0.5rem 0;
            font-family: 'Courier New', monospace;
            border-left: 3px solid var(--secondary-color);
        }
        
        .code-block::-webkit-scrollbar {
            height: 5px;
        }
        
        .code-block::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .code-block::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 5px;
        }
    `;
    document.head.appendChild(style);
});