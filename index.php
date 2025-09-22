<?php
// index.php - Movie Club landing page
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movie Club</title>
    <?php include __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>

<body class="container py-4">
    <?php include __DIR__ . '/includes/navigation.php'; ?>

    <div class="p-4 bg-light rounded">
        <h1>Welcome to the Movie Club</h1>
        <p>Join us to share your favorite films.</p>
        <p><a href="signup.php" class="btn btn-primary">Sign Up</a></p>
        <p><a href="welcome.php?member=false" class="btn btn-outline-secondary">VIP Area</a></p>
    </div>
</body>

</html>