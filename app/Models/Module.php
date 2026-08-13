<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    /** @use HasFactory<\Database\Factories\ModuleFactory> */
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fillable = [
        'uid',
        'icon',
        'title',
        'slug',
        'version',
        'icon_class',
        'price',
        'excerpt',
        'description',
        'website_url',
        'documentation_url',
        'support_url',
        'linkedin_url',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
        'tiktok_url',
        'optional',
        'sort_order',
        'active',
    ];


    public function apps()
    {
        return $this->belongsToMany(App::class, 'app_modules', 'module_id', 'app_id');
    }
}
