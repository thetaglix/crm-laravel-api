<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Solution extends Model
{
    /** @use HasFactory<\Database\Factories\SolutionFactory> */
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fillable = [
        'uid',
        'icon',
        'title',
        'slug',
        'version',
        'icon_class',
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
        'sort_order',
        'active',
    ];

    public function apps()
    {
        return $this->belongsToMany(App::class, 'solution_apps', 'solution_id', 'app_id');
    }

    public function industries()
    {
        return $this->belongsToMany(Industry::class, 'industry_solutions', 'solution_id', 'industry_id');
    }
}
