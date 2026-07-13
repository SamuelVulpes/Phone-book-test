<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора</title>
</head>

<body>

    <div id="left-menu">
        <a href="/admin-panel/students">Студенты</a>
        <a href="/admin-panel/groups">Группы</a>
        <a href="/admin-panel/settings">Настройки</a>
    </div>

    <div id="main-content">
        <?

        ?>

        <div class="panel">
            <?php
            ?>
            <div class="panel-header">
                <div></div>
                <input disabled type="text" placeholder="Имя">
                <input disabled type="text" placeholder="Фамилия">
                <input disabled type="text" placeholder="Отчество">
                <input disabled type="text" placeholder="Номер телефона">
                <input disabled type="text" placeholder="Староста?">
                <div></div>
            </div>
            <div class="panel-info">
                <?
                require_once '/var/www/html/Source/EntityFactory.php';
                $student = EntityFactory::createStudent([
                    'tableName' => 'PHONE_BOOK.STUDENTS'
                ]);
                (array) $students = $student->getAll();
                $result = [];
                foreach ($students as $item) {
                    echo '<div>';
                    echo '<div></div>';
                    foreach ($item as $key => $value) {
                        if ($key === 'id') {
                            continue; // Пропускаем поле 'id'
                        }
                        echo '<p class="panel-item">' . htmlspecialchars($value) . '</p>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <style>
        * {
            margin: 0;
            box-sizing: border-box;

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        #main-content {
            width: 100%;
            padding: 50px 100px;
        }

        input[type=text] {
            height: 30px;
            background-color: transparent;
            border: none;
            border-bottom-width: 2px;
            border-bottom-style: solid;
            border-bottom-color: #222222;
        }
        .panel {
            display: flex;
            flex-direction: column;
            padding: 30px 0 ;

            background-color: #fff;
            border-radius: 35px;
        }
        .panel-info {
            
        }
        
        
        .panel-header > * {
            width: 100%;
        }
        .panel > div > div > div, .panel-header > div {
            width: 50px;
        }
        .panel-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .panel-info > div {
            display: flex;
            gap: 10px;
        }

        .panel-header{
            display: flex;
            gap: 10px;
        }

        body {
            color: #fff;
            display: flex;
            flex-direction: row;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        #left-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;

            width: 250px;
            background-color: #fff;
            color: white;
            padding: 20px;
            box-shadow: 10px 0 10px rgba(255, 255, 255, 0.5);
        }

        #left-menu>a {
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
        }

        .error {
            border: 2px solid red !important;
        }

        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .pop-up {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            color: #000;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
    </style>

</body>

<script type="module" src="/var/www/html/public/js/request.js"></script>
<script>
    // Маска для телефона (формат: +7 (999) 999-99-99)
    function applyPhoneMask(input) {
        let value = input.value.replace(/\D/g, '');

        if (value.length === 0) {
            input.value = '';
            return;
        }

        // Ограничиваем количество цифр
        if (value.length > 11) {
            value = value.slice(0, 11);
        }

        let formatted = '+7';

        if (value.length > 1) {
            formatted += ' (' + value.slice(1, 4);
        }

        if (value.length >= 5) {
            formatted += ') ' + value.slice(4, 7);
        }

        if (value.length >= 8) {
            formatted += '-' + value.slice(7, 9);
        }

        if (value.length >= 10) {
            formatted += '-' + value.slice(9, 11);
        }

        input.value = formatted;
    }

    // Функция валидации формы
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) {
            console.error('Форма не найдена');
            return false;
        }

        // Находим все поля
        const fields = form.querySelectorAll('input, textarea');
        let isValid = true;
        let errorMessages = [];

        fields.forEach(field => {
            const fieldType = field.type || field.tagName.toLowerCase();
            const fieldName = field.name || field.id || 'поле';

            // Убираем предыдущие ошибки
            field.classList.remove('error');
            const existingError = field.nextElementSibling;
            if (existingError && existingError.classList && existingError.classList.contains('error-message')) {
                existingError.remove();
            }

            // Проверяем на наличие текста (не пустое)
            if (field.hasAttribute('required') || field.dataset.required === 'true') {
                const value = field.value.trim();

                if (!value || value === '') {
                    isValid = false;
                    errorMessages.push(`Поле "${fieldName}" обязательно для заполнения`);
                    field.classList.add('error');
                    showError(field, 'Пожалуйста, заполните это поле');
                    return;
                }
            }

            // Валидация email
            if (fieldType === 'email' && field.value.trim() !== '') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(field.value.trim())) {
                    isValid = false;
                    errorMessages.push(`Некорректный email в поле "${fieldName}"`);
                    field.classList.add('error');
                    showError(field, 'Введите корректный email (пример: user@domain.com)');
                }
            }

            // Валидация телефона
            if (field.dataset.phone === 'true' && field.value.trim() !== '') {
                const phoneDigits = field.value.replace(/\D/g, '');
                // Проверяем, что номер содержит 11 цифр (для +7)
                if (phoneDigits.length !== 11) {
                    isValid = false;
                    errorMessages.push(`Некорректный телефон в поле "${fieldName}"`);
                    field.classList.add('error');
                    showError(field, 'Введите корректный номер телефона (11 цифр)');
                }
            }
        });

        // Выводим все ошибки в консоль (для отладки)
        if (!isValid) {
            console.error('Ошибки валидации:', errorMessages.join('; '));
        }

        return isValid;
    }

    // Функция показа ошибки под полем
    function showError(field, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.style.cssText = 'color: red; font-size: 12px; margin-top: 4px;';
        errorDiv.textContent = message;

        // Вставляем после поля
        if (field.nextSibling) {
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        } else {
            field.parentNode.appendChild(errorDiv);
        }
    }

    // Инициализация маски для всех полей телефона
    function initPhoneMasks() {
        document.querySelectorAll('[data-phone="true"]').forEach(input => {
            input.addEventListener('input', function (e) {
                applyPhoneMask(this);
            });

            // Обработка вставки текста
            input.addEventListener('paste', function (e) {
                setTimeout(() => applyPhoneMask(this), 10);
            });

            // Обработка удаления
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' || e.key === 'Delete') {
                    setTimeout(() => {
                        if (this.value.length <= 2) {
                            this.value = '';
                        }
                    }, 10);
                }
            });
        });
    }

    // Обработка отправки формы
    function handleFormSubmit(formId, callback) {
        const form = document.getElementById(formId);
        if (!form) {
            console.error('Форма не найдена');
            return;
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (validateForm(formId)) {
                // Если валидация успешна
                console.log('Форма валидна, отправка данных...');

                // Собираем данные формы
                const formData = new FormData(form);
                const data = {};
                formData.forEach((value, key) => {
                    data[key] = value;
                });

                // Вызываем callback если передан
                if (typeof callback === 'function') {
                    callback(data);
                }

                // Можно отправить данные на сервер
                // fetch('/api/submit', { method: 'POST', body: formData })
                //     .then(response => response.json())
                //     .then(data => console.log('Success:', data))
                //     .catch(error => console.error('Error:', error));

            } else {
                console.log('Форма содержит ошибки');
            }
        });
    }

    // Пример использования:
    // 1. Инициализируем маски для телефонов
    document.addEventListener('DOMContentLoaded', function () {
        initPhoneMasks();

        // 2. Настраиваем обработку формы
        handleFormSubmit('myForm', function (data) {
            console.log('Данные формы:', data);
            alert('Форма успешно отправлена!');
        });
    });
</script>

</html>