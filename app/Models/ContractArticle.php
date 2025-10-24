<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractArticle extends Model
{
    protected $fillable = [
        'title',
        'content',
        'type',
        'active',
        'order'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    /**
     * Get all active articles ordered by order
     */
    public static function getActiveArticles()
    {
        return static::where('active', true)
                    ->orderBy('order')
                    ->get();
    }

    /**
     * Get all articles ordered by order
     */
    public static function getAllArticles()
    {
        return static::orderBy('order')->get();
    }

    /**
     * Update all articles from array
     */
    public static function updateAllArticles($articles)
    {
        // Delete all existing articles
        static::truncate();
        
        // Insert new articles
        foreach ($articles as $article) {
            static::create([
                'title' => $article['title'],
                'content' => $article['content'],
                'type' => $article['type'],
                'active' => $article['active'],
                'order' => $article['order']
            ]);
        }
    }
}
