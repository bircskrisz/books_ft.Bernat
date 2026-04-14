<?php

class BookView
{
    private static function initials(string $text): string
    {
        $parts = explode(' ', trim($text));
        $ini = '';
        foreach ($parts as $p) {
            if ($p !== '') $ini .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return mb_substr($ini, 0, 2);
    }

    public static function list(array $books, array $authors, array $publishers, array $categories, array $filters): void
    {
        ?>
<div class="toolbar">
    <h1>Könyvek</h1>
    <a href="index.php?view=book_create" class="btn btn-success">+ Könyv hozzáadása</a>
</div>

<form method="get" action="index.php">
    <input type="hidden" name="view" value="books">
    <div class="filters">
        <div>
            <label>Szerző</label>
            <select name="author_id">
                <option value="">Összes szerző</option>
                <?php foreach ($authors as $a): ?>
                <option value="<?= $a['id'] ?>" <?= $filters['author_id'] == $a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Kiadó</label>
            <select name="publisher_id">
                <option value="">Összes kiadó</option>
                <?php foreach ($publishers as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $filters['publisher_id'] == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Kategória</label>
            <select name="category_id">
                <option value="">Összes kategória</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $filters['category_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Szűrés</button>
            <a href="index.php?view=books" class="btn btn-default">Visszaállítás</a>
        </div>
    </div>
</form>

<?php if (empty($books)): ?>
<p style="font-size:13px;">Nem található könyv.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Borító</th>
            <th>Cím</th>
            <th>Szerző</th>
            <th>Kiadó</th>
            <th>Kategória</th>
            <th>Év</th>
            <th>ISBN</th>
            <th>Ár</th>
            <th>Műveletek</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($books as $b): ?>
        <tr>
            <td>
                <?php if ($b['cover_url']): ?>
                <img src="<?= htmlspecialchars($b['cover_url']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" style="width:40px;height:55px;object-fit:cover;border:1px solid #ccc;" onerror="imgFallback(this,'<?= self::initials($b['title']) ?>','book')">
                <?php else: ?>
                <div class="placeholder-img book"><?= self::initials($b['title']) ?></div>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['author_name']) ?></td>
            <td><?= htmlspecialchars($b['publisher_name']) ?></td>
            <td><?= htmlspecialchars($b['category_name']) ?></td>
            <td><?= htmlspecialchars($b['publish_year']) ?></td>
            <td><?= htmlspecialchars($b['isbn']) ?></td>
            <td><?= number_format($b['price'], 0, ',', ' ') ?> Ft</td>
            <td>
                <a href="index.php?view=book_detail&id=<?= $b['id'] ?>" class="btn btn-default">Megtekintés</a>
                <a href="index.php?view=book_edit&id=<?= $b['id'] ?>" class="btn btn-primary">Szerkesztés</a>
                <a href="index.php?view=book_delete&id=<?= $b['id'] ?>" class="btn btn-danger" onclick="return confirm('Biztosan törli ezt a könyvet?')">Törlés</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
        <?php
    }

    public static function detail(array $b, array|false $author): void
    {
        ?>
<p style="margin-bottom:10px;">
    <a href="index.php?view=books" class="btn btn-default">&larr; Vissza</a>
    <a href="index.php?view=book_edit&id=<?= $b['id'] ?>" class="btn btn-primary">Szerkesztés</a>
    <a href="index.php?view=book_delete&id=<?= $b['id'] ?>" class="btn btn-danger" onclick="return confirm('Biztosan törli?')">Törlés</a>
</p>

<div class="detail-box">
    <?php if ($b['cover_url']): ?>
    <img src="<?= htmlspecialchars($b['cover_url']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" onerror="imgFallback(this,'<?= self::initials($b['title']) ?>','book-lg')">
    <?php else: ?>
    <div class="placeholder-img book-lg"><?= self::initials($b['title']) ?></div>
    <?php endif; ?>
    <div class="detail-info">
        <h1 style="margin-bottom:10px;"><?= htmlspecialchars($b['title']) ?></h1>
        <table style="width:auto;">
            <tr><th>Szerző</th><td><?= htmlspecialchars($b['author_name']) ?></td></tr>
            <tr><th>Kiadó</th><td><?= htmlspecialchars($b['publisher_name']) ?></td></tr>
            <tr><th>Kategória</th><td><?= htmlspecialchars($b['category_name']) ?></td></tr>
            <tr><th>Kiadási év</th><td><?= htmlspecialchars($b['publish_year']) ?></td></tr>
            <tr><th>ISBN</th><td><?= htmlspecialchars($b['isbn']) ?></td></tr>
            <tr><th>Ár</th><td><?= number_format($b['price'], 0, ',', ' ') ?> Ft</td></tr>
        </table>
        <?php if ($b['summary']): ?>
        <div class="summary-box"><?= nl2br(htmlspecialchars($b['summary'])) ?></div>
        <?php endif; ?>
    </div>
</div>

<?php if ($author): ?>
<h2>A szerzőről</h2>
<div class="author-box">
    <?php if ($author['photo_url']): ?>
    <img src="<?= htmlspecialchars($author['photo_url']) ?>" alt="<?= htmlspecialchars($author['name']) ?>" onerror="imgFallback(this,'<?= self::initials($author['name']) ?>','author-md')">
    <?php else: ?>
    <div class="placeholder-img author-md"><?= self::initials($author['name']) ?></div>
    <?php endif; ?>
    <div>
        <strong style="font-size:15px;"><?= htmlspecialchars($author['name']) ?></strong>
        <?php if ($author['bio']): ?>
        <p style="font-size:13px; margin-top:8px; line-height:1.6;"><?= nl2br(htmlspecialchars($author['bio'])) ?></p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
        <?php
    }

    public static function form(?array $b, array $authors, array $publishers, array $categories): void
    {
        $isEdit = $b !== null;
        ?>
<h1><?= $isEdit ? 'Könyv szerkesztése' : 'Új könyv hozzáadása' ?></h1>
<div class="form-wrap">
    <form method="post" action="index.php?view=<?= $isEdit ? 'book_edit' : 'book_create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $b['id'] ?>"><?php endif; ?>
        <div class="form-group">
            <label>Cím *</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($b['title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Szerző *</label>
            <select name="author_id" required>
                <option value="">-- válasszon --</option>
                <?php foreach ($authors as $a): ?>
                <option value="<?= $a['id'] ?>" <?= (($b['author_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= htmlspecialchars($a['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Kiadó *</label>
            <select name="publisher_id" required>
                <option value="">-- válasszon --</option>
                <?php foreach ($publishers as $p): ?>
                <option value="<?= $p['id'] ?>" <?= (($b['publisher_id'] ?? '') == $p['id']) ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Kategória *</label>
            <select name="category_id" required>
                <option value="">-- válasszon --</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($b['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Kiadási év *</label>
            <input type="number" name="publish_year" required min="1000" max="2100" value="<?= htmlspecialchars($b['publish_year'] ?? date('Y')) ?>">
        </div>
        <div class="form-group">
            <label>ISBN *</label>
            <input type="text" name="isbn" required value="<?= htmlspecialchars($b['isbn'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Ár (Ft) *</label>
            <input type="number" name="price" required min="0" step="0.01" value="<?= htmlspecialchars($b['price'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Borítókép URL</label>
            <input type="url" name="cover_url" value="<?= htmlspecialchars($b['cover_url'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Összefoglaló</label>
            <textarea name="summary"><?= htmlspecialchars($b['summary'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-success"><?= $isEdit ? 'Módosítások mentése' : 'Könyv hozzáadása' ?></button>
        <a href="index.php?view=books" class="btn btn-default">Mégse</a>
    </form>
</div>
        <?php
    }

    public static function notFound(): void
    {
        echo '<p>A könyv nem található. <a href="index.php?view=books">Vissza a listához</a></p>';
    }
}
