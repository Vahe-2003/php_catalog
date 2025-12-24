<?php
include_once 'classes.php';
$database = new Database();
$db = $database->getConnection();
$productObj = new Product($db);
$products = $productObj->getAll();
?>

<!DOCTYPE html>
<html lang="hy">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Կատալոգ</title>
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Իմ Կատալոգը</a>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="text-white me-3">Ողջույն, <?php echo $_SESSION['username']; ?></span>
                <a href="add_product.php" class="btn btn-sm btn-outline-success">Ավելացնել Ապրանք</a>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Ելք</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-primary">Մուտք / Գրանցում</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Վերջին ապրանքները</h2>
    <div class="row">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $p): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($p['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($p['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning text-center">Նոր նորություններ չկան</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>