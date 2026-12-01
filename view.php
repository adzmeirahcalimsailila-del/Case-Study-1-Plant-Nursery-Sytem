<?php
require_once 'config.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->execute([$id]);
$plant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plant) {
    die("Plant not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Plant</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f8fc; }
        h1 { color: #0a192f; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        p { font-size: 16px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Plant Details</h1>
    <div class="card">
        <p><strong>ID:</strong> <?= htmlspecialchars($plant['id']) ?></p>
        <p><strong>Plant Name:</strong> <?= htmlspecialchars($plant['plant_name']) ?></p>
        <p><strong>Variety:</strong> <?= htmlspecialchars($plant['variety']) ?></p>
        <p><strong>Growing Area:</strong> <?= htmlspecialchars($plant['growing_area']) ?></p>
        <p><strong>Quantity:</strong> <?= htmlspecialchars($plant['quantity']) ?></p>
    </div>
    <br>
    <a href="index.php">← Back to List</a>
</body>
</html>