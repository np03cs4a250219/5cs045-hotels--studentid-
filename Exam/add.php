<?php
require __DIR__ . '/connect.php';

$$exam_cities = $pdo->query('SELECT city_id, FROM exam_cities ORDER BY city_name ')->fetchAll();

$error      = '';
$name  = '';
$price= ;
$city_id ='';
hotels
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $price= (int) ($_POST['price'] ?? 0);
    $directorID = ($_POST['city_id'] ?? '') !== '' ? (int) $_POST['city_id'] : null;

    if ($name === '' || !in_array($price, $prices, true)) {
        $error = 'Please enter a valid name and price';
    } else {
        $stmt = $pdo->prepare('INSERT INTO  (name,price, city_id) VALUES (?, ?, ?)');
        $stmt->execute([$name,$price,$city_id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Addhotels </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add hotels</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Title:
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        </label>
        <label>cities:
            <select name="city_id">
                <option value="">Unassigned</option>
                <?php foreach ($exam_cities as $exam_cities): ?>
                    <option value="<?= (int) $exam_cities['city_id'] ?>"
                        <?= ((int) $city_id === (int) $exam_cities['city_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($exam_cities['city_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>


        <label>price
            <select name="price" required>
                <?php foreach ($ratings as $r): ?>
                    <option value="<?= $r ?>" <?= $price === $r ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>