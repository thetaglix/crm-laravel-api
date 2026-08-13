<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

abstract class Controller
{
    protected string $root;
    protected array $data;

    public function __construct()
    {
        $module_singular_name = Str::of(class_basename(static::class))
            ->replace('Controller', '')
            ->snake('-')
            ->lower()
            ->toString();

        $module_plural_name = Str::plural($module_singular_name);

        $this->root = $module_plural_name . '.';

        $this->data = [
            'rows' => [],
            'row' => [],
            'rsn' => $module_singular_name,
            'rpn' => Str::plural($module_plural_name),
        ];
    }
}
