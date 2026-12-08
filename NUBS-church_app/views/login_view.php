<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Church Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

<div class="login-split">

    <!-- Photo panel -->
    <div class="login-photo-panel">
        <img src="assets/img/gallery-2.jpg" alt="Church community" class="login-photo">
        <div class="login-photo-overlay"></div>
        <div class="login-photo-caption">
            <h2>Welcome Back</h2>
            <p>Manage members, events, attendance, and contributions all in one place.</p>
        </div>
    </div>

    <!-- Login form panel -->
    <div class="login-form-panel">
        <div class="login-card">
            <div class="login-brand">⛪ Church Management System</div>
            <h1 class="login-title">Administrator Login</h1>
            <p class="subtitle">Sign in to manage members, events, and records</p>

            <?php if ($error): ?>
                <div class="alert error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form class="form-box login-form" method="post">
                <?= csrfField() ?>
                <div class="form-row">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn gold btn-full">Log In</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
