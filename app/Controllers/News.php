<?php
namespace App\Controllers;

use App\Models\NewsModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    // Check whether the logged-in user can manage an article
    private function canManageArticle(array $news): bool
    {
        $role = session()->get('user_role');
        $userId = session()->get('user_id');

        if (in_array($role, ['admin', 'editor'], true)) {
            return true;
        }

        return $role === 'author'
            && (int) $news['author_id'] === (int) $userId;
    }

    // Display published news
    

public function index()
{
    $model = new NewsModel();
    $categoryModel = new CategoryModel();

    $search = trim($this->request->getGet('search') ?? '');
    $categoryId = $this->request->getGet('category_id');

    $builder = $model->where('status', 'published');

    if ($search !== '') {
        $builder->like('title', $search);
    }

    if ($categoryId !== null && ctype_digit((string) $categoryId)
        && (int) $categoryId > 0) {
        $builder->where('category_id', (int) $categoryId);
    } else {
        $categoryId = '';
    }

    $data = [
        'news_list' => $builder
            ->orderBy('created_at', 'DESC')
            ->paginate(5),

        'pager' => $model->pager,
        'title' => 'News Archive',
        'search' => $search,
        'categoryId' => $categoryId,
        'categories' => $categoryModel->getCategories(),
    ];

    return view('templates/header', $data)
        . view('news/index', $data)
        . view('templates/footer');
}



    // Display one article
    public function show(?string $slug = null)
    {
        $model = new NewsModel();
        $news = $model->getNews($slug);

        if (!$news) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Unpublished articles are restricted
        if ($news['status'] !== 'published') {
            if (
                !session()->get('isLoggedIn')
                || !$this->canManageArticle($news)
            ) {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        $data = [
            'title' => $news['title'],
            'news'  => $news,
        ];

        return view('templates/header', $data)
            . view('news/view', $data)
            . view('templates/footer');
    }

    // Display create form
    public function new()
    {
        helper('form');

        $categoryModel = new CategoryModel();

        $data = [
            'title' => 'Create News Article',
            'categories' => $categoryModel->getCategories(),
        ];

        return view('templates/header', $data)
            . view('news/create', $data)
            . view('templates/footer');
    }

    // Save new article
    public function create()
    {
        helper('form');

        $role = session()->get('user_role');

        $allowedStatuses = $role === 'author'
            ? 'draft,pending'
            : 'draft,pending,published';

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'body' => 'required|min_length[10]|max_length[5000]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'status' => 'required|in_list[' . $allowedStatuses . ']',
            'image' => 'permit_empty|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        $image = $this->request->getFile('image');

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/news/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $imageName = $image->getRandomName();
            $image->move($uploadPath, $imageName);
        }

        $model = new NewsModel();
        $title = $this->request->getPost('title');

        $model->save([
            'title' => $title,
            'slug' => url_title($title, '-', true) . '-' . time(),
            'body' => $this->request->getPost('body'),
            'author_id' => session()->get('user_id'),
            'category_id' => $this->request->getPost('category_id'),
            'image' => $imageName,
            'status' => $this->request->getPost('status'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/news')
            ->with('message', 'Article created successfully.');
    }

    // Display edit form
    public function edit($slug)
    {
        helper('form');

        $model = new NewsModel();
        $news = $model->getNews($slug);

        if (!$news) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!$this->canManageArticle($news)) {
            return redirect()->to('/dashboard')
                ->with('error', 'You cannot edit another author\'s article.');
        }

        $categoryModel = new CategoryModel();

        $data = [
            'title' => 'Edit News Article',
            'news' => $news,
            'categories' => $categoryModel->getCategories(),
        ];

        return view('templates/header', $data)
            . view('news/edit', $data)
            . view('templates/footer');
    }

    // Update article
    public function update($slug)
    {
        helper('form');

        $model = new NewsModel();
        $news = $model->getNews($slug);

        if (!$news) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!$this->canManageArticle($news)) {
            return redirect()->to('/dashboard')
                ->with('error', 'You cannot update another author\'s article.');
        }

        $role = session()->get('user_role');

        $allowedStatuses = $role === 'author'
            ? 'draft,pending'
            : 'draft,pending,published';

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'body' => 'required|min_length[10]|max_length[5000]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'status' => 'required|in_list[' . $allowedStatuses . ']',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $imageName = $news['image'] ?? null;
        $image = $this->request->getFile('image');

        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$this->validate([
                'image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,2048]',
            ])) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            $uploadPath = FCPATH . 'uploads/news/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newImageName = $image->getRandomName();
            $image->move($uploadPath, $newImageName);

            if (!empty($news['image'])) {
                $oldImage = $uploadPath . basename($news['image']);

                if (is_file($oldImage)) {
                    unlink($oldImage);
                }
            }

            $imageName = $newImageName;
        }

        $model->update($news['id'], [
            'title' => $this->request->getPost('title'),
            'body' => $this->request->getPost('body'),
            'category_id' => $this->request->getPost('category_id'),
            'image' => $imageName,
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/news')
            ->with('message', 'Article updated successfully.');
    }

    // Delete article
    public function delete($slug)
    {
        $model = new NewsModel();
        $news = $model->getNews($slug);

        if (!$news) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!$this->canManageArticle($news)) {
            return redirect()->to('/dashboard')
                ->with('error', 'You cannot delete another author\'s article.');
        }

        if (!empty($news['image'])) {
            $imagePath = FCPATH . 'uploads/news/' . basename($news['image']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        $model->delete($news['id']);

        return redirect()->to('/news')
            ->with('message', 'Article deleted successfully.');
    }

    // Display articles belonging to the logged-in author
    public function myArticles()
    {
        $model = new NewsModel();

        $articles = $model
            ->where('author_id', session()->get('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'My Articles',
            'articles' => $articles,
        ];

        return view('templates/header', $data)
            . view('news/my_articles', $data)
            . view('templates/footer');
    }

}
