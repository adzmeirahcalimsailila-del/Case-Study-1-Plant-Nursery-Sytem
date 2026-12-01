<?php
require_once 'config.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->execute([$id]);
$plant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plant) { die("Plant not found."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM plants WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Plant</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f8fc; }
        h1 { color: #0a192f; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 500px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-danger { background: #c0392b; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Delete Plant</h1>
    <div class="card">
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($plant['plant_name']) ?></strong> (<?= htmlspecialchars($plant['variety']) ?>) from <strong><?= htmlspecialchars($plant['growing_area']) ?></strong>?</p>
        <form method="POST">
            <button type="submit" class="btn-danger">Yes, Delete</button>
            <a href="index.php" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>