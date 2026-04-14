<?php

class Install
{
    private PDO $pdo;

    private array $categories = [
        'Sci-fi', 'Fantasy', 'Életrajz', 'Romantikus', 'Krimi',
        'Thriller', 'Történelmi regény', 'Önfejlesztés', 'Horror', 'Kaland',
        'Költészet', 'Klasszikus', 'Ismeretterjesztő', 'Bűnügyi', 'Dráma',
    ];

    private array $publishers = [
        'Penguin Random House', 'HarperCollins', 'Simon & Schuster',
        'Hachette Book Group', 'Macmillan Publishers', 'Oxford University Press',
        'Scribner', 'Tor Books', 'Bloomsbury', 'Vintage Books',
        'Farrar Straus and Giroux', 'Little Brown and Company',
    ];

    private array $authorsData = [
        [
            'name'      => 'Frank Herbert',
            'bio'       => 'Frank Herbert (1920–1986) amerikai sci-fi szerző volt, akit leginkább a Dűne-sorozatról ismernek. Műveiben az ökológia, a vallás, a politika és az emberi evolúció témáit dolgozta fel részletesen kidolgozott fikciós univerzumokban.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8b/Frank_Herbert_-_1984.jpg/220px-Frank_Herbert_-_1984.jpg',
        ],
        [
            'name'      => 'J.R.R. Tolkien',
            'bio'       => 'John Ronald Reuel Tolkien (1892–1973) angol író és tudós volt. Megalkotta Középföld mitológiáját, beleértve annak nyelveit, történelmét és népeit. A Gyűrűk Ura trilógia szerzőjeként vált világszerte ismertté.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d4/J._R._R._Tolkien%2C_ca._1925.jpg/220px-J._R._R._Tolkien%2C_ca._1925.jpg',
        ],
        [
            'name'      => 'Agatha Christie',
            'bio'       => 'Dame Agatha Christie (1890–1976) angol bűnügyi írónő volt, aki 66 detektívregényt írt. Minden idők legtöbb példányban eladott szépirodalmi szerzője: könyveiből több mint kétmilliárd fogyott el világszerte.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/cf/Agatha_Christie.png/220px-Agatha_Christie.png',
        ],
        [
            'name'      => 'George Orwell',
            'bio'       => 'Eric Arthur Blair (1903–1950), írói nevén George Orwell, angol regényíró és publicista volt. Az Állatok farmja és az 1984 című művei az angol irodalom klasszikusai közé tartoznak, és máig meghatározó politikai allegóriák.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/George_Orwell_press_photo.jpg/220px-George_Orwell_press_photo.jpg',
        ],
        [
            'name'      => 'Isaac Asimov',
            'bio'       => 'Isaac Asimov (1920–1992) orosz születésű amerikai író és biokémia professzor volt. Több mint 500 könyvet írt; legismertebb sorozatai az Alapítvány és a Robotok világa, amelyek alapvetően formálták a modern sci-fi irodalmat.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/34/Isaac.Asimov01.jpg/220px-Isaac.Asimov01.jpg',
        ],
        [
            'name'      => 'Jane Austen',
            'bio'       => 'Jane Austen (1775–1817) angol regényírónő volt, akinek romantikus társadalmi regényei az angol vidéki nemesség életét örökítik meg. A Büszkeség és balítélet és az Értelem és érzelem szerzőjeként a világirodalom egyik legolvasottabb klasszikusa.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/cc/CassandraAusten-JaneAusten%28c.1810%29_hires.jpg/220px-CassandraAusten-JaneAusten%28c.1810%29_hires.jpg',
        ],
        [
            'name'      => 'Stephen King',
            'bio'       => 'Stephen King (1947–) amerikai horror- és thrillertszerző, akit a „Horror Királyaként" emlegetnek. Több mint 60 regényt publikált; ikonikus művei közé tartozik A ragyogás, a Ez és a Különös esetek.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e3/Stephen_King%2C_Comicon.jpg/220px-Stephen_King%2C_Comicon.jpg',
        ],
        [
            'name'      => 'Yuval Noah Harari',
            'bio'       => 'Yuval Noah Harari (1976–) izraeli történész és egyetemi tanár. A Sapiens – Az emberiség rövid története, a Homo Deus és a 21 lecke a 21. századra című könyvei világszerte bestsellerek lettek, és újragondolták az emberiség múltját és jövőjét.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/18/Yuval_Noah_Harari_cropped.jpg/220px-Yuval_Noah_Harari_cropped.jpg',
        ],
        [
            'name'      => 'Gabriel García Márquez',
            'bio'       => 'Gabriel García Márquez (1927–2014) kolumbiai Nobel-díjas regényíró volt, akit a mágikus realizmus megteremtőjeként tartanak számon. A Száz év magány és a Szerelem a kolera idején szerzőjeként vált a latin-amerikai irodalom jelképévé.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0f/Gabriel_Garcia_Marquez.jpg/220px-Gabriel_Garcia_Marquez.jpg',
        ],
        [
            'name'      => 'Fjodor Dosztojevszkij',
            'bio'       => 'Fjodor Mihajlovics Dosztojevszkij (1821–1881) orosz regényíró volt, akinek művei a 19. századi Oroszország politikai, társadalmi és lelki válságaiban az emberi pszichét vizsgálják mélységes empátiával és filozofikus erővel.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/40/Dostoevsky_1872.jpg/220px-Dostoevsky_1872.jpg',
        ],
        [
            'name'      => 'Lev Tolsztoj',
            'bio'       => 'Lev Nyikolajevics Tolsztoj (1828–1910) orosz regényíró, akit minden idők egyik legnagyobb írójának tartanak. A Háború és béke és az Anna Karenina a realista prózairodalom csúcsteljesítményei, amelyek az emberi élet teljességét ábrázolják.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c6/L.N.Tolstoy_Prokudin-Gorsky.jpg/220px-L.N.Tolstoy_Prokudin-Gorsky.jpg',
        ],
        [
            'name'      => 'Ernest Hemingway',
            'bio'       => 'Ernest Hemingway (1899–1961) Nobel-díjas amerikai regényíró volt, akit tömör, egyszerű prózastílusáról ismernek. Az öreg halász és a tenger és a Búcsú a fegyverektől szerzőjeként meghatározta a 20. századi irodalom arculatát.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/28/ErnestHemingway.jpg/220px-ErnestHemingway.jpg',
        ],
        [
            'name'      => 'Virginia Woolf',
            'bio'       => 'Virginia Woolf (1882–1941) angol írónő, a modernista irodalom egyik legmeghatározóbb alakja. Az úgynevezett tudatfolyam-technikát alkalmazta olyan regényeiben, mint a Mrs. Dalloway és a Hullámok, ezzel új irányt szabva az elbeszélő prózának.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/George_Charles_Beresford_-_Virginia_Woolf_in_1902_-_Restoration.jpg/220px-George_Charles_Beresford_-_Virginia_Woolf_in_1902_-_Restoration.jpg',
        ],
        [
            'name'      => 'Franz Kafka',
            'bio'       => 'Franz Kafka (1883–1924) prágai születésű, németül alkotó cseh-osztrák regényíró volt. Az átváltozás és A per szerzőjeként ismert; műveiben az elidegenedés, a bürokratikus abszurditás és az egzisztenciális szorongás témái köszönnek vissza.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Kafka_portrait.jpg/220px-Kafka_portrait.jpg',
        ],
        [
            'name'      => 'Toni Morrison',
            'bio'       => 'Toni Morrison (1931–2019) Nobel-díjas amerikai írónő volt, akinek regényei az afroamerikai tapasztalatot dolgozzák fel epikus erővel és gazdag nyelvezettel. A Szeretett lány Pulitzer-díjas regényével a 20. századi irodalom egyik meghatározó hangjává vált.',
            'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/04/Toni_Morrison_2008-2.jpg/220px-Toni_Morrison_2008-2.jpg',
        ],
    ];

    private array $booksData = [
        ['title' => 'Dűne',                                        'author' => 'Frank Herbert',          'publisher' => 'Tor Books',              'category' => 'Sci-fi',            'year' => 1965, 'isbn' => '978-0-441-17271-9', 'price' => 4990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780441172719-M.jpg',  'summary' => 'A távoli jövőben az ifjú Paul Atreides veszélyes politikai intrikák közepette kénytelen eligazodni az Arrakis nevű sivatagbolygón, amely az univerzum legértékesebb anyagának, a fűszernek az egyetlen lelőhelye.'],
        ['title' => 'Dűne Messiás',                                'author' => 'Frank Herbert',          'publisher' => 'Tor Books',              'category' => 'Sci-fi',            'year' => 1969, 'isbn' => '978-0-441-17269-6', 'price' => 4490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780441172696-M.jpg',  'summary' => 'Tizenkét évvel azután, hogy Paul Atreides császár lett, az univerzum leghatalmasabb erői összeesküvést szőnek ellene, hogy lerombolják mindazt, amit felépített.'],
        ['title' => 'A Gyűrű Szövetsége',                         'author' => 'J.R.R. Tolkien',         'publisher' => 'HarperCollins',          'category' => 'Fantasy',           'year' => 1954, 'isbn' => '978-0-618-57494-1', 'price' => 4290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780618574941-M.jpg',  'summary' => 'Zsákos Frodó örökli a Hatalom Gyűrűjét, és veszélyes útra indul, hogy elpusztítsa azt, mielőtt a Sötét Úr, Szauron visszaszerezhetné.'],
        ['title' => 'A két torony',                               'author' => 'J.R.R. Tolkien',         'publisher' => 'HarperCollins',          'category' => 'Fantasy',           'year' => 1954, 'isbn' => '978-0-618-57495-8', 'price' => 4290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780618574958-M.jpg',  'summary' => 'A Szövetség szétesett. Frodó és Samu Mordor felé veszi az irányt, míg Aragorn a többieket Szarumán seregei ellen vezeti.'],
        ['title' => 'A Király visszatér',                         'author' => 'J.R.R. Tolkien',         'publisher' => 'HarperCollins',          'category' => 'Fantasy',           'year' => 1955, 'isbn' => '978-0-618-57496-5', 'price' => 4290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780618574964-M.jpg',  'summary' => 'A Gyűrű Háborúja döntő szakaszába ér: Középföld sorsa Frodón és Samun múlik, akiknek el kell jutniuk a Végzet-hegyéig.'],
        ['title' => 'A hobbit',                                   'author' => 'J.R.R. Tolkien',         'publisher' => 'HarperCollins',          'category' => 'Fantasy',           'year' => 1937, 'isbn' => '978-0-618-00221-3', 'price' => 3990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780618002214-M.jpg',  'summary' => 'Zsákos Bilbót Gandalf varázsló és tizenhárom törp ráveszi, hogy csatlakozzon hozzájuk a kalandos küldetésre: vissza kell szerezniük Erebor törpe királyságát Smaug sárkánytól.'],
        ['title' => 'Gyilkosság az Orient expresszen',            'author' => 'Agatha Christie',        'publisher' => 'HarperCollins',          'category' => 'Krimi',             'year' => 1934, 'isbn' => '978-0-06-207350-4', 'price' => 3490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780062073501-M.jpg',  'summary' => 'Hercule Poirot egy gazdag amerikai meggyilkolását vizsgálja a legendás Orient expresszen, ahol minden utas gyanúsítottnak számít.'],
        ['title' => 'És aztán nem maradt egy sem',               'author' => 'Agatha Christie',        'publisher' => 'HarperCollins',          'category' => 'Krimi',             'year' => 1939, 'isbn' => '978-0-06-207359-7', 'price' => 3290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780062073594-M.jpg',  'summary' => 'Tíz idegent egy elhagyatott szigetre csábítanak, ahol egyenként gyilkolják meg őket. Menekvés nincs – a túlélőknek maguk között kell megtalálniuk a tettest.'],
        ['title' => 'Halál a Níluson',                           'author' => 'Agatha Christie',        'publisher' => 'HarperCollins',          'category' => 'Krimi',             'year' => 1937, 'isbn' => '978-0-06-207352-8', 'price' => 3490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780062073525-M.jpg',  'summary' => 'Egy szép örökösnőt meggyilkolnak a Níluson hajózó folyami hajón; Hercule Poirot-nak féltékenység és gyűlölet szövevényét kell kibogoznia az utasok között.'],
        ['title' => '1984',                                      'author' => 'George Orwell',          'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1949, 'isbn' => '978-0-451-52493-5', 'price' => 3790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780451524935-M.jpg',  'summary' => 'Winston Smith egy totalitárius diktatúrában él, ahol a Párt teleszkópokkal figyel mindenkit, és szükség szerint átírja a történelmet. Winston titokban a rendszer ellen fordul.'],
        ['title' => 'Állatok farmja',                            'author' => 'George Orwell',          'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1945, 'isbn' => '978-0-452-28424-4', 'price' => 2990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780452284241-M.jpg',  'summary' => 'A farm állatai megdöntik emberi gazdájuk uralmát, és egyenlő társadalmat próbálnak létrehozni – e szatirikus mese a hatalom természetéről szól.'],
        ['title' => 'Alapítvány',                                'author' => 'Isaac Asimov',           'publisher' => 'Simon & Schuster',       'category' => 'Sci-fi',            'year' => 1951, 'isbn' => '978-0-553-29335-7', 'price' => 4190,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780553293357-M.jpg',  'summary' => 'Hari Seldon matematikus megjósolja a Galaktikus Birodalom bukását, és létrehozza az Alapítványt, hogy megőrizze az emberiség tudását és lerövidítse a közelgő sötét korszakot.'],
        ['title' => 'Én, a robot',                              'author' => 'Isaac Asimov',           'publisher' => 'Simon & Schuster',       'category' => 'Sci-fi',            'year' => 1950, 'isbn' => '978-0-553-29438-5', 'price' => 3990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780553294385-M.jpg',  'summary' => 'Egymáshoz kapcsolódó novellák sorozata a robotokról, amelyek a Robotika Három Törvényét és azok váratlan következményeit vizsgálják.'],
        ['title' => 'Büszkeség és balítélet',                   'author' => 'Jane Austen',            'publisher' => 'Oxford University Press', 'category' => 'Klasszikus',        'year' => 1813, 'isbn' => '978-0-19-953556-9', 'price' => 3290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780199535569-M.jpg',  'summary' => 'Elizabeth Bennet a regénykori Anglia házassági elvárásaival és társadalmi konvencióival küzd, miközben az öntelt Mr. Darcyval bonyolult kapcsolatba kerül.'],
        ['title' => 'Értelem és érzelem',                       'author' => 'Jane Austen',            'publisher' => 'Oxford University Press', 'category' => 'Romantikus',        'year' => 1811, 'isbn' => '978-0-19-953558-3', 'price' => 2990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780199535583-M.jpg',  'summary' => 'Két nővér, Elinor és Marianne Dashwood a 19. századi Anglia társadalmi nyomása alatt navigálja a szerelmet és a szívfájdalmat.'],
        ['title' => 'A ragyogás',                               'author' => 'Stephen King',           'publisher' => 'Scribner',               'category' => 'Horror',            'year' => 1977, 'isbn' => '978-0-385-12167-5', 'price' => 4990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780385121675-M.jpg',  'summary' => 'Jack Torrance téli gondnoknak áll az elszigetelt Overlook Hotelbe. Ahogy természetfeletti erők kerítik hatalmukba, elméje összeomlik, és a családja halálos veszélybe kerül.'],
        ['title' => 'Ez',                                       'author' => 'Stephen King',           'publisher' => 'Scribner',               'category' => 'Horror',            'year' => 1986, 'isbn' => '978-0-670-81302-4', 'price' => 5490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780670813025-M.jpg',  'summary' => 'Derry városában gyerekek csoportja gonosz lénnyel találkozik, amely félelmeikre vadászik. Huszonhét évvel később felnőttként kell visszatérniük, hogy végleg leszámoljanak vele.'],
        ['title' => 'Nyomorult',                                'author' => 'Stephen King',           'publisher' => 'Scribner',               'category' => 'Thriller',          'year' => 1987, 'isbn' => '978-0-670-81364-2', 'price' => 4790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780670813643-M.jpg',  'summary' => 'Paul Sheldon regényírót egy autóbalesetből Annie Wilkes, legelszántabb rajongója menti ki – aki aztán fogságban tartja, és arra kényszeríti, hogy kedvenc regényhősnőjét feltámassza.'],
        ['title' => 'Sapiens – Az emberiség rövid története',   'author' => 'Yuval Noah Harari',      'publisher' => 'HarperCollins',          'category' => 'Ismeretterjesztő',  'year' => 2011, 'isbn' => '978-0-06-231609-7', 'price' => 5490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780062316097-M.jpg',  'summary' => 'Harari végigkíséri az emberiség teljes történetét a kőkorszaktól a 21. századig, bemutatva a kognitív, mezőgazdasági és tudományos forradalmat, amelyek meghatározzák jelenünket.'],
        ['title' => 'Homo Deus – A holnap rövid története',    'author' => 'Yuval Noah Harari',      'publisher' => 'HarperCollins',          'category' => 'Ismeretterjesztő',  'year' => 2015, 'isbn' => '978-0-06-246431-6', 'price' => 5790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780062464316-M.jpg',  'summary' => 'Harari azt vizsgálja, mi történhet, ha az istenszerű technológiák felülírják a régi emberi mítoszokat, és mi lesz az emberiség végső sorsa a mesterséges intelligencia és a biotechnológia korában.'],
        ['title' => 'Száz év magány',                          'author' => 'Gabriel García Márquez', 'publisher' => 'Vintage Books',          'category' => 'Klasszikus',        'year' => 1967, 'isbn' => '978-0-06-088328-7', 'price' => 4490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780060883287-M.jpg',  'summary' => 'A Buendía-família hét generációját követi nyomon a fiktív Macondo városában, a mágikus realizmus és Kolumbia történelmének ötvözetével.'],
        ['title' => 'Szerelem a kolera idején',               'author' => 'Gabriel García Márquez', 'publisher' => 'Vintage Books',          'category' => 'Romantikus',        'year' => 1985, 'isbn' => '978-0-14-028622-9', 'price' => 4290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780140286229-M.jpg',  'summary' => 'Florentino Ariza ötven éven át várja szerelmét, Fermina Dazát, aki egy tekintélyes orvost választott férjéül. A regény a szerelem időtállóságáról és kitartásáról szól.'],
        ['title' => 'Bűn és bűnhődés',                       'author' => 'Fjodor Dosztojevszkij',   'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1866, 'isbn' => '978-0-14-044913-6', 'price' => 3990,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780140449136-M.jpg',  'summary' => 'Raszkolnyikov diák meggyilkol egy uzsorást, hogy igazolja elméletét, miszerint a rendkívüli emberek felette állnak az erkölcsi törvénynek – majd a bűntudat és az üldözési mánia rabja lesz.'],
        ['title' => 'A Karamazov testvérek',                 'author' => 'Fjodor Dosztojevszkij',   'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1880, 'isbn' => '978-0-14-044924-2', 'price' => 4790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780140449242-M.jpg',  'summary' => 'Három testvér – teljesen eltérő alkatú és meggyőződésű – apjuk, egy züllött és kegyetlen ember meggyilkolása körül kerül össze a 19. századi Oroszországban.'],
        ['title' => 'Háború és béke',                        'author' => 'Lev Tolsztoj',            'publisher' => 'Oxford University Press', 'category' => 'Történelmi regény', 'year' => 1869, 'isbn' => '978-0-19-923276-5', 'price' => 5290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780199232765-M.jpg',  'summary' => 'Napóleon 1812-es oroszországi hadjáratának hátterén öt arisztokrata család tagjai navigálják a szerelmet, a hűséget és a háború káoszát.'],
        ['title' => 'Anna Karenina',                         'author' => 'Lev Tolsztoj',            'publisher' => 'Oxford University Press', 'category' => 'Klasszikus',        'year' => 1878, 'isbn' => '978-0-19-953608-5', 'price' => 4390,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780199536085-M.jpg',  'summary' => 'Anna Karenina elhagyja férjét és fiát Vronszkij gróffal való szenvedélyes szerelméért, amelynek tragikus következményei lesznek az orosz arisztokrata társadalomban.'],
        ['title' => 'Az öreg halász és a tenger',           'author' => 'Ernest Hemingway',       'publisher' => 'Scribner',               'category' => 'Klasszikus',        'year' => 1952, 'isbn' => '978-0-684-80122-3', 'price' => 3490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780684801223-M.jpg',  'summary' => 'Egy idős kubai halász küzd egy óriási marlinhallal a Mexikói-öbölben; az emberi kitartás és méltóság e tömör remekművében.'],
        ['title' => 'Búcsú a fegyverektől',                 'author' => 'Ernest Hemingway',       'publisher' => 'Scribner',               'category' => 'Történelmi regény', 'year' => 1929, 'isbn' => '978-0-684-80146-9', 'price' => 3790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780684801469-M.jpg',  'summary' => 'Egy amerikai hadnagy az első világháborúban beleszeret egy angol ápolónőbe, miközben az olasz fronton a háború értelmetlenségével és kiábrándultságával küzd.'],
        ['title' => 'Mrs. Dalloway',                        'author' => 'Virginia Woolf',         'publisher' => 'Harcourt',               'category' => 'Klasszikus',        'year' => 1925, 'isbn' => '978-0-15-662870-9', 'price' => 3290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780156628709-M.jpg',  'summary' => 'Clarissa Dalloway életének egyetlen napját követi nyomon a regény, miközben az első világháborús veterán Septimus Warren Smith tragikus sorsával ütközik.'],
        ['title' => 'Az átváltozás',                        'author' => 'Franz Kafka',            'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1915, 'isbn' => '978-0-14-181011-0', 'price' => 2490,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780141810119-M.jpg',  'summary' => 'Gregor Samsa ügynök egy reggel szörnyű féreggé változva ébred, és szembesül a döbbenetes fogadtatással: a világ – köztük saját családja – elutasítja őt.'],
        ['title' => 'A per',                               'author' => 'Franz Kafka',            'publisher' => 'Penguin Random House',   'category' => 'Klasszikus',        'year' => 1925, 'isbn' => '978-0-8052-0999-9', 'price' => 2790,  'cover' => 'https://covers.openlibrary.org/b/isbn/9780805209990-M.jpg',  'summary' => 'Josef K.-t egy titokzatos hatóság ismeretlen bűnért letartóztatja és eljárást indít ellene – egy kafkai rémálomban vergődik a bürokratikus labirintusban.'],
        ['title' => 'Szeretett lány',                      'author' => 'Toni Morrison',          'publisher' => 'Vintage Books',          'category' => 'Történelmi regény', 'year' => 1987, 'isbn' => '978-1-4000-3341-6', 'price' => 4290,  'cover' => 'https://covers.openlibrary.org/b/isbn/9781400033416-M.jpg',  'summary' => 'Sethe, volt rabszolga lelkét meghalt lánya szelleme kísérti a polgárháború utáni Ohio-ban – Pulitzer-díjas regény a trauma, az emlékezet és a szabadság témájáról.'],
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function generate(): array
    {
        $messages = [];

        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $this->pdo->exec('TRUNCATE TABLE books');
        $this->pdo->exec('TRUNCATE TABLE authors');
        $this->pdo->exec('TRUNCATE TABLE publishers');
        $this->pdo->exec('TRUNCATE TABLE categories');
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        $categoryIds  = $this->insertCategories();
        $publisherIds = $this->insertPublishers();
        $authorIds    = $this->insertAuthors();
        $bookCount    = $this->insertBooks($categoryIds, $publisherIds, $authorIds);

        $messages[] = count($categoryIds) . ' kategória beszúrva.';
        $messages[] = count($publisherIds) . ' kiadó beszúrva.';
        $messages[] = count($authorIds) . ' szerző beszúrva.';
        $messages[] = $bookCount . ' könyv beszúrva.';

        return $messages;
    }

    private function insertCategories(): array
    {
        $ids  = [];
        $stmt = $this->pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
        foreach ($this->categories as $name) {
            $stmt->execute(['name' => $name]);
            $ids[$name] = (int) $this->pdo->lastInsertId();
        }
        return $ids;
    }

    private function insertPublishers(): array
    {
        $ids  = [];
        $stmt = $this->pdo->prepare('INSERT INTO publishers (name) VALUES (:name)');
        foreach ($this->publishers as $name) {
            $stmt->execute(['name' => $name]);
            $ids[$name] = (int) $this->pdo->lastInsertId();
        }
        return $ids;
    }

    private function insertAuthors(): array
    {
        $ids  = [];
        $stmt = $this->pdo->prepare('INSERT INTO authors (name, bio, photo_url) VALUES (:name, :bio, :photo_url)');
        foreach ($this->authorsData as $author) {
            $stmt->execute($author);
            $ids[$author['name']] = (int) $this->pdo->lastInsertId();
        }
        return $ids;
    }

    private function insertBooks(array $categoryIds, array $publisherIds, array $authorIds): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (title, author_id, publisher_id, category_id, publish_year, isbn, price, cover_url, summary)
             VALUES (:title, :author_id, :publisher_id, :category_id, :publish_year, :isbn, :price, :cover_url, :summary)'
        );
        $count = 0;
        foreach ($this->booksData as $book) {
            if (!isset($authorIds[$book['author']])) continue;
            if (!isset($publisherIds[$book['publisher']])) continue;
            if (!isset($categoryIds[$book['category']])) continue;
            $stmt->execute([
                'title'        => $book['title'],
                'author_id'    => $authorIds[$book['author']],
                'publisher_id' => $publisherIds[$book['publisher']],
                'category_id'  => $categoryIds[$book['category']],
                'publish_year' => $book['year'],
                'isbn'         => $book['isbn'],
                'price'        => $book['price'],
                'cover_url'    => $book['cover'],
                'summary'      => $book['summary'],
            ]);
            $count++;
        }
        return $count;
    }
}
