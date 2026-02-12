<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model {
    use HasFactory;

    protected $table = 'header_content';
    protected $fillable = [
        'main_logo', 'main_logo_webp', 'facebook_link', 'instagram_link', 'youtube_link'
    ];
}
