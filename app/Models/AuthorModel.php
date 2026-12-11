<?php
namespace App\Models;

use CodeIgniter\Model;

class AuthorModel extends Model
{
    protected $table            = 'authors';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'name',
        'slug',
        'email',
        'bio',
        'photo',
    ];

    protected $useTimestamps = false;

    public function getAuthors()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    public function getAuthorBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    public function getArticlesByAuthor($authorId)
    {
        return model(NewsModel::class)
            ->where('author_id', $authorId)
            ->where('status', 'published')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
