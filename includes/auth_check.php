<?php
/**
 * Функции авторизации и проверки ролей
 */

// Запуск сессии (если не запущена)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Проверка: авторизован ли пользователь
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Проверка: является ли пользователь администратором
 */
function isAdmin(): bool
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Получение ID текущего пользователя
 */
function getCurrentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Получение имени текущего пользователя
 */
function getCurrentUserName(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * Перенаправление на страницу авторизации, если пользователь не вошёл
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: auth.php');
        exit;
    }
}

/**
 * Перенаправление, если пользователь не администратор
 */
function requireAdmin(): void
{
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}
