<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class UserDAO
{
    public function findByUsername(string $username): ?array
    {
        $stmt = DatabaseConnection::getInstance()->prepare(
            'SELECT u.*, s.full_name, s.department_id, s.academic_position, s.email, s.office_location, s.phone, s.bio, d.department_name
             FROM user_account u LEFT JOIN staff s ON s.staff_id = u.staff_id LEFT JOIN department d ON d.department_id = s.department_id
             WHERE u.username = ? LIMIT 1'
        );
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }
}
