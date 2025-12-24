<?php
include_once 'classes.php';

// Ստուգում ենք՝ արդյոք օգտատերը մուտք է գործել
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$productObj = new Product($db);

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    if ($productObj->add($title, $description)) {
        $message = "<div class='alert alert-success'>Ապրանքը հաջողությամբ ավելացվեց: <a href='index.php'>Տեսնել ցանկը</a></div>";
    } else {
        $message = "<div class='alert alert-danger'>Տեղի է ունեցել սխալ:</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ավելացնել Ապրանք</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 card p-4 shadow">
            <h3 class="text-center mb-4">Ավելացնել նոր ապրանք</h3>
            
            <?php echo $message; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Ապրանքի անվանումը</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Նկարագրություն</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Ավելացնել</button>
                    <a href="index.php" class="btn btn-secondary">Հետ դեպի կատալոգ</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>