<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Детский образовательный центр «Знайка»'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Навигация */
        header {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo:hover {
            opacity: 0.9;
        }

        nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
            font-weight: 500;
        }

        nav a:hover {
            opacity: 0.8;
        }

        nav a.active {
            border-bottom: 2px solid white;
            padding-bottom: 0.25rem;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .auth-buttons a {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            border: 2px solid white;
            transition: all 0.3s;
        }

        .auth-buttons a.btn-login {
            background: transparent;
        }

        .auth-buttons a.btn-login:hover {
            background: white;
            color: #4CAF50;
        }

        .auth-buttons a.btn-register {
            background: white;
            color: #4CAF50;
        }

        .auth-buttons a.btn-register:hover {
            opacity: 0.9;
        }

        /* Кнопки */
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-secondary {
            background: #2196F3;
            color: white;
        }

        .btn-secondary:hover {
            background: #0b7dda;
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .btn-large {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background: #da190b;
        }

        .btn-success {
            background: #4CAF50;
            color: white;
        }

        .btn-success:hover {
            background: #45a049;
        }

        .btn-link {
            background: none;
            color: #4CAF50;
            border: none;
            padding: 0;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-link:hover {
            text-decoration: underline;
        }

        /* Секции */
        .section {
            padding: 3rem 0;
        }

        .section.bg-light {
            background: #f5f5f5;
        }

        .hero {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 4rem 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Грид для курсов */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .course-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .course-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .course-card h3 {
            margin: 1rem 0;
        }

        .course-card p {
            color: #666;
            margin-bottom: 1rem;
        }

        .course-info {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin: 1rem 0;
            font-size: 0.9rem;
            color: #666;
        }

        .courses-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .course-item {
            display: grid;
            grid-template-columns: 80px 1fr auto;
            gap: 2rem;
            align-items: center;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .course-item-icon {
            font-size: 2.5rem;
            text-align: center;
        }

        .course-item-content h3 {
            margin-bottom: 0.5rem;
        }

        .course-item-content p {
            color: #666;
            margin-bottom: 1rem;
        }

        .course-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #f0f0f0;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #666;
        }

        /* Карточки особенностей */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Статистика */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #4CAF50;
            margin-bottom: 0.5rem;
        }

        /* FAQ */
        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin: 2rem 0;
        }

        .faq-item {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #4CAF50;
        }

        .faq-item h3 {
            margin-bottom: 0.5rem;
            color: #333;
        }

        .faq-item p {
            color: #666;
        }

        /* CTA секция */
        .cta-section {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 3rem 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Алерты */
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Текстовые утилиты */
        h1 { font-size: 2rem; margin: 1rem 0; }
        h2 { font-size: 1.8rem; margin: 1.5rem 0 1rem; }
        h3 { font-size: 1.4rem; margin: 1rem 0 0.5rem; }

        .text-center {
            text-align: center;
        }

        .instruction-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .instruction-list li {
            padding: 1rem;
            margin: 0.5rem 0;
            background: white;
            border-left: 4px solid #4CAF50;
            border-radius: 4px;
        }

        /* Мобильная адаптация */
        @media (max-width: 768px) {
            nav {
                gap: 1rem;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .course-item {
                grid-template-columns: 1fr;
            }

            .course-item-icon {
                font-size: 2rem;
            }

            .courses-grid,
            .features-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .header-content {
                flex-wrap: wrap;
            }

            nav {
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }

            nav a {
                display: block;
                padding: 0.75rem;
            }

            .auth-buttons {
                width: 100%;
                flex-direction: column;
            }

            .auth-buttons a {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">🎓 Знайка</a>
                
                <nav>
                    <a href="index.php" class="<?php echo ($currentPage ?? '') === 'home' ? 'active' : ''; ?>">Главная</a>
                    <a href="courses.php" class="<?php echo ($currentPage ?? '') === 'courses' ? 'active' : ''; ?>">Курсы</a>
                    <a href="about.php" class="<?php echo ($currentPage ?? '') === 'about' ? 'active' : ''; ?>">О центре</a>
                    <a href="contacts.php" class="<?php echo ($currentPage ?? '') === 'contacts' ? 'active' : ''; ?>">Контакты</a>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="cabinet.php" class="<?php echo ($currentPage ?? '') === 'cabinet' ? 'active' : ''; ?>">👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Профиль'); ?></a>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <a href="admin.php" class="<?php echo ($currentPage ?? '') === 'admin' ? 'active' : ''; ?>">⚙️ Админ</a>
                        <?php endif; ?>
                        <a href="logout.php">🚪 Выход</a>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="auth.php?mode=login" class="btn-login">Вход</a>
                            <a href="auth.php?mode=register" class="btn-register">Регистрация</a>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <main>
