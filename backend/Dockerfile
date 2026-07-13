FROM php:8.2-apache

# Обновление пакетов и установка необходимых компонентов
RUN apt-get update && apt-get install -y \
    curl \
    wget \
    git \
    unzip \
    vim \
    supervisor \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libcurl4-openssl-dev \
    libssl-dev \
    libicu-dev \
    net-tools \
    procps \
    psmisc \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Установка расширений PHP
RUN docker-php-ext-install \
    pdo_mysql \
    mysqli \
    mbstring \
    xml \
    curl \
    gd \
    zip \
    bcmath \
    intl \
    && docker-php-ext-enable mysqli

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Настройка Apache
RUN a2enmod rewrite \
    && a2enmod headers

# Разрешаем использование .htaccess (меняем None на All)
RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Копирование конфигураций PHP
COPY php.ini /usr/local/etc/php/php.ini

# Копирование скрипта запуска
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Создание пользователя
RUN useradd -m -u 1000 appuser

# Копирование исходников
COPY ./src /var/www/html/
RUN chown -R appuser:appuser /var/www/html && \
    chmod -R 755 /var/www/html

# Настройка ServerName для Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

EXPOSE 80

# Создаем скрипт запуска
RUN echo '#!/bin/bash\n\
php /var/www/html/start.php\n\
apache2-foreground' > /usr/local/bin/docker-entrypoint.sh && \
    chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]