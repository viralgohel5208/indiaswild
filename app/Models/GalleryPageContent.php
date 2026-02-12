<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryPageContent extends Model {
    use HasFactory;

    protected $table = 'gallery_page_content';
    protected $fillable = [
        'page_title', 'meta_tag', 'meta_description', 'main_heading', 'description'
    ];
}
