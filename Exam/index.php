<!-- <?php
require __DIR__ . '/connect.php';

$page      = max(1, (int) ($_GET['page'] ?? 1));
$perPage   = 5;


$from   = 'FROM exam_hotels m LEFT JOIN exam_cities c ON m.city_id = city_id';
$where  = ' WHERE 1=1';
$params = [];

$countStmt = $pdo->prepare(str_replace('SELECT *', 'SELECT COUNT(*)', $sql));
$countStmt->execute($params);
$totalRows  = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$offset = ($page - 1) * $perPage;
$sql    = "SELECT m.*, d.city_name $from $where ORDER BY m.hotel_id DESC LIMIT $perPage OFFSET $offset";
$sql .= " ORDER BY hotel_id DESC LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Hotels</h1>

    <p>
        <a href="add.php">Add Movie</a>
        <?php if ($hasSearch || $page > 1): ?>
            | <a href="index.php">Back</a>
        <?php endif; ?>
    </p>

    <form method="get">
        <input type="text" name="hname" value="<?= htmlspecialchars($search) ?>" placeholder="enter name">
        <button type="submit">enter</button>
    </form>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <div class="cards">
        <?php foreach ($exam_hotels as $exam_hotels): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($exam_hotels['hotels_id']) ?></p>
                <p>name: <?= htmlspecialchars($exam_hotels['hotel_name']) ?></p>
                <p>price: <?= htmlspecialchars($exam_hotels['price']) ?></p>
                <p>city_name: <?= htmlspecialchars($exam_hotels['city_name'] ?? 'Unassigned') ?></p>
                    <input type="hidden" name="movieID" value="<?= htmlspecialchars($exam_hotels['hotel_id']) ?>">

                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalRows > 0 && $totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="<?= $i === $page ? 'active' : '' ?>"
                   href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</body>
</html> -->






