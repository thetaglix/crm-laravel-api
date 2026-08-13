<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    /** @use HasFactory<\Database\Factories\IndustryFactory> */
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fillable = [
        'uid',
        'icon',
        'icon_class',
        'title',
        'slug',
        'description',
        'sort_order',
        'active',
    ];

    public function solutions()
    {
        return $this->belongsToMany(Solution::class, 'industry_solutions', 'industry_id', 'solution_id');
    }
}
