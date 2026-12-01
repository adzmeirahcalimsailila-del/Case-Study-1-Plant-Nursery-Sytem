<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM plants ORDER BY id ASC");
$plants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Plant Nursery System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f8fc; }
        h1 { color: #0a192f; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #0a192f; color: white; }
        a { text-decoration: none; color: #007bff; font-weight: bold; }
        .btn-add { background: #0a192f; color: white; padding: 10px 15px; border-radius: 5px; display: inline-block; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>🌱 Plant Nursery Information System</h1>
    <a href="create.php" class="btn-add">+ Add New Plant</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Plant Name</th>
            <th>Variety</th>
            <th>Growing Area</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($plants as $plant): ?>
        <tr>
            <td><?= htmlspecialchars($plant['id']) ?></td>
            <td><?= htmlspecialchars($plant['plant_name']) ?></td>
            <td><?= htmlspecialchars($plant['variety']) ?></td>
            <td><?= htmlspecialchars($plant['growing_area']) ?></td>
            <td><?= htmlspecialchars($plant['quantity']) ?></td>
            <td>
                <a href="view.php?id=<?= $plant['id'] ?>">View</a> | 
                <a href="edit.php?id=<?= $plant['id'] ?>">Edit</a> | 
                <a href="delete.php?id=<?= $plant['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>