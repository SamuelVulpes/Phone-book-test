#!/bin/bash
set -e

echo "=== Инициализация базы данных ==="

# Создание базы данных если не существует
mysql -u root -p${MYSQL_ROOT_PASSWORD} << EOF
CREATE DATABASE IF NOT EXISTS ${MYSQL_DATABASE};
CREATE USER IF NOT EXISTS '${MYSQL_USER}'@'%' IDENTIFIED BY '${MYSQL_PASSWORD}';
GRANT ALL PRIVILEGES ON ${MYSQL_DATABASE}.* TO '${MYSQL_USER}'@'%';
FLUSH PRIVILEGES;
EOF

# Импорт начальных данных если есть
if [ -f /docker-entrypoint-initdb.d/init.sql ]; then
    echo "Импорт данных из init.sql..."
    mysql -u root -p${MYSQL_ROOT_PASSWORD} ${MYSQL_DATABASE} < /docker-entrypoint-initdb.d/init.sql
    echo "✅ Импорт завершен"
fi

echo "✅ Инициализация завершена"