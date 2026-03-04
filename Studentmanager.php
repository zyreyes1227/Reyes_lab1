<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/Student.php';

class StudentManager {
    private PDO $pdo;

    public function __construct() {
            $this->pdo = getConnection();
    }

    
    private function rowToStudent(array $row): Student {
        return new Student(
            (int) $row['id'],
                  $row['id_number'],
                  $row['name'],
                  $row['email'],
                  $row['course']
        );
    }

    
    public function getAll(): array {
        $stmt = $this->pdo->query('SELECT * FROM students ORDER BY id ASC');
        $rows = $stmt->fetchAll();
        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->rowToStudent($row);
        }
        return $list;
    }

    
    public function getById(int $id): ?Student {
        $stmt = $this->pdo->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->rowToStudent($row) : null;
    }

    
    public function add(string $idNumber, string $name, string $email, string $course): Student {
            $cleanId     = htmlspecialchars(trim($idNumber));
        $cleanName   = ucwords(strtolower(htmlspecialchars(trim($name))));
        $cleanEmail  = strtolower(htmlspecialchars(trim($email)));
        $cleanCourse = strtoupper(htmlspecialchars(trim($course)));

        $stmt = $this->pdo->prepare(
            'INSERT INTO students (id_number, name, email, course)
             VALUES (:id_number, :name, :email, :course)'
        );
        $stmt->execute([
            ':id_number' => $cleanId,
            ':name'      => $cleanName,
            ':email'     => $cleanEmail,
            ':course'    => $cleanCourse,
        ]);

    
        $newId = (int) $this->pdo->lastInsertId();
        return new Student($newId, $cleanId, $cleanName, $cleanEmail, $cleanCourse);
    }

    
    public function update(int $id, string $name, string $email, string $course): bool {
        $cleanName   = ucwords(strtolower(htmlspecialchars(trim($name))));
        $cleanEmail  = strtolower(htmlspecialchars(trim($email)));
        $cleanCourse = strtoupper(htmlspecialchars(trim($course)));

        $stmt = $this->pdo->prepare(
            'UPDATE students
             SET name = :name, email = :email, course = :course
             WHERE id = :id'
        );
        $stmt->execute([
            ':name'   => $cleanName,
            ':email'  => $cleanEmail,
            ':course' => $cleanCourse,
            ':id'     => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    
    public function count(): int {
        $row = $this->pdo->query('SELECT COUNT(*) as total FROM students')->fetch();
        return (int) $row['total'];
    }

    
    public function verifyLogin(string $username, string $password): bool {
        $stmt = $this->pdo->prepare(
            'SELECT id FROM users
             WHERE username = :username
               AND password = SHA2(:password, 256)
             LIMIT 1'
        );
        $stmt->execute([
            ':username' => strtolower(trim($username)),
            ':password' => $password,
        ]);
        return $stmt->fetch() !== false;
    }
}
?>