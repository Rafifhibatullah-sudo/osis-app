<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OsisEvent extends Model
{
    use HasFactory;

    protected $table = 'osis_events';

    protected $fillable = [
        'uuid',
        'osis_department_id',
        'title',
        'event_date',
        'location',
        'description',
        'image',
    ];

    public function department()
    {
        return $this->belongsTo(OsisDepartment::class, 'osis_department_id');
    }
}