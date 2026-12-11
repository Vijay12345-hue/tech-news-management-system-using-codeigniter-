<?php
namespace App\Controllers;

use App\Models\NewsModel;

class Editor extends BaseController
{
    public function index()
    {
        $model = new NewsModel();

        $data = [
            'title' => 'Editor Dashboard',
            'articles' => $model
                ->where('status', 'pending')
                ->orderBy('created_at', 'DESC')
                ->findAll(),
        ];

        return view('templates/header', $data)
            . view('editor/index', $data)
            . view('templates/footer');
    }

    public function publish($id)
    {
        $model = new NewsModel();
        $article = $model->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($article['status'] !== 'pending') {
            return redirect()->to('/editor')
                ->with('error', 'Only pending articles can be published.');
        }

        $model->update($id, [
            'status' => 'published',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/editor')
            ->with('message', 'Article published successfully.');
    }

    public function reject($id)
    {
        $model = new NewsModel();
        $article = $model->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($article['status'] !== 'pending') {
            return redirect()->to('/editor')
                ->with('error', 'Only pending articles can be rejected.');
        }

        $model->update($id, [
            'status' => 'draft',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/editor')
            ->with('message', 'Article returned to draft.');
    }
}
