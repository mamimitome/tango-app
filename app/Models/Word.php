<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    //　DBに保存を許可するカラムを指定（セキュリティのために必要）
    protected $fillable = [
        'english',
        'japanese',
        'example_sentence',
        'difficulty',
    ];
}
