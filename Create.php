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


    public function getFormattedName(): string {
        return ucwords(trim($this->name));
    }
}

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idNumber = trim($_POST['idNumber'] ?? '');
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $course   = trim($_POST['course']   ?? '');


    if (strlen($idNumber) === 0) $errors[] = 'ID Number is required.';
    if (strlen($name)     === 0) $errors[] = 'Name is required.';
    if (strlen($email)    === 0) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    if (strlen($course) === 0) $errors[] = 'Course is required.';


    if (is_numeric($idNumber) && (int)$idNumber < 0) {
        $errors[] = 'ID Number must be positive.';
    }

    if (empty($errors)) {
        try {
            $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            $student = new Student(
                0,
                htmlspecialchars(trim($idNumber)),
                ucwords(strtolower(htmlspecialchars(trim($name)))), 
                strtolower(htmlspecialchars(trim($email))),            
                strtoupper(htmlspecialchars(trim($course)))            
            );

           
            $stmt = $pdo->prepare(
                'INSERT INTO students (id_number, name, email, course)
                 VALUES (:id_number, :name, :email, :course)'
            );
            $stmt->execute([
                ':id_number' => $student->getIdNumber(),
                ':name'      => $student->getName(),
                ':email'     => $student->getEmail(),
                ':course'    => $student->getCourse(),
            ]);

            header('Location: home.php');
            exit;

        } catch (Exception $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Student Record</title>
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
        .errs {
            background: #fff0f0; border: 1px solid #ffcccc;
            color: #cc0000; padding: 10px 16px;
            border-radius: 4px; font-size: 0.88rem; margin-bottom: 18px;
        }
        .errs li { margin-left: 16px; }
        .row { display: flex; gap: 12px; align-items: center; margin-top: 10px; }
        .btn-sub {
            padding: 10px 22px; background: #1a1a1a; color: #fff;
            border: none; border-radius: 4px; font-size: 0.95rem; cursor: pointer;
        }
        .btn-sub:hover { background: #333; }
        .btn-cancel { font-size: 0.95rem; color: #555; text-decoration: none; }
        .btn-cancel:hover { color: #000; }
    </style>
</head>
<body>
<div class="container">
    <h1>Create Student Record</h1>

    <?php if (!empty($errors)): ?>
        <div class="errs"><ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <div class="fg">
            <label>ID Number</label>
            <input type="text" name="idNumber"
                   value="<?= htmlspecialchars($_POST['idNumber'] ?? '') ?>"
                   placeholder="e.g. 213123">
        </div>
        <div class="fg">
            <label>Name</label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                   placeholder="e.g. Juan Dela Cruz">
        </div>
        <div class="fg">
            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="e.g. juan@umindanao.edu.ph">
        </div>
        <div class="fg">
            <label>Course</label>
            <input type="text" name="course"
                   value="<?= htmlspecialchars($_POST['course'] ?? '') ?>"
                   placeholder="e.g. BSCS">
        </div>
        <div class="row">
            <button type="submit" class="btn-sub">Add Student &#10140;</button>
            <a href="home.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>