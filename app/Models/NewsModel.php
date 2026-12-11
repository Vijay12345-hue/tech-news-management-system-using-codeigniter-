<?php
namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table = 'news';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'slug',
        'body',
        'author_id',
        'category_id',
        'image',
        'status',
        'created_at',
        'updated_at',
    ];

    // Get all articles or find one by slug
    public function getNews($slug = false)
    {
        if ($slug === false) {
            return $this->orderBy('id', 'DESC')->findAll();
        }

        return $this->where('slug', $slug)->first();
    }

    // Get articles created by a particular author
    public function getAuthorNews($authorId)
    {
        return $this->where('author_id', $authorId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Get only published articles
    public function getPublishedNews()
    {
        return $this->where('status', 'published')
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Get articles waiting for editor approval
    public function getPendingNews()
    {
        return $this->where('status', 'pending')
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Get draft articles
    public function getDraftNews($authorId)
    {
        return $this->where('author_id', $authorId)
                    ->where('status', 'draft')
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    // Check whether an article belongs to an author
    public function belongsToAuthor($articleId, $authorId)
    {
        return $this->where('id', $articleId)
                    ->where('author_id', $authorId)
                    ->first() !== null;
    }
}
