<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BackupTrait;


class Product extends Model
{
use BackupTrait;

    protected $fillable = ['proname', 'proprice', 'proimg'];
}

