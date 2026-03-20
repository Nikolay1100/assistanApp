<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { chatService } from './services/api';

const isOpen = ref(false);
const message = ref('');
const messages = ref([
  {
    role: 'assistant',
    content: 'Привет!👋 Я ваш помощник по питанию и фитнесу. Задавайте любые вопросы о здоровом питании, диетах, тренировках и здоровом образе жизни. Чем могу помочь?'
  }
]);
const isTyping = ref(false);
const chatBody = ref(null);

// Атрибуты из контейнера
const title = ref('Fitbot Assistant');
const userId = ref('demo-user');

onMounted(() => {
  const container = document.getElementById('fitbot');
  if (container) {
    title.value = container.getAttribute('data-title') || 'Fitbot Assistant';
    userId.value = container.getAttribute('data-user-id') || 'demo-user';
  }
  // Подгрузим историю, если нужно (опционально)
  // loadHistory();
});

const scrollToBottom = async () => {
  await nextTick();
  if (chatBody.value) {
    chatBody.value.scrollTop = chatBody.value.scrollHeight;
  }
};

const toggleChat = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value) scrollToBottom();
};

const newChat = () => {
  messages.value = [messages.value[0]]; // Оставляем только приветствие
  // Можно добавить запрос на очистку на бэкенде, если нужно
};

const sendMessage = async () => {
  if (!message.value.trim() || isTyping.value) return;

  const content = message.value;
  messages.value.push({ role: 'user', content });
  message.value = '';
  scrollToBottom();

  isTyping.value = true;
  try {
    const response = await chatService.sendMessage(userId.value, content);
    // Предполагаем, что бэкенд возвращает { response: "ИИ текст" } 
    // или { message: { content: "ИИ текст" } }
    const aiResponse = response.response || response.message?.content || "Извините, произошла ошибка.";
    messages.value.push({ role: 'assistant', content: aiResponse });
  } catch (error) {
    messages.value.push({ role: 'assistant', content: 'Ошибка связи с сервером.' });
  } finally {
    isTyping.value = false;
    scrollToBottom();
  }
};
</script>

<template>
  <div class="fitbot-widget">
    <!-- Кнопка-пузырь -->
    <button @click="toggleChat" class="fitbot-bubble" :class="{ 'is-active': isOpen }">
      <svg v-if="!isOpen" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
      <svg v-else width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>

    <!-- Окно чата -->
    <Transition name="fade-slide">
      <div v-if="isOpen" class="fitbot-window">
        <div class="fitbot-header">
          <span class="fitbot-title">{{ title }}</span>
          <button @click="newChat" class="fitbot-new-chat">Новый чат</button>
        </div>

        <div class="fitbot-body" ref="chatBody">
          <div v-for="(msg, index) in messages" :key="index" :class="['msg-row', msg.role]">
            <div class="msg-bubble">
              {{ msg.content }}
            </div>
          </div>
          <div v-if="isTyping" class="msg-row assistant">
            <div class="msg-bubble typing">
              <span></span><span></span><span></span>
            </div>
          </div>
        </div>

        <div class="fitbot-footer">
          <button class="fitbot-attach">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
          </button>
          <input 
            v-model="message" 
            @keyup.enter="sendMessage"
            type="text" 
            placeholder="Type a message..." 
            class="fitbot-input"
          />
          <button @click="sendMessage" class="fitbot-send" :disabled="!message.trim() || isTyping">
            Send
          </button>
        </div>
      </div>
    </Transition>
  </div>
</template>

<style>
/* Изоляция стилей */
.fitbot-widget {
  --primary-color: #ba2d42; /* Бордовый как на скрине */
  --bg-color: #ffffff;
  --text-color: #333333;
  --bot-msg-bg: #fff5f6;
  --user-msg-bg: #f0f0f0;
  --send-btn-bg: #90c4b4; /* Зеленоватый как на скрине */
  
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 999999;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}

.fitbot-bubble {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: var(--primary-color);
  color: white;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.fitbot-bubble:hover {
  transform: scale(1.05);
}

.fitbot-window {
  position: absolute;
  bottom: 80px;
  right: 0;
  width: 380px;
  height: 550px;
  max-width: calc(100vw - 40px);
  max-height: calc(100vh - 120px);
  background: var(--bg-color);
  border-radius: 16px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.fitbot-header {
  background: var(--primary-color);
  padding: 15px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: white;
}

.fitbot-title {
  font-weight: 600;
  font-size: 16px;
}

.fitbot-new-chat {
  background: rgba(255,255,255,0.2);
  border: 1px solid rgba(255,255,255,0.3);
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  cursor: pointer;
}

.fitbot-body {
  flex: 1;
  padding: 20px;
  overflow-y: auto;
  background: #fff;
}

.msg-row {
  display: flex;
  margin-bottom: 15px;
}

.msg-row.assistant { justify-content: flex-start; }
.msg-row.user { justify-content: flex-end; }

.msg-bubble {
  max-width: 80%;
  padding: 12px 16px;
  border-radius: 18px;
  font-size: 14px;
  line-height: 1.4;
  white-space: pre-wrap;
}

.assistant .msg-bubble {
  background: var(--bot-msg-bg);
  color: var(--text-color);
  border-bottom-left-radius: 4px;
  border: 1px solid #fee2e2;
}

.user .msg-bubble {
  background: var(--user-msg-bg);
  color: var(--text-color);
  border-bottom-right-radius: 4px;
}

.fitbot-footer {
  padding: 15px;
  border-top: 1px solid #eee;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #fff;
}

.fitbot-input {
  flex: 1;
  border: 1px solid #ddd;
  padding: 10px 15px;
  border-radius: 25px;
  outline: none;
  font-size: 14px;
}

.fitbot-send {
  background: var(--send-btn-bg);
  color: white;
  border: none;
  padding: 8px 18px;
  border-radius: 20px;
  cursor: pointer;
  font-weight: 500;
}

.fitbot-send:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.fitbot-attach {
  background: none;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
}

/* Animations */
.fade-slide-enter-active, .fade-slide-leave-active {
  transition: all 0.3s ease;
}
.fade-slide-enter-from, .fade-slide-leave-to {
  opacity: 0;
  transform: translateY(20px);
}

/* Typing indicator */
.typing span {
  display: inline-block;
  width: 6px;
  height: 6px;
  background: #999;
  border-radius: 50%;
  margin-right: 3px;
  animation: bounce 1s infinite;
}
.typing span:nth-child(2) { animation-delay: 0.2s; }
.typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes bounce { 
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}
</style>
