<?php

require_once("/var/www/html/classes/(1)Database.php");

try {
    // Создаем базу данных
    $phoneBook = new Database("PHONE_BOOK");

    // Регистрируем таблицы
    $groups = $phoneBook->registrateTable('GROUPS');
    $groups->addColumn(COLUMNTYPE::VARCHAR, 'name')
           ->setLength(50);

    $students = $phoneBook->registrateTable('STUDENTS');
    $students->addColumn(COLUMNTYPE::VARCHAR, 'name')
             ->setLength(50);
    $students->addColumn(COLUMNTYPE::VARCHAR, 'surname')
             ->setLength(50);
    $students->addColumn(COLUMNTYPE::VARCHAR, 'patronymic')
             ->setLength(50)
             ->nullable();
    $students->addColumn(COLUMNTYPE::VARCHAR, 'phone_number')
             ->setLength(18);
    $students->addColumn(COLUMNTYPE::BOOLEAN, 'praepostor')
             ->setDefault(false);
    $students->addColumn(COLUMNTYPE::INT, 'group_id')
             ->setForeignKey($groups, 'id');

    // Создаем все таблицы
    $phoneBook->createAllTables();
    
    // Создаем базу данных
    $accounts = new Database("ACCOUNTS");

    // Регистрируем таблицы
    $users = $accounts->registrateTable('USERS');
    $users->addColumn(COLUMNTYPE::VARCHAR, 'login')
          ->setLength(50);
    $users->addColumn(COLUMNTYPE::VARCHAR, 'email')
          ->setLength(100);
    $users->addColumn(COLUMNTYPE::VARCHAR, 'password')
          ->setLength(30);
    $users->addColumn(COLUMNTYPE::VARCHAR, 'token')
          ->setLength(32)
          ->nullable();

    
    $usersRoles = $accounts->registrateTable('USERS_ROLES');
    $usersRoles->addColumn(COLUMNTYPE::VARCHAR, 'name')
               ->setLength(50);
    $usersRoles->addColumn(COLUMNTYPE::INT, 'user_id')
               ->setForeignKey($users, 'id');

    // Создаем все таблицы
    $accounts->createAllTables();
    echo "Databases and tables created successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
