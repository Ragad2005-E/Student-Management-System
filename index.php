<?php
require_once "db.php";

$page = max(1, (int)($_GET["page"] ?? 1));
$perPage = 10;

$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalPages = max(1, (int)ceil($totalStudents / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; line-height: 1.6; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 30px 20px; text-align: center; border-bottom: 3px solid #ce93d8; }
        .header h1 { color: #fff; font-size: 1.8rem; }
        .header h1 span { color: #ce93d8; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; border: none; cursor: pointer; display: inline-block; }
        .btn:hover { background: #e1bee7; }
        .btn-sm { padding: 5px 12px; font-size: 0.85rem; }
        .btn-danger { background: #f44336; color: #fff; }
        .search-box { display: flex; gap: 8px; }
        .search-box input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e0e0e0; padding: 10px 15px; border-radius: 8px; outline: none; }
        table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.03); border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.08); text-align: left; }
        th { background: rgba(206,147,216,0.12); color: #ce93d8; }
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
        .alert-success { background: rgba(76,175,80,0.2); border: 1px solid #4caf50; color: #a5d6a7; }
        .alert-error { background: rgba(244,67,54,0.2); border: 1px solid #f44336; color: #ef9a9a; }
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 25px; }
        .pagination a { padding: 8px 14px; border-radius: 8px; background: rgba(255,255,255,0.05); color: #e0e0e0; text-decoration: none; }
        .pagination a.active { background: #ce93d8; color: #1a1a2e; font-weight: 700; }
    </style>
</head>
<body>

<div class="header">
    <h1>Student <span>Management System</span></h1>
    <p>Al-Aqsa University - Web Development 1</p>
</div>

<div class="container">
    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="top-bar">
        <a href="add.php" class="btn">+ Add Student</a>
        <form class="search-box" method="GET" action="search.php">
            <input type="text" name="q" placeholder="Search name, email, major..." required>
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Major</th>
                <th>GPA</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($students)): ?>
                <?php foreach ($students as $index => $s): ?>
                    <tr>
                        <td><?= $offset + $index + 1 ?></td>
                        <td><?= htmlspecialchars($s["name"]) ?></td>
                        <td><?= htmlspecialchars($s["email"]) ?></td>
                        <td><?= htmlspecialchars($s["major"]) ?></td>
                        <td><?= number_format((float)$s["gpa"], 2) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align:center;">No students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
