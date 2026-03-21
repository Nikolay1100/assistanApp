<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Демо-страница AI Ассистента</title>
    
    <!-- Стили нашего виджета -->
    <link rel="stylesheet" href="{{ asset('widget/widget.css') }}">
    
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; color: #1e293b; }
        .hero { height: 60vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; text-align: center; }
        .hero h1 { font-size: 3rem; margin-bottom: 1rem; }
        .content { max-width: 800px; margin: 40px auto; padding: 20px; line-height: 1.6; }
        .feature-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 30px; }
        .feature-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
    </style>
</head>
<body>

    <section class="hero">
        <div>
            <h1>Fitbot AI Demo</h1>
            <p>Это пример того, как виджет выглядит на живом сайте.</p>
        </div>
    </section>

    <div class="content">
        <h2>Как это работает?</h2>
        <p>Наш AI-ассистент встраивается с помощью простого JS-кода. Он автоматически подгружает историю сообщений и общается с бэкендом через API.</p>
        
        <div class="feature-grid">
            <div class="feature-card">
                <h3>Умные ответы</h3>
                <p>Использует бесплатную модель для ответов по фитнесу.</p>
            </div>
            <div class="feature-card">
                <h3>Запоминает всё</h3>
                <p>Контекст сохраняется в MySQL по внешнему ID пользователя.</p>
            </div>
        </div>

        <div class="embed-section" style="margin-top: 50px;">
            <h2>Widget Fitbot для сайта</h2>
            <p>Пример HTML страницы для интеграции. Виджет автоматически взаимодействует с доменом API, с которого он обслуживается.</p>
            <div style="background: #1e293b; color: #e2e8f0; padding: 20px; border-radius: 8px; font-family: monospace; overflow-x: auto; line-height: 1.5; white-space: pre-wrap;">&lt;!DOCTYPE html&gt;
&lt;html lang="ru"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;Мой Сайт с AI Ассистентом&lt;/title&gt;

    &lt;!-- Стили виджета лучше подключать в секции &lt;head&gt;, чтобы они загрузились заранее, но можно и в &lt;body&gt; --&gt;
    &lt;link rel="stylesheet" href="https://test.3d-printeri.ru/widget/widget.css"&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;!-- Контент твоего сайта --&gt;
&lt;header&gt;
    &lt;h1&gt;Добро пожаловать на мой сайт!&lt;/h1&gt;
&lt;/header&gt;

&lt;main&gt;
    &lt;p&gt;ИИ ассистент должен появиться в виде круглой кнопки в правом нижнем углу поверх всего контента.&lt;/p&gt;
&lt;/main&gt;

&lt;!-- ========================================== --&gt;
&lt;!-- КОД ВСТРОЙКИ ВИДЖЕТА FITBOT                --&gt;
&lt;!-- (Добавляем в самом конце перед &lt;/body&gt;)    --&gt;
&lt;!-- ========================================== --&gt;

&lt;!-- 1. Контейнер, куда Vue.js "вмонтирует" чат --&gt;
&lt;div id="fitbot"
     data-title="Fitbot Assistant"
     data-api-domain="https://test.3d-printeri.ru"&gt;
&lt;/div&gt;

&lt;!-- 2. Скрипт инициализации пользователя --&gt;
&lt;script&gt;
    // Имитация формирования уникального ID посетителя
    // Подставьте свой ID
    var userId = "demo-user-" + Math.floor(Math.random() * 10000);
    // Привязываем этот ID к виджету
    document.getElementById("fitbot").setAttribute("data-user-id", userId);
&lt;/script&gt;

&lt;!-- 3. Основной JS-скрипт виджета --&gt;
&lt;script src="https://test.3d-printeri.ru/widget/widget.js" async&gt;&lt;/script&gt;

&lt;/body&gt;
&lt;/html&gt;</div>

        </div>
    </div>

    <!-- КОД ВСТРОЙКИ ВИДЖЕТА -->
    <div id="fitbot" 
         data-title="Fitbot Ассистент" 
         data-user-id="demo-user-unique-123" 
         data-api-domain="{{ url('/') }}">
    </div>

    <script>
    (function() {
        let userId = localStorage.getItem('fitbot_user_id');
        if (!userId) {
            userId = "user-" + Math.random().toString(36).substr(2, 9) + "-" + Date.now();
            localStorage.setItem('fitbot_user_id', userId);
        }
        const fitbotContainer = document.getElementById("fitbot");
        
        if (fitbotContainer) {
            fitbotContainer.setAttribute("data-user-id", userId);
        }
    })();
    </script>

    <script src="{{ asset('widget/widget.js') }}?v={{ time() }}" async></script>
    <!-- КОНЕЦ КОДА ВСТРОЙКИ -->

</body>
</html>
