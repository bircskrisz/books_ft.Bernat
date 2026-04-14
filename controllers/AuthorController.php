<?php

class AuthorController
{
    private AuthorModel $authorModel;

    public function __construct(PDO $pdo)
    {
        $this->authorModel = new AuthorModel($pdo);
    }

    public function list(): void
    {
        $authors = $this->authorModel->getAll();
        AuthorView::list($authors);
    }

    public function createForm(): void
    {
        AuthorView::form(null);
    }

    public function createSave(): void
    {
        $id = $this->authorModel->create($_POST);
        header('Location: index.php?view=authors');
        exit;
    }

    public function editForm(): void
    {
        $id     = (int) ($_GET['id'] ?? 0);
        $author = $this->authorModel->getById($id);
        if (!$author) {
            AuthorView::notFound();
            return;
        }
        AuthorView::form($author);
    }

    public function editSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->authorModel->update($id, $_POST);
        header('Location: index.php?view=authors');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->authorModel->delete($id);
        header('Location: index.php?view=authors');
        exit;
    }
}
