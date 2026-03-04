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
    public function getName():     string { return $this->name; }
    public function getEmail():    string { return $this->email; }
    public function getCourse():   string { return $this->course; }

   
    public function setName(string $v):   void { $this->name   = $v; }
    public function setEmail(string $v):  void { $this->email  = $v; }
    public function setCourse(string $v): void { $this->course = $v; }

   
    public function getFormattedName(): string {
        return ucwords(trim($this->name));
    }
}


try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,            PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die('<p style="font-family:sans-serif;color:red;padding:30px;">Database connection failed. Make sure MySQL is running and <code>database.sql</code> is imported.</p>');
}


$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;


$stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();


if (!$row) {
    header('Location: home.php');
    exit;
}


$student = new Student((int)$row['id'], $row['id_number'], $row['name'], $row['email'], $row['course']);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $course = trim($_POST['course'] ?? '');

    if (strlen($name)   === 0) $errors[] = 'Name is required.';
    if (strlen($email)  === 0) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    if (strlen($course) === 0) $errors[] = 'Course is required.';

    if (empty($errors)) {

        $student->setName(ucwords(strtolower(htmlspecialchars(trim($name)))));    
        $student->setEmail(strtolower(htmlspecialchars(trim($email))));           
        $student->setCourse(strtoupper(htmlspecialchars(trim($course))));         

        
        $stmt = $pdo->prepare(
            'UPDATE students SET name = :name, email = :email, course = :course WHERE id = :id'
        );
        $stmt->execute([
            ':name'   => $student->getName(),
            ':email'  => $student->getEmail(),
            ':course' => $student->getCourse(),
            ':id'     => $id,
        ]);

        header('Location: home.php');
        exit;
    }
}


$fillName   = $_POST['name']   ?? $student->getName();
$fillEmail  = $_POST['email']  ?? $student->getEmail();
$fillCourse = $_POST['course'] ?? $student->getCourse();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student Record</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Georgia, serif; background: linear-gradient(135deg, #dedbd2, #b0c4b1);
            min-height: 100vh; padding: 50px 20px; }
        .container { max-width: 580px; margin: 0 auto; }
        h1 { font-size: 1.9rem; font-weight: 700; color: #1a1a1a; margin-bottom: 30px; }
        .fg { margin-bottom: 18px; }
        label { display: block; font-size: 0.88rem; color: #444; margin-bottom: 5px; }
        input[type=text], input[type=email] {
            width: 100%; padding: 10px 12px;
            border: 1px solid #ccc; border-radius: 4px;
            font-size: 0.95rem; background: #ccd5ae; outline: none;
        }
        input:focus { border-color: #b5c99a; background: #e9edc9; }
        input[readonly] { background: #e9edc9; color: #555; cursor: not-allowed; }
        .errs {
            background: #fff0f0; border: 1px solid #ffcccc;
            color: #cc0000; padding: 10px 16px;
            border-radius: 4px; font-size: 0.88rem; margin-bottom: 18px;
        }
        .errs li { margin-left: 16px; }
        .btn-save {
            padding: 10px 22px; background: #1a1a1a; color: #fff;
            border: none; border-radius: 4px; font-size: 0.95rem; cursor: pointer;
        }
        .btn-save:hover { background: #333; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Student Record</h1>

    <?php if (!empty($errors)): ?>
        <div class="errs"><ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>


    <form method="POST" action="edit.php?id=<?= $id ?>">
        <div class="fg">
            <label>ID Number</label>
            <input type="text" value="<?= htmlspecialchars($student->getIdNumber()) ?>" readonly>
        </div>
        <div class="fg">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($fillName) ?>">
        </div>
        <div class="fg">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($fillEmail) ?>">
        </div>
        <div class="fg">
            <label>Course</label>
            <input type="text" name="course" value="<?= htmlspecialchars($fillCourse) ?>">
        </div>
        <button type="submit" class="btn-save">Save Todo &#128190;</button>
    </form>
</div>
</body>
</html>