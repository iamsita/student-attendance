<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $primaryKey = 'StudentID';
    public $incrementing = false;
    protected $keyType = 'String';


    protected $fillable = [

        'StudentID',
        'StudentName',
        'Roll',
        'Section',
        'Status',

    ];
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
}
