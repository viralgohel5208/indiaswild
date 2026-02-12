<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleRegister extends Model
{
    use HasFactory;

    protected $table = 'schedule_register';
    protected $fillable = [
        'full_name', 'mobile', 'email', 'photowalk_city', 'schedule_name', 'scheduleID'
    ];
}
