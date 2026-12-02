<!DOCTYPE html>
<html>
<head>
    <title>Booking</title>
</head>
<body>
    <?= $this->include('Menu/menu') ?>

    <h1>Halaman Booking</h1>
    <p>Pengguna aktif: <strong><?= esc($username) ?></strong></p>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color:green;"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <form action="<?= site_url('booking/store') ?>" method="post">
        <?= csrf_field() ?>
        Tajuk / Item Booking: <input type="text" name="title" required><br><br>
        Tarikh: <input type="date" name="date" required><br><br>
        Catatan: <input type="text" name="notes"><br><br>
        <button type="submit">Simpan Booking</button>
    </form>

    <hr>

    <h2>Senarai Booking</h2>
    <?php if (empty($bookings)): ?>
        <p>Belum ada booking.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($bookings as $item): ?>
                <li>
                    <strong><?= esc($item['title']) ?></strong> — <?= esc($item['date']) ?>
                    <?php if (! empty($item['notes'])): ?>
                        (<?= esc($item['notes']) ?>)
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>