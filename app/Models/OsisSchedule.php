<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OsisSchedule extends Model
{
    use HasFactory;

    protected $table = 'osis_schedules';

    protected $fillable = [
        'member_name',
        'task_name',
        'day',
        'start_time',
        'end_time',
        'location',
        'notes',
    ];
}