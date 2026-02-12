<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchedulePageContent extends Model
{
    use HasFactory;

    protected $table = 'schedule_page_content';
    protected $fillable = [
        'main_heading', 'page_title', 'meta_tag', 'meta_description'
    ];
}
