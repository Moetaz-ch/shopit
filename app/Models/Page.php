<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use Translatable;

    protected $fillable = ['slug', 'title_ar', 'title_fr', 'title_en', 'body_ar', 'body_fr', 'body_en', 'sort_order', 'is_active'];
}
