<?php
require_once 'config.php';
$id = $_GET['id'] ?? 0;
$error = '';

$stmt = $pdo->prepare("SELECT * FROM plants WHERE id = ?");
$stmt->execute([$id]);
$plant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plant) { die("Plant not found."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plant_name = trim($_POST['plant_name'] ?? '');
    $variety = trim($_POST['variety'] ?? '');
    $growing_area = trim($_POST['growing_area'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');

    if (empty($plant_name) || empty($variety) || empty($growing_area) || $quantity === '') {
        $error = 'All fields are required.';
    } elseif (!ctype_digit($quantity) && $quantity !== '0') {
        $error = 'Quantity must be a whole number.';
    } else {
        $stmt = $pdo->prepare("UPDATE plants SET plant_name=?, variety=?, growing_area=?, quantity=? WHERE id=?");
        $stmt->execute([$plant_name, $variety, $growing_area, (int)$quantity, $id]);
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Plant</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f4f8fc; }
        h1 { color: #0a192f; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 15px; background: #0a192f; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Edit Plant</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $plant['id'] ?>">
        <label>Plant Name</label>
        <input type="text" name="plant_name" value="<?= htmlspecialchars($plant['plant_name']) ?>" maxlength="150" required>
        <label>Variety</label>
        <input type="text" name="variety" value="<?= htmlspecialchars($plant['variety']) ?>" maxlength="100" required>
        <label>Growing Area</label>
        <input type="text" name="growing_area" value="<?= htmlspecialchars($plant['growing_area']) ?>" maxlength="50" required>
        <label>Quantity</label>
        <input type="number" name="quantity" value="<?= htmlspecialchars($plant['quantity']) ?>" min="0" step="1" required>
        <button type="submit">Update Plant</button>
        <a href="index.php" style="margin-left: 10px; color: #666;">Cancel</a>
    </form>
</body>
</html>