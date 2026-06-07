<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesAdminResource;
use App\Models\NavMenuItem;

class NavMenuItemController extends ApiController
{
    use ManagesAdminResource;

    protected function resourceModel(): string
    {
        return NavMenuItem::class;
    }

    protected function filterableColumns(): array
    {
        return ['parent_id', 'is_active'];
    }

    protected function storeRules(): array
    {
        return [
            'parent_id' => ['nullable', 'string'],
            'label' => ['required', 'string', 'max:255'],
            'path' => ['required', 'string', 'max:500'],
            'group_name' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function updateRules(): array
    {
        return [
            'parent_id' => ['nullable', 'string'],
            'label' => ['sometimes', 'string', 'max:255'],
            'path' => ['sometimes', 'string', 'max:500'],
            'group_name' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
