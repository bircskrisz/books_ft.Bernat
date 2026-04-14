<?php

class PublisherController
{
    private PublisherModel $publisherModel;

    public function __construct(PDO $pdo)
    {
        $this->publisherModel = new PublisherModel($pdo);
    }

    public function list(): void
    {
        $publishers = $this->publisherModel->getAll();
        PublisherView::list($publishers);
    }

    public function createForm(): void
    {
        PublisherView::form(null);
    }

    public function createSave(): void
    {
        $this->publisherModel->create($_POST);
        header('Location: index.php?view=publishers');
        exit;
    }

    public function editForm(): void
    {
        $id        = (int) ($_GET['id'] ?? 0);
        $publisher = $this->publisherModel->getById($id);
        if (!$publisher) {
            PublisherView::notFound();
            return;
        }
        PublisherView::form($publisher);
    }

    public function editSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->publisherModel->update($id, $_POST);
        header('Location: index.php?view=publishers');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->publisherModel->delete($id);
        header('Location: index.php?view=publishers');
        exit;
    }
}
