<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Schedule;

class City extends Model
{
    use HasFactory;

    protected $table = 'cities';
    protected $fillable = [
        'city_name', 'status'
    ];

    public function schedules() {
        return $this->hasMany(Schedule::class, 'schedule_city', 'id');
    }
}
