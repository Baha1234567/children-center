<?php
/**
 * Страница авторизации и регистрации
 */
require_once 'includes/db.php';
session_start();

$error = '';
$success = '';
$mode = $_GET['mode'] ?? 'login';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        // Авторизация
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error = '⚠️ Пожалуйста, заполните все поля.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    // Запоминаем email в cookie на 30 дней
                    setcookie('remembered_email', $email, time() + (30 * 24 * 60 * 60), '/');
                    
                    header('Location: cabinet.php');
                    exit;
                } else {
                    $error = '❌ Неверный email или пароль.';
                }
            } catch (Exception $e) {
                $error = '❌ Ошибка при авторизации. Попробуйте позже.';
            }
        }
    } 
    elseif ($action === 'register') {
        // Регистрация
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        
        if (empty($name) || empty($email) || empty($password) || empty($password_confirm)) {
            $error = '⚠️ Пожалуйста, заполните все поля.';
        } elseif ($password !== $password_confirm) {
            $error = '⚠️ Пароли не совпадают.';
        } elseif (strlen($password) < 6) {
            $error = '⚠️ Пароль должен содержать минимум 6 символов.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $error = '❌ Пользователь с таким email уже существует.';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
                    $stmt->execute([$name, $email, $hashed_password]);
                    
                    $success = '✅ Регистрация успешна! Теперь вы можете войти.';
                    $mode = 'login';
                }
            } catch (Exception $e) {
                $error = '❌ Ошибка при регистрации. Попробуйте позже.';
            }
        }
    }
}

$pageTitle = 'Вход и регистрация — «Знайка»';
$currentPage = 'auth';
require_once 'includes/header.php';
?>

<section class="auth-hero">
    <div class="container">
        <h1>🔐 Вход в систему</h1>
        <p>Авторизуйтесь или создайте новый аккаунт</p>
    </div>
</section>

<div class="auth-container">
    <div class="auth-box">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Формы -->
        <div class="auth-toggle">
            <button class="auth-tab <?php echo $mode === 'login' ? 'active' : ''; ?>" data-mode="login">Вход</button>
            <button class="auth-tab <?php echo $mode === 'register' ? 'active' : ''; ?>" data-mode="register">Регистрация</button>
        </div>
        
        <!-- Форма входа -->
        <form id="login-form" method="POST" class="auth-form <?php echo $mode === 'login' ? 'active' : ''; ?>">
            <input type="hidden" name="action" value="login">
            
            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="email" id="login-email" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($_COOKIE['remembered_email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="login-password">Пароль</label>
                <input type="password" id="login-password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Войти</button>
            
            <p class="form-note">Впервые здесь? <a href="#" class="switch-form" data-mode="register">Зарегистрируйтесь</a></p>
        </form>
        
        <!-- Форма регистрации -->
        <form id="register-form" method="POST" class="auth-form <?php echo $mode === 'register' ? 'active' : ''; ?>">
            <input type="hidden" name="action" value="register">
            
            <div class="form-group">
                <label for="register-name">Полное имя</label>
                <input type="text" id="register-name" name="name" placeholder="Иван Иванов" required>
            </div>
            
            <div class="form-group">
                <label for="register-email">Email</label>
                <input type="email" id="register-email" name="email" placeholder="your@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="register-password">Пароль</label>
                <input type="password" id="register-password" name="password" placeholder="••••••••" required>
            </div>
            
            <div class="form-group">
                <label for="register-password-confirm">Подтверждение пароля</label>
                <input type="password" id="register-password-confirm" name="password_confirm" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
            
            <p class="form-note">Уже есть аккаунт? <a href="#" class="switch-form" data-mode="login">Войдите</a></p>
        </form>
    </div>
    
    <div class="auth-info">
        <h2>💡 Зачем регистрироваться?</h2>
        <ul>
            <li>✅ Быстро подавать заявки на курсы</li>
            <li>✅ Отслеживать статус ваших заявок</li>
            <li>✅ Получать уведомления о новых курсах</li>
            <li>✅ Управлять профилем вашего ребёнка</li>
            <li>✅ Экономить время при записи на курсы</li>
        </ul>
    </div>
</div>

<style>
.auth-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin: 3rem auto;
    max-width: 1000px;
}

.auth-box {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.auth-toggle {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
}

.auth-tab {
    flex: 1;
    padding: 0.75rem;
    border: 2px solid #ddd;
    background: white;
    cursor: pointer;
    border-radius: 4px;
    font-weight: 500;
    transition: all 0.3s;
}

.auth-tab.active {
    border-color: #4CAF50;
    background: #4CAF50;
    color: white;
}

.auth-form {
    display: none;
}

.auth-form.active {
    display: block;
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
    font-size: 1rem;
}

.form-note {
    text-align: center;
    margin-top: 1rem;
    font-size: 0.9rem;
}

.switch-form {
    color: #4CAF50;
    cursor: pointer;
    text-decoration: underline;
}

.auth-info {
    background: #f5f5f5;
    padding: 2rem;
    border-radius: 8px;
}

.auth-info ul {
    list-style: none;
    padding: 0;
}

.auth-info li {
    padding: 0.5rem 0;
}

@media (max-width: 768px) {
    .auth-container {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.querySelectorAll('.auth-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const mode = this.dataset.mode;
        document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(mode + '-form').classList.add('active');
    });
});

document.querySelectorAll('.switch-form').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const mode = this.dataset.mode;
        document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
        document.querySelector('[data-mode="' + mode + '"]').classList.add('active');
        document.getElementById(mode + '-form').classList.add('active');
    });
});
</script>

<?php
require_once 'includes/footer.php';
?>
