<?php
// signup.php - sign-up form with PRG and validation
// Initialize variables
$errors = [];
$name = '';
$movie = '';

// Handle POST: validate and either set errors (don't redirect) or redirect with PRG
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // grab and trim inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $movie = isset($_POST['favorite_movie']) ? trim($_POST['favorite_movie']) : '';

    // validation
    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($movie === '') {
        $errors[] = 'Favorite movie is required.';
    }

    if (empty($errors)) {
        // All good: redirect with PRG
        $qs = http_build_query([
            'ok' => 1,
            'name' => $name,
            'movie' => $movie
        ]);
        header('Location: signup.php?' . $qs);
        exit;
    }
} else {
    // If GET and ok=1 present, populate from query string for flash
    if (isset($_GET['ok']) && $_GET['ok'] == 1) {
        $name = isset($_GET['name']) ? $_GET['name'] : '';
        $movie = isset($_GET['movie']) ? $_GET['movie'] : '';
    }
}

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up</title>
    <?php include __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>

<body class="container py-4">
    <?php include __DIR__ . '/includes/navigation.php'; ?>

    <div class="p-4 bg-light rounded">
        <h1>Sign Up for Movie Club</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['ok']) && $_GET['ok'] == 1): ?>
            <div class="alert alert-success" role="alert">
                <?php echo 'Thanks ' . htmlspecialchars($name) . ", we've added your favorite movie " . htmlspecialchars($movie) . " to our club list."; ?>
                <div class="mt-3">
                    <a href="welcome.php?member=true" class="btn btn-success">Go to VIP Area</a>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="signup.php">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
            </div>
            <div class="mb-3">
                <label for="favorite_movie" class="form-label">Favorite Movie</label>
                <input type="text" class="form-control" id="favorite_movie" name="favorite_movie" value="<?php echo htmlspecialchars($movie); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>

    </div>
</body>

</html>