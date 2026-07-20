<?php
require_once 'data.php';
require_once 'helpers.php';

// Doc category_id tu URL, neu khong co thi la null (hien tat ca)
$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;

$filteredProducts = filterByCategory($products, $categoryId);
$total = inventoryValue($products); // Tong kho luon tinh tren TOAN BO, khong theo filter
$rank = rankInventory($total);

// Bao cao theo danh muc
$categoryReport = [];
foreach ($categories as $category) {
    $productsInCategory = filterByCategory($products, $category['id']);
    $categoryReport[] = [
        'name'  => $category['name'],
        'count' => count($productsInCategory),
        'value' => inventoryValue($productsInCategory),
    ];
}

// Map danh muc (id => ten), dung cho renderProductRows
$categoryMap = [];
foreach ($categories as $c) {
    $categoryMap[$c['id']] = $c['name'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>MiniShop — Bao cao kho (Buoi 2)</title>
</head>
<body>
    <h1>MiniShop — Bao cao kho (Buoi 2)</h1>

    <p>
        <a href="index.php">Tat ca</a> |
        <a href="index.php?category_id=1">Ban phim</a> |
        <a href="index.php?category_id=2">Chuot</a> |
        <a href="index.php?category_id=3">Man hinh</a>
    </p>

    <table border="1">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Ten</th>
                <th>Gia</th>
                <th>So luong</th>
                <th>Muc ton</th>
            </tr>
        </thead>
        <tbody>
            <?php renderProductRows($filteredProducts, $categoryMap); ?>
        </tbody>
    </table>

    <h2>Bao cao theo danh muc</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Danh muc</th>
                <th>So SP</th>
                <th>Tong gia tri</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categoryReport as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo $row['count']; ?></td>
                <td><?php echo number_format($row['value']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Tong gia tri kho = <?php echo $total; ?></p>
    <p>Quy mo kho: <?php echo $rank; ?></p>

    <!-- MS_EXPECT inventory_value=<?php echo $total; ?> rank=<?php echo $rank; ?> -->
</body>
</html>