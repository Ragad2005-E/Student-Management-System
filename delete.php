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

if (isset($_GET["confirm"]) && $_GET["confirm"] === "yes") {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    setFlash("success", "Student deleted successfully!");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 25px; text-align: center; border-bottom: 3px solid #ce93d8; }
        .header h1 span { color: #ce93d8; }
        .container { max-width: 480px; margin: 50px auto; padding: 30px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; text-align: center; }
        p { margin: 18px 0 25px; color: #b0b0c0; }
        .btn { padding: 11px 22px; border-radius: 8px; text-decoration: none; font-weight: 700; display: inline-block; }
        .btn-danger { background: #f44336; color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #e0e0e0; margin-left: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Delete <span>Student</span></h1>
</div>

<div class="container">
    <h2>Are you sure?</h2>
    <p>Do you really want to delete <strong><?= htmlspecialchars($student["name"]) ?></strong>? This action cannot be undone.</p>
    <a href="delete.php?id=<?= $id ?>&confirm=yes" class="btn btn-danger">Yes, Delete</a>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</div>

</body>
</html>
