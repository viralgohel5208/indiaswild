<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePageContent extends Model
{
    use HasFactory;

    protected $table = 'home_page_content';
    protected $fillable = [
        'photowalks_heading', 'video_heading', 'video_file', 'about_one', 'about_two', 'page_title', 'meta_tag', 'meta_description'
    ];
}
