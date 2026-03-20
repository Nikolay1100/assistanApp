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
