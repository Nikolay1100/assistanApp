# Fitbot AI Assistant 💬

**Fitbot AI Assistant** — это встраиваемый (embeddable) виджет чат-бота для сайтов (Tilda, WordPress и других), специализирующийся на фитнесе, здоровом питании и тренировках. 

Бэкэнд чата связывается с мощными Large Language Models (LLM) через [OpenRouter API](https://openrouter.ai/), а сам интерфейс написан на Vue.js и собирается в один легковесный файл для простой загрузки на сторонние ресурсы.

---

## 🚀 Технологический стек

* **Frontend виджета:** Vue 3 + Vite (Library Mode)
* **Backend API:** Laravel 11/12 (PHP 8.2+)
* **База данных:** MySQL (хранение истории чатов и авторизация посетителей)
* **Инфраструктура:** Docker (Nginx, PHP, MySQL)
* **AI Провайдер:** OpenRouter API (по умолчанию настроена бесплатная модель `openrouter/free`)

---

## 🛠 Установка и запуск

Проект поставляется в двух частях: Backend-ядро Laravel и Frontend-виджет.

### 1. Подготовка окружения Laravel

```bash
# Склонируйте репозиторий
git clone <url_вашего_репозитория>
cd assistantAPP

# Создайте файл окружения
cp .env.example .env

# Откройте .env и добавьте ваш бесплатный/платный API ключ OpenRouter
OPENROUTER_API_KEY=ваш_секретный_ключ
```

### 2. Запуск Docker контейнеров
Запустите `docker-compose.yml`, который поднимет PHP, MySQL и веб-сервер:

```bash
docker-compose up -d
```

Зайдите в контейнер приложения и выполните первоначальную настройку:

```bash
# Вход в контейнер
docker exec -it assistant_app bash

# Установка зависимостей (внутри контейнера)
composer install

# Генерация ключа приложения
php artisan key:generate

# Запуск миграций (создание таблиц для хранения истории)
php artisan migrate
```

### 3. Сборка Frontend виджета (Vue.js)

Виджет собирается в один сжатый JS-файл и один CSS-файл, чтобы его было легко встраивать. Для сборки используйте Node.js.

```bash
# Перейдите в папку виджета
cd widget

# Установите зависимости
npm install

# Соберите виджет в библиотечном режиме
npm run build
```
В результате в директории `public/widget/` (корневой папки проекта Laravel) появятся обновленные `widget.js` и `widget.css`. 

---

## 🔌 Как встроить виджет на любой сайт (Tilda/WP/HTML)

Добавьте этот HTML-код в `<body>` страницы, на которой вы хотите разместить виджет. Бот не требует регистрации на вашем сайте, он идентифицирует пользователей через `data-user-id` (вы можете передавать туда внутренний ID юзера вашей CMS, либо оставить статичным для демо).

```html
<!-- Шаг 1: Добавьте контейнер и стили -->
<link rel="stylesheet" href="http://ваш-домен-с-laravel/widget/widget.css">
<div id="fitbot" 
     data-title="Fitbot Assistant" 
     data-api-domain="http://ваш-домен-с-laravel">
</div>

<!-- Шаг 2: Инициализируйте пользователя и скрипт -->
<script>
  // Замените на реальный ID пользователя в вашей системе
  var userId = "user-" + Math.floor(Math.random() * 10000); 
  document.getElementById("fitbot").setAttribute("data-user-id", userId);
</script>
<script src="http://ваш-домен-с-laravel/widget/widget.js" async></script>
```

---

## 🧠 Настройка AI-помощника

Поведение, "личность" и модель ИИ настраиваются прямо внутри `.env`:

* `OPENROUTER_MODEL` — Выбор модели (по умолчанию `openrouter/free`).
* `OPENROUTER_PROMPT` — Системная директива (System Prompt), определяющая поведение и характер бота. По умолчанию он отвечает только на темы спорта и здорового питания.
* `OPENROUTER_URL` — Ссылка на API-компенсатор (если вы захотите переехать с OpenRouter на прямой OpenAI/Anthropic/локальный Ollama).