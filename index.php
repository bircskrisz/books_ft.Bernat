<?php

declare(strict_types=1);

require_once 'models/BookModel.php';
require_once 'models/AuthorModel.php';
require_once 'models/PublisherModel.php';
require_once 'models/CategoryModel.php';

require_once 'views/LayoutView.php';
require_once 'views/HomeView.php';
require_once 'views/BookView.php';
require_once 'views/AuthorView.php';
require_once 'views/PublisherView.php';
require_once 'views/CategoryView.php';
require_once 'views/InstallView.php';

require_once 'controllers/BookController.php';
require_once 'controllers/AuthorController.php';
require_once 'controllers/PublisherController.php';
require_once 'controllers/CategoryController.php';
require_once 'controllers/Router.php';

require_once 'Install.php';

$pdo = new PDO('mysql:host=localhost;dbname=books_db;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$view   = $_GET['view'] ?? 'home';
$router = new Router($pdo);

LayoutView::head();
LayoutView::menu();
$router->handle($view);
LayoutView::footer();
