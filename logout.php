<?php
/**
 * Выход из системы
 */
session_start();
session_unset();
session_destroy();
header('Location: index.php');
exit;
