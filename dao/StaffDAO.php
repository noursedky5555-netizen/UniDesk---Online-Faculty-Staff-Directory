<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

final class StaffDAO
{
    private string $select = 'SELECT s.*, d.department_name FROM staff s JOIN department d ON d.department_id=s.department_id';
    public function search(string $q = '', ?int $departmentId = null): array
    {
        $where = []; $params = [];
        if ($q !== '') { $where[] = 's.full_name LIKE ?'; $params[] = '%' . trim($q) . '%'; }
        if ($departmentId) { $where[] = 's.department_id = ?'; $params[] = $departmentId; }
        $sql = $this->select . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY s.full_name';
        $stmt = DatabaseConnection::getInstance()->prepare($sql); $stmt->execute($params); return $stmt->fetchAll();
    }
    public function positions(): array
    {
        return DatabaseConnection::getInstance()->query('SELECT DISTINCT academic_position FROM staff ORDER BY academic_position')->fetchAll(PDO::FETCH_COLUMN);
    }
    public function find(int $id): ?array { $stmt=DatabaseConnection::getInstance()->prepare($this->select.' WHERE s.staff_id=?'); $stmt->execute([$id]); return $stmt->fetch() ?: null; }
    public function create(array $d): int { $stmt=DatabaseConnection::getInstance()->prepare('INSERT INTO staff (department_id,full_name,academic_position,email,office_location,phone,bio) VALUES (?,?,?,?,?,?,?)'); $stmt->execute([$d['department_id'],$d['full_name'],$d['academic_position'],$d['email'],$d['office_location'],$d['phone'] ?: null,$d['bio'] ?: null]); return (int)DatabaseConnection::getInstance()->lastInsertId(); }
    public function update(int $id, array $d): void { $stmt=DatabaseConnection::getInstance()->prepare('UPDATE staff SET department_id=?,full_name=?,academic_position=?,email=?,office_location=?,phone=?,bio=? WHERE staff_id=?'); $stmt->execute([$d['department_id'],$d['full_name'],$d['academic_position'],$d['email'],$d['office_location'],$d['phone'] ?: null,$d['bio'] ?: null,$id]); }
    public function delete(int $id): void { $stmt=DatabaseConnection::getInstance()->prepare('DELETE FROM staff WHERE staff_id=?'); $stmt->execute([$id]); }
    public function count(): int { return (int)DatabaseConnection::getInstance()->query('SELECT COUNT(*) FROM staff')->fetchColumn(); }
    public function existsEmail(string $email, ?int $ignoreId=null): bool { $sql='SELECT COUNT(*) FROM staff WHERE email=?'; $p=[$email]; if($ignoreId){$sql.=' AND staff_id<>?';$p[]=$ignoreId;} $s=DatabaseConnection::getInstance()->prepare($sql);$s->execute($p);return (int)$s->fetchColumn()>0; }
}
