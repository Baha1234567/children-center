<?php
/**
 * Панель администратора
 */
require_once 'includes/db.php';
require_once 'includes/auth_check.php';

// Проверка авторизации и прав администратора
if (!isLoggedIn() || !isAdmin()) {
    header('Location: auth.php?mode=login');
    exit;
}

$error = '';
$success = '';
$action = $_GET['action'] ?? 'dashboard';

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';
    
    if ($post_action === 'add_course') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $age_group = trim($_POST['age_group'] ?? '');
        $schedule = trim($_POST['schedule'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $icon = trim($_POST['icon'] ?? '📚');
        
        if (empty($title) || empty($description)) {
            $error = '⚠️ Заполните все обязательные поля.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO courses (title, description, age_group, schedule, price, icon)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $description, $age_group, $schedule, $price, $icon]);
                $success = '✅ Курс добавлен успешно.';
            } catch (Exception $e) {
                $error = '❌ Ошибка при добавлении курса.';
            }
        }
    }
    
    elseif ($post_action === 'delete_course') {
        $course_id = intval($_POST['course_id'] ?? 0);
        if ($course_id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
                $stmt->execute([$course_id]);
                $success = '✅ Курс удален.';
            } catch (Exception $e) {
                $error = '❌ Ошибка при удалении курса.';
            }
        }
    }
    
    elseif ($post_action === 'approve_application') {
        $app_id = intval($_POST['app_id'] ?? 0);
        if ($app_id > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE applications SET status = 'approved' WHERE id = ?");
                $stmt->execute([$app_id]);
                $success = '✅ Заявка одобрена.';
            } catch (Exception $e) {
                $error = '❌ Ошибка при обновлении статуса.';
            }
        }
    }
    
    elseif ($post_action === 'reject_application') {
        $app_id = intval($_POST['app_id'] ?? 0);
        if ($app_id > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE applications SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$app_id]);
                $success = '✅ Заявка отклонена.';
            } catch (Exception $e) {
                $error = '❌ Ошибка при обновлении статуса.';
            }
        }
    }
}

// Получение статистики
try {
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $courses_count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $applications_count = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    $pending_applications = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
} catch (Exception $e) {
    $users_count = $courses_count = $applications_count = $pending_applications = 0;
}

// Получение данных в зависимости от действия
$courses = $applications = $users = [];

if ($action === 'courses') {
    try {
        $stmt = $pdo->query("SELECT * FROM courses ORDER BY title");
        $courses = $stmt->fetchAll();
    } catch (Exception $e) {}
}
elseif ($action === 'applications') {
    try {
        $stmt = $pdo->query("
            SELECT a.*, c.title as course_title
            FROM applications a
            LEFT JOIN courses c ON a.course_id = c.id
            ORDER BY a.created_at DESC
        ");
        $applications = $stmt->fetchAll();
    } catch (Exception $e) {}
}
elseif ($action === 'users') {
    try {
        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll();
    } catch (Exception $e) {}
}

$pageTitle = 'Панель администратора — «Знайка»';
$currentPage = 'admin';
require_once 'includes/header.php';
?>

<section class="admin-hero">
    <div class="container">
        <h1>⚙️ Панель администратора</h1>
        <p>Управление контентом и заявками</p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="admin-wrapper">
            <!-- Боковое меню -->
            <aside class="admin-sidebar">
                <nav class="admin-menu">
                    <a href="admin.php?action=dashboard" class="admin-menu-item <?php echo $action === 'dashboard' ? 'active' : ''; ?>">
                        📊 Главная
                    </a>
                    <a href="admin.php?action=courses" class="admin-menu-item <?php echo $action === 'courses' ? 'active' : ''; ?>">
                        📚 Курсы
                    </a>
                    <a href="admin.php?action=applications" class="admin-menu-item <?php echo $action === 'applications' ? 'active' : ''; ?>">
                        📋 Заявки (<?php echo $pending_applications; ?>)
                    </a>
                    <a href="admin.php?action=users" class="admin-menu-item <?php echo $action === 'users' ? 'active' : ''; ?>">
                        👥 Пользователи
                    </a>
                    <a href="logout.php" class="admin-menu-item danger">
                        🚪 Выход
                    </a>
                </nav>
            </aside>
            
            <!-- Основной контент -->
            <main class="admin-content">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($action === 'dashboard'): ?>
                    <h2>📊 Главная панель</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number"><?php echo $users_count; ?></div>
                            <p>Пользователей</p>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number"><?php echo $courses_count; ?></div>
                            <p>Курсов</p>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number"><?php echo $applications_count; ?></div>
                            <p>Заявок</p>
                        </div>
                        <div class="stat-box highlight">
                            <div class="stat-number"><?php echo $pending_applications; ?></div>
                            <p>Ожидают рассмотрения</p>
                        </div>
                    </div>
                    
                    <h3>🚀 Быстрые действия</h3>
                    <div class="quick-actions">
                        <a href="admin.php?action=courses" class="btn btn-primary">Управлять курсами</a>
                        <a href="admin.php?action=applications" class="btn btn-secondary">Просмотреть заявки</a>
                        <a href="admin.php?action=users" class="btn btn-secondary">Управлять пользователями</a>
                    </div>
                
                <?php elseif ($action === 'courses'): ?>
                    <h2>📚 Управление курсами</h2>
                    
                    <div class="form-section">
                        <h3>Добавить новый курс</h3>
                        <form method="POST" class="add-form">
                            <input type="hidden" name="action" value="add_course">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="title">Название курса *</label>
                                    <input type="text" id="title" name="title" placeholder="Название" required>
                                </div>
                                <div class="form-group">
                                    <label for="icon">Значок</label>
                                    <input type="text" id="icon" name="icon" placeholder="📚" value="📚">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Описание *</label>
                                <textarea id="description" name="description" rows="3" placeholder="Описание курса" required></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="age_group">Возрастная группа</label>
                                    <input type="text" id="age_group" name="age_group" placeholder="от 5 до 14 лет">
                                </div>
                                <div class="form-group">
                                    <label for="schedule">Расписание</label>
                                    <input type="text" id="schedule" name="schedule" placeholder="Пн, Ср, Пт">
                                </div>
                                <div class="form-group">
                                    <label for="price">Цена</label>
                                    <input type="text" id="price" name="price" placeholder="1000 сом">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Добавить курс</button>
                        </form>
                    </div>
                    
                    <div class="content-section">
                        <h3>Существующие курсы</h3>
                        <?php if (!empty($courses)): ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Значок</th>
                                        <th>Название</th>
                                        <th>Описание</th>
                                        <th>Возраст</th>
                                        <th>Цена</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($courses as $course): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($course['icon']); ?></td>
                                            <td><?php echo htmlspecialchars($course['title']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($course['description'], 0, 50)); ?>...</td>
                                            <td><?php echo htmlspecialchars($course['age_group']); ?></td>
                                            <td><?php echo htmlspecialchars($course['price']); ?></td>
                                            <td>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_course">
                                                    <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                                    <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Вы уверены?')">Удалить</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>Курсов не найдено.</p>
                        <?php endif; ?>
                    </div>
                
                <?php elseif ($action === 'applications'): ?>
                    <h2>📋 Управление заявками</h2>
                    
                    <?php if (!empty($applications)): ?>
                        <div class="applications-table">
                            <?php foreach ($applications as $app): ?>
                                <div class="application-row">
                                    <div class="app-info">
                                        <h3><?php echo htmlspecialchars($app['child_name']); ?>, <?php echo $app['child_age']; ?> лет</h3>
                                        <p><strong>Курс:</strong> <?php echo htmlspecialchars($app['course_title'] ?? 'Удален'); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($app['parent_email']); ?></p>
                                        <p><strong>Телефон:</strong> <?php echo htmlspecialchars($app['parent_phone']); ?></p>
                                        <p><strong>Дата подачи:</strong> <?php echo date('d.m.Y H:i', strtotime($app['created_at'])); ?></p>
                                        <?php if (!empty($app['message'])): ?>
                                            <p><strong>Комментарий:</strong> <?php echo htmlspecialchars($app['message']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="app-status">
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php
                                                $status_text = [
                                                    'pending' => 'На рассмотрении',
                                                    'approved' => 'Одобрена',
                                                    'rejected' => 'Отклонена'
                                                ];
                                                echo $status_text[$app['status']] ?? 'Неизвестно';
                                            ?>
                                        </span>
                                    </div>
                                    <div class="app-actions">
                                        <?php if ($app['status'] === 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="approve_application">
                                                <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                                <button type="submit" class="btn btn-small btn-success">Одобрить</button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="reject_application">
                                                <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                                <button type="submit" class="btn btn-small btn-danger">Отклонить</button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-small" disabled>
                                                <?php echo $app['status'] === 'approved' ? '✅ Одобрена' : '❌ Отклонена'; ?>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>Заявок не найдено.</p>
                    <?php endif; ?>
                
                <?php elseif ($action === 'users'): ?>
                    <h2>👥 Управление пользователями</h2>
                    
                    <?php if (!empty($users)): ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Имя</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Дата регистрации</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>Пользователей не найдено.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </main>
        </div>
    </div>
</div>

<style>
.admin-wrapper {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 2rem;
}

.admin-sidebar {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    height: fit-content;
}

.admin-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.admin-menu-item {
    display: block;
    padding: 0.75rem 1rem;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.admin-menu-item:hover {
    background: #f0f0f0;
}

.admin-menu-item.active {
    background: #4CAF50;
    color: white;
}

.admin-menu-item.danger:hover {
    background: #f44336;
    color: white;
}

.admin-content {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin: 2rem 0;
}

.stat-box {
    background: #f5f5f5;
    padding: 1.5rem;
    border-radius: 8px;
    text-align: center;
}

.stat-box.highlight {
    background: #fff3cd;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: #4CAF50;
}

.form-section {
    background: #f9f9f9;
    padding: 2rem;
    border-radius: 8px;
    margin: 2rem 0;
}

.add-form {
    max-width: 800px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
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
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
}

.admin-table thead {
    background: #f0f0f0;
}

.admin-table th,
.admin-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.applications-table {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.application-row {
    display: grid;
    grid-template-columns: 1fr 150px 150px;
    gap: 1rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 1.5rem;
}

.app-info h3 {
    margin: 0 0 1rem 0;
}

.app-info p {
    margin: 0.5rem 0;
    font-size: 0.9rem;
}

.app-status,
.app-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.status-badge {
    padding: 0.5rem;
    border-radius: 4px;
    text-align: center;
    font-size: 0.9rem;
}

.status-pending {
    background: #fff3cd;
}

.status-approved {
    background: #d4edda;
}

.status-rejected {
    background: #f8d7da;
}

.role-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.85rem;
    font-weight: 500;
}

.role-admin {
    background: #d4edda;
    color: #155724;
}

.role-user {
    background: #d1ecf1;
    color: #0c5460;
}

.quick-actions {
    display: flex;
    gap: 1rem;
    margin: 2rem 0;
}

@media (max-width: 768px) {
    .admin-wrapper {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .application-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
require_once 'includes/footer.php';
?>
