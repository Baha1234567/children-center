<?php
/**
 * Главная страница
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';
$pageTitle = 'Детский образовательный центр «Знайка»';
$currentPage = 'home';
require_once 'includes/header.php';

// Получение курсов из БД
try {
    $stmt = $pdo->query("SELECT * FROM courses LIMIT 6");
    $courses = $stmt->fetchAll();
} catch (Exception $e) {
    $courses = [];
}
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>🌟 Образовательный центр «Знайка»</h1>
            <p>Развиваем таланты детей через инновационное обучение</p>
            <div class="hero-buttons">
                <a href="courses.php" class="btn btn-primary">Смотреть курсы</a>
                <a href="apply.php" class="btn btn-secondary">Подать заявку</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>🎓 Наши курсы</h2>
        <div class="courses-grid">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <div class="course-icon"><?php echo htmlspecialchars($course['icon']); ?></div>
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($course['description'], 0, 100)) . '...'; ?></p>
                        <div class="course-info">
                            <span>👥 <?php echo htmlspecialchars($course['age_group']); ?></span>
                            <span>💰 <?php echo htmlspecialchars($course['price']); ?></span>
                        </div>
                        <a href="apply.php?course_id=<?php echo $course['id']; ?>" class="btn btn-small">Записаться</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Курсы ещё не загружены. <a href="courses.php">Смотреть все курсы</a></p>
            <?php endif; ?>
        </div>
        <div class="text-center">
            <a href="courses.php" class="btn btn-link">Все курсы →</a>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2>✨ Почему выбирают «Знайку»?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">👨‍🏫</div>
                <h3>Опытные преподаватели</h3>
                <p>Наша команда состоит из специалистов с высшим образованием и педагогическим опытом.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Современные методики</h3>
                <p>Используем актуальные и эффективные подходы к обучению детей разных возрастов.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h3>Результаты и награды</h3>
                <p>Наши ученики побеждают на олимпиадах и конкурсах городского и республиканского уровня.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍👩‍👧‍👦</div>
                <h3>Сообщество</h3>
                <p>Создаём дружную среду, где дети находят новых друзей и раскрывают свои способности.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>📊 Наша статистика</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">2000+</div>
                <p>Учеников обучено</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <p>Направлений обучения</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">15</div>
                <p>Квалифицированных педагогов</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">100%</div>
                <p>Довольных родителей</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light">
    <div class="container">
        <h2>❓ Часто задаваемые вопросы</h2>
        <div class="faq-list">
            <div class="faq-item">
                <h3>Какой минимальный возраст ребёнка для обучения?</h3>
                <p>Минимальный возраст — 5 лет. Мы предлагаем программы для разных возрастных групп.</p>
            </div>
            <div class="faq-item">
                <h3>Как часто проводятся занятия?</h3>
                <p>Занятия проводятся от 1 до 3 раз в неделю в зависимости от выбранного курса.</p>
            </div>
            <div class="faq-item">
                <h3>Предоставляются ли учебные материалы?</h3>
                <p>Да, все необходимые материалы предоставляются центром.</p>
            </div>
            <div class="faq-item">
                <h3>Есть ли возврат денег при отказе?</h3>
                <p>Возврат возможен в течение первой недели обучения.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>🚀 Готовы начать?</h2>
        <p>Запишитесь на интересующий вас курс уже сегодня!</p>
        <a href="apply.php" class="btn btn-large btn-primary">Подать заявку</a>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
