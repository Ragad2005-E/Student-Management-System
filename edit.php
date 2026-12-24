<?php
require_once "db.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("error", "Student not found.");
    header("Location: index.php");
    exit;
}

$allowedMajors = ["Computer Science", "Information Technology", "Data Science", "Cybersecurity"];
$errors = [];
$name  = $student["name"];
$email = $student["email"];
$major = $student["major"];
$gpa   = $student["gpa"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $major = trim($_POST["major"] ?? "");
    $gpa   = trim($_POST["gpa"] ?? "");

    if (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (!in_array($major, $allowedMajors)) {
        $errors[] = "Please select a valid major.";
    }
    if (!is_numeric($gpa) || $gpa < 0 || $gpa > 4) {
        $errors[] = "GPA must be a number between 0.00 and 4.00.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $errors[] = "This email is already used by another student.";
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, major = ?, gpa = ? WHERE id = ?");
        $stmt->execute([$name, $email, $major, (float)$gpa, $id]);
        setFlash("success", "Student updated successfully!");
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px; text-align: center; border-bottom: 3px solid #ce93d8; }
        .header h1 span { color: #ce93d8; }
        .container { max-width: 500px; margin: 30px auto; padding: 25px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #b0b0c0; }
        input, select { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e0e0e0; padding: 11px; border-radius: 8px; outline: none; }
        select option { background: #1a1a2e; color: #fff; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 12px 20px; border-radius: 8px; border: none; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; margin-left: 10px; }
        .alert-error { background: rgba(244,67,54,0.2); border: 1px solid #f44336; color: #ef9a9a; padding: 12px; border-radius: 8px; margin-bottom: 18px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Edit <span>Student</span></h1>
</div>

<div class="container">
    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <?php foreach ($errors as $err): ?>
                <div>• <?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="major">Major</label>
            <select id="major" name="major" required>
                <?php foreach ($allowedMajors as $m): ?>
                    <option value="<?= $m ?>" <?= $major === $m ? 'selected' : '' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="gpa">GPA (0.00 - 4.00)</label>
            <input type="number" step="0.01" min="0" max="4" id="gpa" name="gpa" value="<?= htmlspecialchars($gpa) ?>" required>
        </div>

        <button type="submit" class="btn">Update Student</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
