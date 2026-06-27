document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('aiToggle');
    const chat = document.getElementById('aiChat');
    const close = document.getElementById('aiClose');
    const form = document.getElementById('aiForm');
    const input = document.getElementById('aiInput');
    const messages = document.getElementById('aiMessages');
    const suggestions = document.getElementById('aiSuggestions');

    if (!toggle || !chat) return;

    toggle.addEventListener('click', () => {
        chat.classList.toggle('open');
        toggle.classList.toggle('hidden');
        if (chat.classList.contains('open')) input.focus();
    });

    close.addEventListener('click', () => {
        chat.classList.remove('open');
        toggle.classList.remove('hidden');
    });

    function addMessage(text, isUser = false) {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + (isUser ? 'ai-msg-user' : 'ai-msg-bot');
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function showTyping() {
        const div = document.createElement('div');
        div.className = 'ai-msg ai-msg-bot ai-typing';
        div.id = 'aiTyping';
        div.innerHTML = '<span></span><span></span><span></span>';
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    function hideTyping() {
        const t = document.getElementById('aiTyping');
        if (t) t.remove();
    }

    async function sendMessage(text) {
        if (!text.trim()) return;

        addMessage(text, true);
        input.value = '';
        showTyping();

        try {
            const res = await fetch('api/assistant.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text }),
            });
            const data = await res.json();
            hideTyping();
            addMessage(data.reply || 'Извините, не удалось получить ответ.');
        } catch {
            hideTyping();
            addMessage('Ошибка связи. Проверьте, что Apache запущен.');
        }
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(input.value);
    });

    suggestions.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => sendMessage(btn.dataset.msg));
    });
});
