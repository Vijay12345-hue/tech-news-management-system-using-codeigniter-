<?php
namespace App\Controllers;

use App\Models\AuthorModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Authors extends BaseController
{
    public function index()
    {
        $model = new AuthorModel();

        $data = [
            'title'   => 'Our Authors',
            'authors' => $model->getAuthors(),
        ];

        return view('templates/header', $data)
            . view('authors/index', $data)
            . view('templates/footer');
    }

    public function show($slug = null)
    {
        $model = new AuthorModel();

        $author = $model->getAuthorBySlug($slug);

        if ($author === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'   => $author['name'],
            'author'  => $author,
            'articles' => $model->getArticlesByAuthor($author['id']),
        ];

        return view('templates/header', $data)
            . view('authors/show', $data)
            . view('templates/footer');
    }
}
