<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class NavMenuItem extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'nav_menu_items';

    protected $fillable = [
        'parent_id',
        'label',
        'path',
        'group_name',
        'sort_order',
        'is_active',
    ];

    protected $attributes = [
        'sort_order' => 0,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
