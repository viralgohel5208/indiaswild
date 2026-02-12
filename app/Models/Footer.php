<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model {
    use HasFactory;

    protected $table = 'footer_content';
    protected $fillable = [
        'main_logo', 'main_logo_webp', 'facebook_link', 'instagram_link', 'youtube_link'
    ];
}
