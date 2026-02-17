<?php
/**
 * Форма подачи заявки на курс
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

$error = '';
$success = '';
$course_id = $_GET['course_id'] ?? null;

// Получение информации о курсе
$course = null;
if ($course_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
        $course = $stmt->fetch();
    } catch (Exception $e) {
        $error = 'Курс не найден.';
    }
}

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $child_name = trim($_POST['child_name'] ?? '');
    $child_age = intval($_POST['child_age'] ?? 0);
    $parent_phone = trim($_POST['parent_phone'] ?? '');
    $parent_email = trim($_POST['parent_email'] ?? '');
    $selected_course_id = intval($_POST['course_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    
    if (empty($child_name) || $child_age <= 0 || empty($parent_phone) || empty($parent_email) || $selected_course_id <= 0) {
        $error = '⚠️ Пожалуйста, заполните все обязательные поля.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO applications (child_name, child_age, parent_phone, parent_email, course_id, message, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->execute([$child_name, $child_age, $parent_phone, $parent_email, $selected_course_id, $message]);
            
            $success = '✅ Ваша заявка успешно отправлена! Мы свяжемся с вами в течение 24 часов.';
            
            // Очистка формы
            $_POST = [];
        } catch (Exception $e) {
            $error = '❌ Ошибка при отправке заявки. Попробуйте позже.';
        }
    }
}

$pageTitle = 'Подать заявку — «Знайка»';
$currentPage = 'apply';
require_once 'includes/header.php';

// Получение всех курсов для выпадающего списка
try {
    $stmt = $pdo->query("SELECT id, title FROM courses ORDER BY title");
    $all_courses = $stmt->fetchAll();
    if (empty($all_courses)) {
        $error = '⚠️ К сожалению, курсов временно недоступно. Пожалуйста, попробуйте позже.';
    }
} catch (Exception $e) {
    $all_courses = [];
    $error = '⚠️ Ошибка при загрузке курсов: ' . $e->getMessage();
}
?>

<section class="apply-hero">
    <div class="container">
        <h1>📝 Подать заявку на курс</h1>
        <p>Заполните форму и начните ваше образовательное путешествие</p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="apply-wrapper">
            <div class="apply-form-container">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="form-apply">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="child_name">Имя ребёнка *</label>
                            <input type="text" id="child_name" name="child_name" placeholder="Введите имя" required value="<?php echo htmlspecialchars($_POST['child_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="child_age">Возраст ребёнка *</label>
                            <input type="number" id="child_age" name="child_age" min="5" max="18" placeholder="Возраст" required value="<?php echo htmlspecialchars($_POST['child_age'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="parent_phone">Телефон родителя *</label>
                            <input type="tel" id="parent_phone" name="parent_phone" placeholder="+996 (...)   " required value="<?php echo htmlspecialchars($_POST['parent_phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="parent_email">Email родителя *</label>
                            <input type="email" id="parent_email" name="parent_email" placeholder="your@email.com" required value="<?php echo htmlspecialchars($_POST['parent_email'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="course_id">Выбор курса *</label>
                        <select id="course_id" name="course_id" required>
                            <option value="">-- Выберите курс --</option>
                            <?php foreach ($all_courses as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo (intval($course_id) == intval($c['id']) || intval($_POST['course_id'] ?? 0) == intval($c['id'])) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Дополнительная информация</label>
                        <textarea id="message" name="message" rows="5" placeholder="Расскажите о вашем ребёнке и его интересах (необязательно)"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group checkbox">
                        <input type="checkbox" id="agree" name="agree" required>
                        <label for="agree">Я согласен с условиями обработки персональных данных</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Отправить заявку</button>
                </form>
            </div>
            
            <?php if ($course): ?>
                <div class="apply-course-info">
                    <h2>📖 Выбранный курс</h2>
                    <div class="course-preview">
                        <div class="course-preview-icon"><?php echo htmlspecialchars($course['icon']); ?></div>
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p><?php echo htmlspecialchars($course['description']); ?></p>
                        <div class="course-preview-details">
                            <p><strong>Возраст:</strong> <?php echo htmlspecialchars($course['age_group']); ?></p>
                            <p><strong>График:</strong> <?php echo htmlspecialchars($course['schedule']); ?></p>
                            <p><strong>Цена:</strong> <?php echo htmlspecialchars($course['price']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="section bg-light">
    <div class="container">
        <h2>❓ Что дальше?</h2>
        <ol class="instruction-list">
            <li>Мы получим вашу заявку</li>
            <li>Свяжемся с вами в течение 24 часов</li>
            <li>Обсудим детали и расписание</li>
            <li>Оформим договор и произведём оплату</li>
            <li>Ваш ребёнок начнёт обучение!</li>
        </ol>
    </div>
</section>

<style>
.apply-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
}

.apply-form-container {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    font-family: inherit;
}

.form-group.checkbox {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-group.checkbox input {
    width: auto;
    margin: 0;
}

.apply-course-info {
    background: #f5f5f5;
    padding: 2rem;
    border-radius: 8px;
    height: fit-content;
}

.course-preview {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    text-align: center;
}

.course-preview-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.course-preview-details {
    text-align: left;
    margin-top: 1rem;
    font-size: 0.95rem;
}

.instruction-list {
    list-style: none;
    padding: 0;
}

.instruction-list li {
    padding: 1rem;
    margin: 0.5rem 0;
    background: white;
    border-left: 4px solid #4CAF50;
    border-radius: 4px;
}

@media (max-width: 768px) {
    .apply-wrapper {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
require_once 'includes/footer.php';
?>
