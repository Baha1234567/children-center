<?php
/**
 * Страница со всеми курсами
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';
$pageTitle = 'Все курсы — «Знайка»';
$currentPage = 'courses';
require_once 'includes/header.php';

try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY title");
    $courses = $stmt->fetchAll();
} catch (Exception $e) {
    $courses = [];
}
?>

<section class="courses-hero">
    <div class="container">
        <h1>📚 Все курсы</h1>
        <p>Выберите направление, которое интересует вашего ребёнка</p>
    </div>
</section>

<div class="section">
    <div class="container">
        <?php if (!empty($courses)): ?>
            <div class="courses-list">
                <?php foreach ($courses as $course): ?>
                    <div class="course-item">
                        <div class="course-item-icon"><?php echo htmlspecialchars($course['icon']); ?></div>
                        <div class="course-item-content">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                            <div class="course-details">
                                <span class="badge">👥 <?php echo htmlspecialchars($course['age_group']); ?></span>
                                <span class="badge">📅 <?php echo htmlspecialchars($course['schedule']); ?></span>
                                <span class="badge">💰 <?php echo htmlspecialchars($course['price']); ?></span>
                            </div>
                        </div>
                        <div class="course-item-action">
                            <a href="apply.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary">Записаться</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <p>Курсы ещё не добавлены. Пожалуйста, вернитесь позже или свяжитесь с администрацией.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<section class="section bg-light">
    <div class="container">
        <h2>🎯 Как выбрать курс?</h2>
        <ol class="instruction-list">
            <li>Определите интересы вашего ребёнка</li>
            <li>Ознакомьтесь с описанием курса</li>
            <li>Проверьте возрастную группу и расписание</li>
            <li>Нажмите кнопку «Записаться»</li>
            <li>Заполните форму заявки</li>
            <li>Получите подтверждение по телефону или email</li>
        </ol>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>❓ Есть вопросы?</h2>
        <p>Свяжитесь с нами через страницу контактов</p>
        <a href="contacts.php" class="btn btn-primary">Контакты</a>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
