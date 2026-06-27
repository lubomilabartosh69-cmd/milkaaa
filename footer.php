    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="logo">
                        <span class="logo-icon">♪</span>
                        <span class="logo-text"><?= SITE_NAME ?></span>
                    </a>
                    <p class="footer-desc"><?= SITE_TAGLINE ?>. Защита вашего инструмента — наша страсть.</p>
                </div>
                <div class="footer-links">
                    <h4>Навигация</h4>
                    <a href="catalog.php">Каталог</a>
                    <a href="about.php">О компании</a>
                    <a href="contact.php">Контакты</a>
                </div>
                <div class="footer-links">
                    <h4>Категории</h4>
                    <a href="catalog.php?category=electric">Электрогитара</a>
                    <a href="catalog.php?category=acoustic">Акустическая</a>
                    <a href="catalog.php?category=bass">Бас-гитара</a>
                    <a href="catalog.php?category=classical">Классическая</a>
                </div>
                <div class="footer-contact">
                    <h4>Связаться</h4>
                    <p>📞 +7 (495) 123-45-67</p>
                    <p>✉ info@casetone.ru</p>
                    <p>📍 Москва, ул. Музыкальная, 12</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- AI Помощник -->
    <div class="ai-assistant" id="aiAssistant">
        <div class="ai-chat" id="aiChat">
            <div class="ai-chat-header">
                <div class="ai-chat-title">
                    <span class="ai-avatar">🤖</span>
                    <div>
                        <strong>AI-помощник</strong>
                        <span>CaseTone · онлайн</span>
                    </div>
                </div>
                <button class="ai-close" id="aiClose" aria-label="Закрыть">✕</button>
            </div>
            <div class="ai-messages" id="aiMessages">
                <div class="ai-msg ai-msg-bot">
                    Привет! 👋 Я помогу выбрать чехол для гитары. Спросите про категории, цены, доставку или напишите «помоги выбрать».
                </div>
            </div>
            <div class="ai-suggestions" id="aiSuggestions">
                <button type="button" data-msg="Чехол для электрогитары">⚡ Электро</button>
                <button type="button" data-msg="Недорогой чехол до 4000">💰 До 4000₽</button>
                <button type="button" data-msg="Доставка">🚚 Доставка</button>
            </div>
            <form class="ai-input-form" id="aiForm">
                <input type="text" id="aiInput" placeholder="Напишите вопрос..." autocomplete="off">
                <button type="submit" aria-label="Отправить">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </form>
        </div>
        <button class="ai-toggle" id="aiToggle" aria-label="AI помощник">
            <span class="ai-toggle-icon">💬</span>
            <span class="ai-toggle-label">AI помощник</span>
        </button>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/assistant.js"></script>
</body>
</html>
