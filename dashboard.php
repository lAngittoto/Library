<?php
require 'auth.php';
requireLogin();

$user = $_SESSION['user'];
$books = [
    ['title' => 'Introduction to Algorithms',    'author' => 'Cormen et al.',      'status' => 'Available'],
    ['title' => 'Clean Code',                     'author' => 'Robert C. Martin',   'status' => 'Borrowed'],
    ['title' => 'The Pragmatic Programmer',       'author' => 'Hunt & Thomas',      'status' => 'Available'],
    ['title' => 'Design Patterns',                'author' => 'Gang of Four',       'status' => 'Available'],
    ['title' => 'You Don\'t Know JS',             'author' => 'Kyle Simpson',       'status' => 'Borrowed'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — BookVault</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="dash-body">

<nav class="navbar">
    <div class="nav-brand">&#9641; BookVault</div>
    <div class="nav-user">
        <span>&#128100; <?= htmlspecialchars($user['name']) ?> &mdash; <?= htmlspecialchars($user['role']) ?></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<main class="dash-main">
    <div class="alert alert-success">&#10003; Login Successful! Welcome back, <?= htmlspecialchars($user['name']) ?>.</div>

    <h2 class="section-title">Library Catalog</h2>
    <table class="book-table">
        <thead>
            <tr><th>#</th><th>Title</th><th>Author</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($books as $i => $book): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><span class="badge badge-<?= $book['status'] === 'Available' ? 'ok' : 'out' ?>">
                    <?= $book['status'] ?>
                </span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

</body>
</html>