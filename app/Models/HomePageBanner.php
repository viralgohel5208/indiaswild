<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomePageBanner extends Model {
    use HasFactory;

    protected $table = 'home_page_banner';
    protected $fillable = [
        'main_banner_image', 'main_banner_image_webp', 'mobile_banner_image', 'mobile_banner_image_webp'
    ];
}
