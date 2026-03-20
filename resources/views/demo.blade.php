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
                <p>Использует модель Gemma-2 для ответов по фитнесу.</p>
            </div>
            <div class="feature-card">
                <h3>Запоминает всё</h3>
                <p>Контекст сохраняется в MySQL по внешнему ID пользователя.</p>
            </div>
        </div>

        <div class="embed-section" style="margin-top: 50px;">
            <h2>Embed Fitbot</h2>
            <p>Copy this snippet into your page. The widget automatically interacts with the API domain from where it's served.</p>
            <div style="background: #1e293b; color: #e2e8f0; padding: 20px; border-radius: 8px; font-family: monospace; overflow-x: auto; line-height: 1.5;">
&lt;!-- Шаг 1: Добавьте контейнер и стили --&gt;
&lt;link rel="stylesheet" href="{{ asset('widget/widget.css') }}"&gt;
&lt;div id="fitbot" 
     data-title="Fitbot Assistant" 
     data-api-domain="{{ url('/') }}"&gt;
&lt;/div&gt;

&lt;!-- Шаг 2: Инициализируйте пользователя и скрипт --&gt;
&lt;script&gt;
  var userId = "demo-user-" + Math.floor(Math.random() * 10000); // Замените на реальный ID пользователя в вашей системе
  document.getElementById("fitbot").setAttribute("data-user-id", userId);
&lt;/script&gt;
&lt;script src="{{ asset('widget/widget.js') }}" async&gt;&lt;/script&gt;
            </div>
            <p style="font-size: 0.9em; color: #64748b; margin-top: 10px;">
                Customize the header text via <code>data-title</code>. You must provide your own API domain URL via <code>data-api-domain</code>. The user ID script tracks individual users across sessions - replace the random generator with your own user identifier from Tilda/WordPress/etc.
            </p>
        </div>
    </div>

    <!-- КОД ВСТРОЙКИ ВИДЖЕТА -->
    <div id="fitbot" 
         data-title="Fitbot Ассистент" 
         data-user-id="demo-user-unique-123" 
         data-api-domain="{{ url('/') }}">
    </div>

    <script src="{{ asset('widget/widget.js') }}?v={{ time() }}" async></script>
    <!-- КОНЕЦ КОДА ВСТРОЙКИ -->

</body>
</html>
