
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthMate</title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <span class="brand-mark">H</span>
            <span>HealthMate</span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link" href="<?= $link->url('home.index') ?>">
                <span aria-hidden="true">⌂</span> Dashboard
            </a>
            <a class="nav-link" href="<?= $link->url('home.workout') ?>">
                <span aria-hidden="true">＋</span> Add your workout
            </a>
            <a class="nav-link" href="<?= $link->url('exercise.index') ?>">
                <span aria-hidden="true">▦</span> Exercises
            </a>
        </nav>

        <div class="sidebar-note">
            <?php if ($user->isLoggedIn()): ?>
                <p class="sidebar-note-title">Signed in as <?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?></p>
                <a class="nav-link" href="<?= htmlspecialchars($link->url('auth.logout')) ?>">Log out</a>
            <?php else: ?>
                <p class="sidebar-note-title">Welcome to HealthMate</p>
                <a class="nav-link" href="<?= htmlspecialchars($link->url('auth.login')) ?>">Log in</a>
            <?php endif; ?>
            <p>Keep track of your training and celebrate your progress.</p>
        </div>
    </aside>

    <main class="main-content">
        <?= $contentHTML ?>
    </main>
</div>
<script src="<?= $link->asset('js/script.js') ?>" defer></script>
</body>
</html>
