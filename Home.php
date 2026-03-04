<?php

session_start();


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit;
}


define('DB_HOST', 'localhost');
define('DB_NAME', 'student_management');
define('DB_USER', 'root');
define('DB_PASS', '');


class Student {
    private int    $id;
    private string $idNumber;
    private string $name;
    private string $email;
    private string $course;

    public function __construct(int $id, string $idNumber, string $name, string $email, string $course) {
        $this->id       = $id;
        $this->idNumber = $idNumber;
        $this->name     = $name;
        $this->email    = $email;
        $this->course   = $course;
    }

    public function getId():       int    { return $this->id; }
    public function getIdNumber(): string { return $this->idNumber; }
    public function getEmail():    string { return $this->email; }
    public function getCourse():   string { return $this->course; }

   
    public function getFormattedName(): string {
        return ucwords(trim($this->name));
    }

   
    public function getNameUpper(): string {
        return strtoupper($this->name);
    }

   
    public function getInitials(): string {
        $parts = explode(' ', trim($this->name));
        $init  = '';
        foreach ($parts as $p) {
            if (!empty($p)) $init .= strtoupper(substr($p, 0, 1));
        }
        return $init;
    }
}


$pdo      = null;
$dbError  = false;
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $dbError = true;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}


if (!$dbError && isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $delId = (int) $_GET['id'];
    $stmt  = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $delId]);
    header('Location: home.php');
    exit;
}


$students = [];
if (!$dbError) {
    $rows = $pdo->query('SELECT * FROM students ORDER BY id ASC')->fetchAll();
    foreach ($rows as $r) {
        $students[] = new Student((int)$r['id'], $r['id_number'], $r['name'], $r['email'], $r['course']);
    }
}


$total = count($students);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Georgia, serif; background: linear-gradient(135deg, #dedbd2, #b0c4b1);
             padding: 40px 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 24px; }
        .btn-add {
            display: block; width: 100%; padding: 10px;
            background: #fff; border: 1.5px solid #ccc; border-radius: 5px;
            text-align: center; font-size: 0.95rem; color: #333;
            text-decoration: none; margin-bottom: 20px;
        }
        .btn-add:hover { background: #f0f0f0; }
        .card {
            background: #fff; border: 1px solid #e0e0e0;
            border-radius: 6px; padding: 18px 20px;
            margin-bottom: 14px; position: relative;
        }
        .card-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .sname { font-size: 1.05rem; font-weight: 700; color: #1a1a1a; }
        .sinfo { font-size: 0.9rem; color: #555; line-height: 1.8; }
        .mwrap { position: relative; }
        .mbtn {
            background: none; border: none; cursor: pointer;
            font-size: 1rem; color: #666; padding: 4px 10px; border-radius: 4px;
        }
        .mbtn:hover { background: #f0f0f0; }
        .drop {
            display: none; position: absolute; right: 0; top: 32px;
            background: #fff; border: 1px solid #ddd; border-radius: 5px;
            box-shadow: 0 4px 14px rgba(0,0,0,.12); z-index: 999; min-width: 120px;
        }
        .drop.open { display: block; }
        .drop a { display: block; padding: 10px 16px; font-size: 0.9rem; color: #333; text-decoration: none; }
        .drop a:hover { background: #f5f5f5; }
        .drop .del { color: #cc0000; }
        .empty { text-align: center; color: #aaa; padding: 50px 0; }
        .db-warn {
            background: #fff8e1; border: 1px solid #ffe082;
            color: #7a5c00; padding: 12px 16px; border-radius: 5px;
            font-size: 0.88rem; margin-bottom: 18px;
        }
        .logout-btn {
            position: fixed; top: 16px; right: 24px;
            font-size: 0.85rem; color: #888; text-decoration: none;
            background: #fff; border: 1px solid #ddd;
            padding: 5px 12px; border-radius: 4px;
        }
        .logout-btn:hover { color: #333; }
    </style>
</head>
<body>
<a href="home.php?logout=1" class="logout-btn">Logout</a>

<div class="container">
    <h1>Student Records</h1>

    <?php if ($dbError): ?>
        <div class="db-warn">
            &#9888; <strong>Database not connected.</strong>
            Make sure MySQL is running and you have imported <code>database.sql</code> in phpMyAdmin.
        </div>
    <?php endif; ?>

    <a href="create.php" class="btn-add">Add Student +</a>

    <?php

    if ($total === 0):
    ?>
        <div class="empty">No students yet. Click "Add Student +" to get started.</div>
    <?php else: ?>

        <?php
        foreach ($students as $student):
            $name     = htmlspecialchars($student->getFormattedName());
            $email    = htmlspecialchars($student->getEmail());
            $course   = htmlspecialchars($student->getCourse());
            $idNumber = htmlspecialchars($student->getIdNumber());
            $id       = $student->getId();
        ?>
        <div class="card">
            <div class="card-head">
                <span class="sname"><?= $name ?></span>
                <div class="mwrap">
                    <button class="mbtn" onclick="toggleMenu(<?= $id ?>)">... &#9662;</button>
                    <div class="drop" id="menu-<?= $id ?>">
                        <a href="edit.php?id=<?= $id ?>">&#9998; Edit</a>
                        <a class="del"
                           href="home.php?action=delete&id=<?= $id ?>"
                           onclick="return confirm('Delete <?= addslashes($name) ?>?')">&#128465; Delete</a>
                    </div>
                </div>
            </div>
            <div class="sinfo">
                <?= $email ?><br>
                <?= $idNumber ?><br>
                <?= $course ?>
            </div>
        </div>
        <?php endforeach; ?>

    <?php endif; ?>
</div>

<script>
function toggleMenu(id) {
    var t    = document.getElementById('menu-' + id);
    var open = t.classList.contains('open');
    document.querySelectorAll('.drop').forEach(function(d) { d.classList.remove('open'); });
    if (!open) t.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.classList.contains('mbtn')) {
        document.querySelectorAll('.drop').forEach(function(d) { d.classList.remove('open'); });
    }
});
</script>
</body>
</html>