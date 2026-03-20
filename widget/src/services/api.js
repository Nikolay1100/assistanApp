import axios from 'axios';

// Пытаемся определить базовый URL из атрибута data-api-domain
// Если его нет, идем по умолчанию (или к тому же домену, где лежит скрипт)
const getApiBase = () => {
      const el = document.getElementById('fitbot');
      return el?.getAttribute('data-api-domain') || window.location.origin;
};

const api = axios.create({
      baseURL: `${getApiBase()}/api/v1`,
      headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
      }
});

export const chatService = {
      async sendMessage(userId, message) {
            const response = await api.post('/chat', {
                  user_id: userId,
                  message: message
            });
            return response.data;
      },

      async getHistory(userId) {
            const response = await api.get('/history', {
                  params: { user_id: userId }
            });
            return response.data;
      }
};
