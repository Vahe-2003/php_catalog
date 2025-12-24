<?php
include_once 'classes.php';
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$msg = "";
if (isset($_POST['login'])) {
    if ($user->login($_POST['username'], $_POST['password'])) {
        header("Location: index.php");
    } else { $msg = "Սխալ մուտքանուն կամ գաղտնաբառ:"; }
}

if (isset($_POST['register'])) {
    if ($user->register($_POST['username'], $_POST['password'])) {
        $msg = "Գրանցումը հաջողվեց: Հիմա կարող եք մուտք գործել:";
    }
}
?>

<!DOCTYPE html>
<html lang="hy">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Մուտք / Գրանցում</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 card p-4 shadow">
            <h3 class="text-center mb-4"><?php echo isset($_GET['signup']) ? 'Գրանցում' : 'Մուտք'; ?></h3>
            <?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>
            
            <form method="post">
                <div class="mb-3">
                    <label>Մուտքանուն</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Գաղտնաբառ</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <?php if(isset($_GET['signup'])): ?>
                    <button type="submit" name="register" class="btn btn-success w-100">Գրանցվել</button>
                    <p class="mt-3 text-center"><a href="login.php">Արդեն ունե՞ք հաշիվ: Մուտք</a></p>
                <?php else: ?>
                    <button type="submit" name="login" class="btn btn-primary w-100">Մուտք</button>
                    <p class="mt-3 text-center"><a href="login.php?signup=1">Ստեղծել նոր հաշիվ</a></p>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
</body>
</html>