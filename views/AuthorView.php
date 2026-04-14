<?php

class AuthorView
{
    private static function initials(string $name): string
    {
        $parts = explode(' ', trim($name));
        $ini = '';
        foreach ($parts as $p) {
            if ($p !== '') $ini .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return mb_substr($ini, 0, 2);
    }

    public static function list(array $authors): void
    {
        ?>
<div class="toolbar">
    <h1>Szerzők</h1>
    <a href="index.php?view=author_create" class="btn btn-success">+ Szerző hozzáadása</a>
</div>
<?php if (empty($authors)): ?>
<p style="font-size:13px;">Még nincsenek szerzők.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Fotó</th>
            <th>Név</th>
            <th>Életrajz (részlet)</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($authors as $a): ?>
        <tr>
            <td>
                <?php if ($a['photo_url']): ?>
                <img src="<?= htmlspecialchars($a['photo_url']) ?>" alt="<?= htmlspecialchars($a['name']) ?>" style="width:35px;height:45px;object-fit:cover;border:1px solid #ccc;border-radius:50%;" onerror="imgFallback(this,'<?= self::initials($a['name']) ?>','author-sm')">
                <?php else: ?>
                <div class="placeholder-img author-sm"><?= self::initials($a['name']) ?></div>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($a['name']) ?></td>
            <td style="max-width:300px; font-size:12px; color:#555;"><?= htmlspecialchars(mb_substr($a['bio'] ?? '', 0, 100)) ?><?= strlen($a['bio'] ?? '') > 100 ? '…' : '' ?></td>
            <td>
                <a href="index.php?view=books&author_id=<?= $a['id'] ?>" class="btn btn-default">Könyvek</a>
                <a href="index.php?view=author_edit&id=<?= $a['id'] ?>" class="btn btn-primary">Szerkesztés</a>
                <a href="index.php?view=author_delete&id=<?= $a['id'] ?>" class="btn btn-danger" onclick="return confirm('Biztosan törli a szerzőt?')">Törlés</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
        <?php
    }

    public static function form(?array $a): void
    {
        $isEdit = $a !== null;
        ?>
<h1><?= $isEdit ? 'Szerző szerkesztése' : 'Új szerző hozzáadása' ?></h1>
<div class="form-wrap">
    <form method="post" action="index.php?view=<?= $isEdit ? 'author_edit' : 'author_create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $a['id'] ?>"><?php endif; ?>
        <div class="form-group">
            <label>Név *</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($a['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Fotó URL</label>
            <input type="url" name="photo_url" value="<?= htmlspecialchars($a['photo_url'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Életrajz</label>
            <textarea name="bio"><?= htmlspecialchars($a['bio'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-success"><?= $isEdit ? 'Módosítások mentése' : 'Szerző hozzáadása' ?></button>
        <a href="index.php?view=authors" class="btn btn-default">Mégse</a>
    </form>
</div>
        <?php
    }

    public static function notFound(): void
    {
        echo '<p>A szerző nem található. <a href="index.php?view=authors">Vissza a listához</a></p>';
    }
}
