<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use Translatable;

    protected $fillable = ['title_ar', 'title_fr', 'title_en', 'subtitle_ar', 'subtitle_fr', 'subtitle_en', 'link', 'image', 'sort_order', 'is_active'];
}
