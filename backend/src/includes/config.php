<?php
// Конфигурация приложения
define('APP_NAME', 'Система управления');
define('APP_VERSION', '1.0.0');

// Настройки БД - используем TCP/IP вместо сокета
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');  // Используем 127.0.0.1 вместо localhost
define('DB_NAME', getenv('MYSQL_DATABASE') ?: 'myapp_db');
define('DB_USER', getenv('MYSQL_USER') ?: 'app_user');
define('DB_PASSWORD', getenv('MYSQL_PASSWORD') ?: '1111');
define('DB_PORT', 3306);

// Настройки безопасности
define('JWT_SECRET', getenv('JWT_SECRET') ?: 'your_jwt_secret_key_12345');
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'admin@example.com');

// Настройки сессии
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

// Запуск сессии
session_start();