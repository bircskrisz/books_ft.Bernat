<?php

class InstallView
{
    public static function result(array $messages): void
    {
        ?>
<h1>Adatbázis feltöltve</h1>
<div class="msg-success">
    <?php foreach ($messages as $msg): ?>
    <div><?= htmlspecialchars($msg) ?></div>
    <?php endforeach; ?>
</div>
<a href="index.php?view=books" class="btn btn-primary">Ugrás a könyvekhez &rarr;</a>
        <?php
    }
}
