<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class OsisMember extends Model
{
    protected $fillable = [
        'uuid',
        'osis_class_id',
        'osis_department_id',
        'name',
        'position',
        'description',
        'image',
        'phone',
        'email'
        
    ];

    public function osisClass()
    {
        return $this->belongsTo(OsisClass::class, 'osis_class_id');
    }
    public function osisDepartment()
    {
        return $this->belongsTo(OsisDepartment::class, 'osis_department_id');
    }
}
