import { createApp } from 'vue';
import App from './App.vue';
import './style.css'; // Опционально для базовых стилей

// Функция инициализации виджета
const initWidget = () => {
      const containerId = 'fitbot';
      let container = document.getElementById(containerId);

      if (!container) {
            container = document.createElement('div');
            container.id = containerId;
            document.body.appendChild(container);
      }

      createApp(App).mount('#' + containerId);
};

// Запуск при загрузке DOM
if (document.readyState === 'complete') {
      initWidget();
} else {
      window.addEventListener('load', initWidget);
}
