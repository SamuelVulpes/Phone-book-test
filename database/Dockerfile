FROM mariadb:10.11

# Копируем конфигурацию
COPY my.cnf /etc/mysql/conf.d/custom.cnf
RUN chmod 644 /etc/mysql/conf.d/custom.cnf

# Скрипты инициализации
COPY init-db.sh /docker-entrypoint-initdb.d/

EXPOSE 3306