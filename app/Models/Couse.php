<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Couse extends Model
{

    use HasFactory;

    protected $table = 'course';

    protected $fillable = [
        'Course Title',
        'Category',
        'Level',
        'Price',
        'Original Price',
        'Short Description',
        'What Students Will Learn',
        'Course Thumbnail',
        'Lessons & Video Upload',
        'Language',
        'Certificate',
        'Visibility',
        'STATUS',
        'Duration',
        'Instructor Name',
    ];

}
