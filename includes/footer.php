    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>🎓 О центре</h3>
                    <p>Детский образовательный центр «Знайка» — место, где раскрываются способности каждого ребёнка. Мы предлагаем качественное дополнительное образование в дружеской и творческой атмосфере.</p>
                    <div class="social-links">
                        <a href="#" title="Facebook">f</a>
                        <a href="#" title="Instagram">📷</a>
                        <a href="#" title="WhatsApp">💬</a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>🔗 Ссылки</h3>
                    <ul>
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="courses.php">Курсы</a></li>
                        <li><a href="about.php">О центре</a></li>
                        <li><a href="contacts.php">Контакты</a></li>
                        <li><a href="auth.php">Вход</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>📍 Контакты</h3>
                    <p><strong>Адрес:</strong><br>г. Бишкек, ул. Абдрахманова 150<br>2 этаж, офис 205</p>
                    <p><strong>Телефон:</strong><br><a href="tel:+996555123456">+996 (555) 123-456</a></p>
                    <p><strong>Email:</strong><br><a href="mailto:info@znaika-center.kg">info@znaika-center.kg</a></p>
                </div>
                
                <div class="footer-section">
                    <h3>🕐 Режим работы</h3>
                    <p>
                        <strong>Пн–Пт:</strong> 09:00–19:00<br>
                        <strong>Сб:</strong> 10:00–16:00<br>
                        <strong>Вс:</strong> Закрыто
                    </p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; 2024-2026 Детский образовательный центр «Знайка». Все права защищены.</p>
                </div>
                <div class="footer-links">
                    <a href="#">Политика конфиденциальности</a>
                    <a href="#">Условия использования</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        main {
            min-height: calc(100vh - 80px);
            padding-bottom: 80px;
        }

        .footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 0.75rem 0;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
            z-index: 99;
        }

        .footer-content {
            display: none;
        }

        .footer-section h3 {
            color: #4CAF50;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .footer-section p {
            font-size: 0.8rem;
            color: #bdc3c7;
            margin-bottom: 0.25rem;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 0.25rem;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #4CAF50;
            text-decoration: underline;
        }

        .social-links {
            display: none;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #4CAF50;
            border-radius: 50%;
            color: white;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .footer-bottom {
            border: none;
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-copyright p {
            color: #95a5a6;
            font-size: 0.75rem;
            margin: 0;
        }

        .footer-links {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #95a5a6;
            text-decoration: none;
            font-size: 0.75rem;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #4CAF50;
        }

        @media (max-width: 768px) {
            .footer {
                padding: 0.5rem 0;
            }

            main {
                padding-bottom: 70px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }

            .footer-copyright p {
                font-size: 0.7rem;
            }

            .footer-links {
                justify-content: center;
                gap: 0.5rem;
            }

            .footer-links a {
                font-size: 0.7rem;
            }
        }
    </style>
</body>
</html>
