<?php
namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Categories extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();

        return view('templates/header', [
            'title' => 'Category Management'
        ])
        . view('categories/index', [
            'categories' => $model->getCategories()
        ])
        . view('templates/footer');
    }

    public function create()
    {
        helper('form');

        return view('templates/header', [
            'title' => 'Add Category'
        ])
        . view('categories/create')
        . view('templates/footer');
    }

    public function store()
    {
        helper('form');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $model = new CategoryModel();

        $model->insert([
            'name' => $name,
            'slug' => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/categories')
            ->with('message', 'Category created successfully.');
    }

    public function edit($id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('templates/header', [
            'title' => 'Edit Category'
        ])
        . view('categories/edit', [
            'category' => $category
        ])
        . view('templates/footer');
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $model->update($id, [
            'name' => $name,
            'slug' => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/categories')
            ->with('message', 'Category updated successfully.');
    }

    public function delete($id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);

        if (! $category) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Do not delete a category that is assigned to an article.
        $db = \Config\Database::connect();

        $used = $db->table('news')
            ->where('category_id', $id)
            ->countAllResults();

        if ($used > 0) {
            return redirect()->to('/categories')
                ->with('error', 'This category is assigned to news articles.');
        }

        $model->delete($id);

        return redirect()->to('/categories')
            ->with('message', 'Category deleted successfully.');
    }
}
