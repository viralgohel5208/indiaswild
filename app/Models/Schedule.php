<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\City;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedule';
    protected $fillable = [
        'main_heading', 'slug', 'schedule_tag', 'schedule_city', 'schedule_date', 'schedule_time', 'duration', 'cost', 'meeting_point', 'list_image', 'main_banner', 'main_description', 'section_one_img', 'section_one_left_content', 'section_one_right_content', 'section_two_img', 'section_two_content', 'map_iframe', 'page_title', 'meta_tag', 'meta_description', 'schedule_status', 'mobile_banner'
    ];

    public function city() {
        return $this->belongsTo(City::class, 'schedule_city', 'id');
    }
}
