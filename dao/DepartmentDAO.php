<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
final class DepartmentDAO
{
    public function all(): array { return DatabaseConnection::getInstance()->query('SELECT * FROM department ORDER BY department_name')->fetchAll(); }
}
