<?php
/**
 * Личный кабинет пользователя
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: auth.php?mode=login');
    exit;
}

$user_id = getCurrentUserId();
$error = '';
$success = '';

// Получение информации о пользователе
try {
    $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
} catch (Exception $e) {
    $user = null;
}

// Получение заявок пользователя
try {
    $stmt = $pdo->prepare("
        SELECT a.id, a.child_name, a.child_age, a.course_id, a.status, a.created_at, c.title as course_title, c.icon
        FROM applications a
        LEFT JOIN courses c ON a.course_id = c.id
        WHERE a.parent_email = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$user['email']]);
    $applications = $stmt->fetchAll();
} catch (Exception $e) {
    $applications = [];
}

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update_profile') {
    $new_name = trim($_POST['name'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($new_name)) {
        $error = '⚠️ Имя не может быть пустым.';
    } elseif (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $error = '⚠️ Пароли не совпадают.';
        } elseif (strlen($new_password) < 6) {
            $error = '⚠️ Пароль должен содержать минимум 6 символов.';
        } else {
            try {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, password = ? WHERE id = ?");
                $stmt->execute([$new_name, $hashed_password, $user_id]);
                $_SESSION['user_name'] = $new_name;
                $user['name'] = $new_name;
                $success = '✅ Профиль обновлен успешно.';
            } catch (Exception $e) {
                $error = '❌ Ошибка при обновлении профиля.';
            }
        }
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $stmt->execute([$new_name, $user_id]);
            $_SESSION['user_name'] = $new_name;
            $user['name'] = $new_name;
            $success = '✅ Профиль обновлен успешно.';
        } catch (Exception $e) {
            $error = '❌ Ошибка при обновлении профиля.';
        }
    }
}

$pageTitle = 'Личный кабинет — «Знайка»';
$currentPage = 'cabinet';
require_once 'includes/header.php';
?>

<section class="cabinet-hero">
    <div class="container">
        <h1>👤 Личный кабинет</h1>
        <p>Управление вашим профилем и заявками</p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="cabinet-wrapper">
            <!-- Боковое меню -->
            <aside class="cabinet-sidebar">
                <div class="user-card">
                    <div class="user-avatar">👤</div>
                    <h3><?php echo htmlspecialchars($user['name'] ?? 'Пользователь'); ?></h3>
                    <p><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                </div>
                
                <nav class="sidebar-menu">
                    <a href="#profile" class="menu-item active" data-tab="profile">
                        ⚙️ Мой профиль
                    </a>
                    <a href="#applications" class="menu-item" data-tab="applications">
                        📋 Мои заявки
                    </a>
                    <a href="logout.php" class="menu-item danger">
                        🚪 Выход
                    </a>
                </nav>
            </aside>
            
            <!-- Основной контент -->
            <main class="cabinet-content">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <!-- Вкладка: Профиль -->
                <div class="tab-content active" id="profile">
                    <h2>⚙️ Мой профиль</h2>
                    
                    <div class="profile-section">
                        <h3>Основная информация</h3>
                        <form method="POST" class="profile-form">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="form-group">
                                <label for="name">Имя</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email (не может быть изменён)</label>
                                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>
                            </div>
                            
                            <div class="form-divider"></div>
                            
                            <h3>Изменить пароль</h3>
                            
                            <div class="form-group">
                                <label for="password">Новый пароль (оставьте пусто, если не хотите менять)</label>
                                <input type="password" id="password" name="password" placeholder="••••••••">
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Подтверждение пароля</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                        </form>
                    </div>
                    
                    <div class="profile-section info-box">
                        <h3>📅 Информация об аккаунте</h3>
                        <p><strong>Дата регистрации:</strong> <?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></p>
                        <p><strong>Статус:</strong> ✅ Активный</p>
                    </div>
                </div>
                
                <!-- Вкладка: Заявки -->
                <div class="tab-content" id="applications">
                    <h2>📋 Мои заявки на курсы</h2>
                    
                    <?php if (!empty($applications)): ?>
                        <div class="applications-list">
                            <?php foreach ($applications as $app): ?>
                                <div class="application-card">
                                    <div class="application-header">
                                        <div class="application-course">
                                            <span class="course-icon"><?php echo htmlspecialchars($app['icon'] ?? '📚'); ?></span>
                                            <div>
                                                <h3><?php echo htmlspecialchars($app['course_title'] ?? 'Курс удален'); ?></h3>
                                                <p class="child-info">👧 <?php echo htmlspecialchars($app['child_name']); ?>, <?php echo $app['child_age']; ?> лет</p>
                                            </div>
                                        </div>
                                        <div class="application-status">
                                            <span class="status-badge status-<?php echo $app['status']; ?>">
                                                <?php
                                                    $status_text = [
                                                        'pending' => '⏳ На рассмотрении',
                                                        'approved' => '✅ Одобрена',
                                                        'rejected' => '❌ Отклонена'
                                                    ];
                                                    echo $status_text[$app['status']] ?? '❓ Неизвестно';
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="application-footer">
                                        <p class="date">Подана: <?php echo date('d.m.Y H:i', strtotime($app['created_at'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>📭 У вас еще нет заявок</p>
                            <a href="apply.php" class="btn btn-primary">Подать заявку</a>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</div>

<style>
.cabinet-wrapper {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 2rem;
}

.cabinet-sidebar {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    height: fit-content;
}

.user-card {
    text-align: center;
    margin-bottom: 2rem;
    border-bottom: 1px solid #eee;
    padding-bottom: 2rem;
}

.user-avatar {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.user-card h3 {
    margin: 0.5rem 0;
}

.user-card p {
    color: #666;
    font-size: 0.9rem;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.menu-item {
    display: block;
    padding: 1rem;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.menu-item:hover {
    background: #f0f0f0;
}

.menu-item.active {
    background: #4CAF50;
    color: white;
}

.menu-item.danger:hover {
    background: #f44336;
    color: white;
}

.cabinet-content {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.profile-section {
    margin: 2rem 0;
}

.profile-form {
    max-width: 500px;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.form-divider {
    height: 1px;
    background: #eee;
    margin: 2rem 0;
}

.info-box {
    background: #f5f5f5;
    padding: 1.5rem;
    border-radius: 4px;
}

.applications-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.application-card {
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
}

.application-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: #f9f9f9;
}

.application-course {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.course-icon {
    font-size: 2rem;
}

.application-course h3 {
    margin: 0;
}

.child-info {
    font-size: 0.9rem;
    color: #666;
    margin: 0.5rem 0 0 0;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.9rem;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-approved {
    background: #d4edda;
    color: #155724;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
}

.application-footer {
    padding: 1rem 1.5rem;
    background: white;
}

.application-footer p {
    margin: 0;
    font-size: 0.9rem;
    color: #666;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #666;
}

.empty-state p {
    font-size: 1.2rem;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .cabinet-wrapper {
        grid-template-columns: 1fr;
    }
    
    .application-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
document.querySelectorAll('.menu-item[data-tab]').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const tab = this.dataset.tab;
        
        // Убираем активность со всех вкладок
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
        
        // Активируем выбранную вкладку
        document.getElementById(tab).classList.add('active');
        this.classList.add('active');
    });
});
</script>

<?php
require_once 'includes/footer.php';
?>
