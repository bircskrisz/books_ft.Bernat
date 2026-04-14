<?php

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct(PDO $pdo)
    {
        $this->categoryModel = new CategoryModel($pdo);
    }

    public function list(): void
    {
        $categories = $this->categoryModel->getAll();
        CategoryView::list($categories);
    }

    public function createForm(): void
    {
        CategoryView::form(null);
    }

    public function createSave(): void
    {
        $this->categoryModel->create($_POST);
        header('Location: index.php?view=categories');
        exit;
    }

    public function editForm(): void
    {
        $id       = (int) ($_GET['id'] ?? 0);
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            CategoryView::notFound();
            return;
        }
        CategoryView::form($category);
    }

    public function editSave(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->categoryModel->update($id, $_POST);
        header('Location: index.php?view=categories');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->categoryModel->delete($id);
        header('Location: index.php?view=categories');
        exit;
    }
}
