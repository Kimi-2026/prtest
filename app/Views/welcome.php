<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <?= $this->include('Menu/menu') ?>

    <h1>Selamat Datang, <?= esc(session()->get('username')) ?></h1>
    <p>Anda telah log masuk sebagai <strong><?= esc(session()->get('username')) ?></strong>.</p>
</body>
</html>