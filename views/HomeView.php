<?php

class HomeView
{
    public static function index(): void
    {
        ?>
<h1>Könyvkatalógus</h1>
<p style="margin-bottom:15px; font-size:13px;">Üdvözöljük! Használja a menüt a könyvek, szerzők, kiadók és kategóriák böngészéséhez.</p>
<ul style="font-size:13px; line-height:2;">
    <li><a href="index.php?view=books">Könyvek</a> - böngészés és szűrés a teljes katalógusban</li>
    <li><a href="index.php?view=authors">Szerzők</a> - szerzők listázása és kezelése</li>
    <li><a href="index.php?view=publishers">Kiadók</a> - kiadók listázása és kezelése</li>
    <li><a href="index.php?view=categories">Kategóriák</a> - kategóriák listázása és kezelése</li>
</ul>
<p style="margin-top:15px; font-size:13px;">
    Első alkalommal? Kattintson az <a href="index.php?view=install">Adatbázis feltöltés</a> gombra a mintaadatok betöltéséhez.
</p>
        <?php
    }
}
