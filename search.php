<?php
require_once "db.php";

$q = trim($_GET["q"] ?? "");
$results = [];

if ($q !== "") {
    $stmt = $pdo->prepare(
        "SELECT * FROM students
         WHERE name LIKE :search OR email LIKE :search OR major LIKE :search
         ORDER BY name ASC"
    );
    $stmt->execute(["search" => "%$q%"]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0f0f1a; color: #e0e0e0; font-family: 'Inter', sans-serif; line-height: 1.6; }
        .header { background: linear-gradient(135deg, #1a1a2e, #2d1b3d); padding: 30px 20px; text-align: center; border-bottom: 3px solid #ce93d8; }
        .header h1 span { color: #ce93d8; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px; }
        .btn { background: #ce93d8; color: #1a1a2e; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; border: none; cursor: pointer; display: inline-block; }
        .btn-sm { padding: 5px 12px; font-size: 0.85rem; }
        .btn-danger { background: #f44336; color: #fff; }
        .search-box { display: flex; gap: 8px; }
        .search-box input { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #e0e0e0; padding: 10px 15px; border-radius: 8px; outline: none; }
        table { width: 100%; border-collapse: collapse; background: rgba(255,255,255,0.03); border-radius: 12px; overflow: hidden; margin-top: 15px; }
        th, td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.08); text-align: left; }
        th { background: rgba(206,147,216,0.12); color: #ce93d8; }
    </style>
</head>
<body>

<div class="header">
    <h1>Search <span>Students</span></h1>
</div>

<div class="container">
    <div class="top-bar">
        <a href="index.php" class="btn">← Back to List</a>
        <form class="search-box" method="GET" action="search.php">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name, email, major..." required>
            <button type="submit" class="btn">Search</button>
        </form>
    </div>

    <?php if ($q !== ""): ?>
        <p>Found <strong><?= count($results) ?></strong> result(s) for "<strong><?= htmlspecialchars($q) ?></strong>"</p>
    <?php endif; ?>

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
            <?php if (!empty($results)): ?>
                <?php foreach ($results as $index => $s): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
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
                <tr><td colspan="6" style="text-align:center;">No matching students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
