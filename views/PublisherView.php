<?php

class PublisherView
{
    public static function list(array $publishers): void
    {
        ?>
<div class="toolbar">
    <h1>Kiadók</h1>
    <a href="index.php?view=publisher_create" class="btn btn-success">+ Kiadó hozzáadása</a>
</div>
<?php if (empty($publishers)): ?>
<p style="font-size:13px;">Még nincsenek kiadók.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>#</th><th>Név</th><th>Műveletek</th></tr>
    </thead>
    <tbody>
        <?php foreach ($publishers as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td>
                <a href="index.php?view=books&publisher_id=<?= $p['id'] ?>" class="btn btn-default">Könyvek</a>
                <a href="index.php?view=publisher_edit&id=<?= $p['id'] ?>" class="btn btn-primary">Szerkesztés</a>
                <a href="index.php?view=publisher_delete&id=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('Biztosan törli a kiadót?')">Törlés</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
        <?php
    }

    public static function form(?array $p): void
    {
        $isEdit = $p !== null;
        ?>
<h1><?= $isEdit ? 'Kiadó szerkesztése' : 'Új kiadó hozzáadása' ?></h1>
<div class="form-wrap">
    <form method="post" action="index.php?view=<?= $isEdit ? 'publisher_edit' : 'publisher_create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><?php endif; ?>
        <div class="form-group">
            <label>Kiadó neve *</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($p['name'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-success"><?= $isEdit ? 'Módosítások mentése' : 'Kiadó hozzáadása' ?></button>
        <a href="index.php?view=publishers" class="btn btn-default">Mégse</a>
    </form>
</div>
        <?php
    }

    public static function notFound(): void
    {
        echo '<p>A kiadó nem található. <a href="index.php?view=publishers">Vissza a listához</a></p>';
    }
}
