<?php
declare(strict_types=1);

// Run once after schema.sql: php database/seed_users.php
require_once __DIR__ . '/../config/database.php';
$pdo = DatabaseConnection::getInstance();
$users = [
    ['admin', 'Admin@123', 'ADMIN', null],
    ['student', 'Student@123', 'STUDENT', null],
    ['faculty.lina', 'Faculty@123', 'FACULTY_STAFF', 1],
];
$statement = $pdo->prepare('INSERT INTO user_account (username,password_hash,role,staff_id) VALUES (?,?,?,?)');
foreach ($users as [$username, $password, $role, $staffId]) {
    $statement->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role, $staffId]);
}
echo "Demo users created.\n";
