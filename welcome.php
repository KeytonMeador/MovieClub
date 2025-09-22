<?php
// welcome.php - VIP area
if (!isset($_GET['member']) || $_GET['member'] !== 'true') {
    header('Location: signup.php');
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    <?php include __DIR__ . '/includes/bootstrapcdnlinks.php'; ?>
</head>

<body class="container py-4">
    <?php include __DIR__ . '/includes/navigation.php'; ?>

    <div class="p-4 bg-light rounded">
        <h1>Welcome, Movie Club member!</h1>
        <p>Thanks for being part of our club.</p>
    </div>
</body>

</html>