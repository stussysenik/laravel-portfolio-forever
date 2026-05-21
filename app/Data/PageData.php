<?php

namespace App\Data;

class PageData extends DataObject
{
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'meta' => ['nullable', 'array'],
        ];
    }
}
