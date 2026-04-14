<?php

class CategoryView
{
    public static function list(array $categories): void
    {
        ?>
<div class="toolbar">
    <h1>Kategóriák</h1>
    <a href="index.php?view=category_create" class="btn btn-success">+ Kategória hozzáadása</a>
</div>
<?php if (empty($categories)): ?>
<p style="font-size:13px;">Még nincsenek kategóriák.</p>
<?php else: ?>
<table>
    <thead>
        <tr><th>#</th><th>Név</th><th>Műveletek</th></tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['name']) ?></td>
            <td>
                <a href="index.php?view=books&category_id=<?= $c['id'] ?>" class="btn btn-default">Könyvek</a>
                <a href="index.php?view=category_edit&id=<?= $c['id'] ?>" class="btn btn-primary">Szerkesztés</a>
                <a href="index.php?view=category_delete&id=<?= $c['id'] ?>" class="btn btn-danger" onclick="return confirm('Biztosan törli a kategóriát?')">Törlés</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
        <?php
    }

    public static function form(?array $c): void
    {
        $isEdit = $c !== null;
        ?>
<h1><?= $isEdit ? 'Kategória szerkesztése' : 'Új kategória hozzáadása' ?></h1>
<div class="form-wrap">
    <form method="post" action="index.php?view=<?= $isEdit ? 'category_edit' : 'category_create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><?php endif; ?>
        <div class="form-group">
            <label>Kategória neve *</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($c['name'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-success"><?= $isEdit ? 'Módosítások mentése' : 'Kategória hozzáadása' ?></button>
        <a href="index.php?view=categories" class="btn btn-default">Mégse</a>
    </form>
</div>
        <?php
    }

    public static function notFound(): void
    {
        echo '<p>A kategória nem található. <a href="index.php?view=categories">Vissza a listához</a></p>';
    }
}
