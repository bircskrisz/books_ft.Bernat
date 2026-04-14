<?php

class Router
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function handle(string $view): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($view) {
            case 'home':
                HomeView::index();
                break;

            case 'books':
                (new BookController($this->pdo))->list();
                break;

            case 'book_detail':
                (new BookController($this->pdo))->detail();
                break;

            case 'book_create':
                if ($method === 'POST') {
                    (new BookController($this->pdo))->createSave();
                } else {
                    (new BookController($this->pdo))->createForm();
                }
                break;

            case 'book_edit':
                if ($method === 'POST') {
                    (new BookController($this->pdo))->editSave();
                } else {
                    (new BookController($this->pdo))->editForm();
                }
                break;

            case 'book_delete':
                (new BookController($this->pdo))->delete();
                break;

            case 'authors':
                (new AuthorController($this->pdo))->list();
                break;

            case 'author_create':
                if ($method === 'POST') {
                    (new AuthorController($this->pdo))->createSave();
                } else {
                    (new AuthorController($this->pdo))->createForm();
                }
                break;

            case 'author_edit':
                if ($method === 'POST') {
                    (new AuthorController($this->pdo))->editSave();
                } else {
                    (new AuthorController($this->pdo))->editForm();
                }
                break;

            case 'author_delete':
                (new AuthorController($this->pdo))->delete();
                break;

            case 'publishers':
                (new PublisherController($this->pdo))->list();
                break;

            case 'publisher_create':
                if ($method === 'POST') {
                    (new PublisherController($this->pdo))->createSave();
                } else {
                    (new PublisherController($this->pdo))->createForm();
                }
                break;

            case 'publisher_edit':
                if ($method === 'POST') {
                    (new PublisherController($this->pdo))->editSave();
                } else {
                    (new PublisherController($this->pdo))->editForm();
                }
                break;

            case 'publisher_delete':
                (new PublisherController($this->pdo))->delete();
                break;

            case 'categories':
                (new CategoryController($this->pdo))->list();
                break;

            case 'category_create':
                if ($method === 'POST') {
                    (new CategoryController($this->pdo))->createSave();
                } else {
                    (new CategoryController($this->pdo))->createForm();
                }
                break;

            case 'category_edit':
                if ($method === 'POST') {
                    (new CategoryController($this->pdo))->editSave();
                } else {
                    (new CategoryController($this->pdo))->editForm();
                }
                break;

            case 'category_delete':
                (new CategoryController($this->pdo))->delete();
                break;

            case 'install':
                $installer = new Install($this->pdo);
                $messages  = $installer->generate();
                InstallView::result($messages);
                break;

            default:
                HomeView::index();
        }
    }
}
