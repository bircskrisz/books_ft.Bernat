<?php

class BookController
{
    private BookModel     $bookModel;
    private AuthorModel   $authorModel;
    private PublisherModel $publisherModel;
    private CategoryModel $categoryModel;

    public function __construct(PDO $pdo)
    {
        $this->bookModel      = new BookModel($pdo);
        $this->authorModel    = new AuthorModel($pdo);
        $this->publisherModel = new PublisherModel($pdo);
        $this->categoryModel  = new CategoryModel($pdo);
    }

    public function list(): void
    {
        $filters = [
            'author_id'    => $_GET['author_id']    ?? null,
            'publisher_id' => $_GET['publisher_id'] ?? null,
            'category_id'  => $_GET['category_id']  ?? null,
        ];

        $books      = $this->bookModel->getAll($filters);
        $authors    = $this->authorModel->getAll();
        $publishers = $this->publisherModel->getAll();
        $categories = $this->categoryModel->getAll();

        BookView::list($books, $authors, $publishers, $categories, $filters);
    }

    public function detail(): void
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $book = $this->bookModel->getById($id);

        if (!$book) {
            BookView::notFound();
            return;
        }

        $author = $this->authorModel->getById((int) $book['author_id']);
        BookView::detail($book, $author);
    }

    public function createForm(): void
    {
        $authors    = $this->authorModel->getAll();
        $publishers = $this->publisherModel->getAll();
        $categories = $this->categoryModel->getAll();
        BookView::form(null, $authors, $publishers, $categories);
    }

    public function createSave(): void
    {
        $id = $this->bookModel->create($_POST);
        header('Location: index.php?view=book_detail&id=' . $id);
        exit;
    }

    public function editForm(): void
    {
        $id   = (int) ($_GET['id'] ?? 0);
        $book = $this->bookModel->getById($id);

        if (!$book) {
            BookView::notFound();
            return;
        }

        $authors    = $this->authorModel->getAll();
        $publishers = $this->publisherModel->getAll();
        $categories = $this->categoryModel->getAll();
        BookView::form($book, $authors, $publishers, $categories);
    }

    public function editSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->bookModel->update($id, $_POST);
        header('Location: index.php?view=book_detail&id=' . $id);
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->bookModel->delete($id);
        header('Location: index.php?view=books');
        exit;
    }
}
