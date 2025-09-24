<?php 
    $name = '';
    $movie = '';
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        $movie = $_POST['favorite_movie'] ?? '';

        if (trim($name) === '') {
            $errors[] = 'Name is required';
        }
        if (trim($movie) === '') {
            $errors[] = 'Favorite movie is required';
        }

        if (empty($errors)) {
            $qs = 'ok=1&name=' . urlencode($name) . '&movie=' . urlencode($movie);
            header('Location: signup.php?' . $qs);
            exit;
        }
    }
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Movie Club Sign Up</title>
    <?php include __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>

<body class="p-3">
    <?php include __DIR__ . '/includes/navigation.php'; ?>
    <div class="container">
        <h1>Sign Up</h1>

        <!-- FLASH MESSAGE -->
        <?php if (isset($_GET['ok']) && $_GET['ok'] == '1'): ?>
            <div class="alert alert-success">
                Thanks <?= htmlspecialchars($_GET['name']); ?>, we've added your favorite movie <?= htmlspecialchars($_GET['movie']); ?> to our club list.
                <div class="mt-2"><a href="welcome.php?member=true" class="btn btn-success">Go to VIP Area</a></div>
            </div>
        <?php endif; ?>
        <!-- END FLASH MESSAGE -->

        <!-- Error Message -->
        <?php if (($errors)): ?>
            <div class="alert alert-danger">
                Please fix:
                <ul>
                    <?php foreach ($errors as $msg): ?>
                        <li><?= htmlspecialchars($msg); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $errors): ?>
           

        <form action="signup.php" method="post" class="mb-3">
            <label class="form-label">Name
                <input class="form-control" type="text" name="name" value="<?= htmlspecialchars($name) ?>">
            </label>
            <label class="form-label mt-2">Favorite Movie
                <input class="form-control" type="text" name="favorite_movie" value="<?= htmlspecialchars($movie) ?>">
            </label>
            <button class="btn btn-primary mt-3" type="submit">Submit</button>
        </form>
    
    <?php else: ?>
        <h2>Raw POST</h2>
        <pre><?php var_dump($_POST); ?></pre>
    <?php endif; ?>
    </div>
</body>

</html>