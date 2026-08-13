<?php

namespace App\Models;

// use App\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Model extends BaseModel
{
    protected static function booted()
    {
        parent::booted();

        // static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {

            if (empty($model->uid)) {
                $model->uid = self::generateUniqueUid($model);
            }

            if (
                empty($model->slug) &&
                ! empty($model->title) &&
                self::hasColumn($model, 'slug')
            ) {
                $model->slug = self::generateUniqueSlug($model, $model->title);
            }
        });
    }

    protected static function generateUniqueUid($model): string
    {
        return (string) Str::ulid();
    }

    protected static function generateUniqueSlug($model, string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while ($model->newQuery()->where('slug', $slug)->exists()) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }

    protected static function hasColumn($model, string $column): bool
    {
        return in_array($column, $model->getFillable()) || Schema::hasColumn($model->getTable(), $column);
    }

    public function getIsActiveStatusAttribute()
    {
        return $this->is_active
            ? '<span class="badge badge-light-success">Active</span>'
            : '<span class="badge badge-light-danger">Inactive</span>';
    }

    public function getIsDefaultTextAttribute()
    {
        return $this->is_default
            ? '<span class="badge badge-light-success">Yes</span>'
            : '<span class="badge badge-light-danger">No</span>';
    }
}
