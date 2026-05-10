<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

    use HasFactory;

    protected $table = 'course';

    protected $fillable = [
        'Course_Title',
        'Category',
        'Level',
        'Price',
        'Original_Price',
        'Short_Description',
        'What_Students_Will_Learn',
        'Course_Thumbnail',
        'Lessons & Video Upload',
        'Language',
        'Certificate',
        'Visibility',
        'STATUS',
        'Duration',
        'Instructor_Name',
    ];

}
