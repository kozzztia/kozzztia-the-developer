<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    public const KINDS = ['work' => 'Досвід', 'education' => 'Навчання'];

    protected $fillable = ['kind', 'title', 'place', 'period', 'body', 'sort'];
}
