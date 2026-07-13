#!/bin/bash
set -e

echo "=== Запуск контейнера ==="

# Проверка прав на директорию
if [ -d "/var/www/html" ]; then
    echo "Проверка прав на /var/www/html..."
    chown -R appuser:appuser /var/www/html 2>/dev/null || true
    chmod -R 755 /var/www/html 2>/dev/null || true
fi

# Установка зависимостей Composer при наличии composer.json
if [ -f "/var/www/html/composer.json" ]; then
    echo "Установка зависимостей Composer..."
    su -c "composer install --no-interaction --optimize-autoloader" appuser || true
fi

# Запуск Apache
echo "Запуск Apache..."
exec apache2-foreground