<?php

namespace App\Data;

class WorkData extends DataObject
{
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'category' => ['required', 'string'],
            'featured' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'links' => ['nullable', 'array'],
            'links.*.label' => ['required', 'string'],
            'links.*.url' => ['required', 'url'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string'],
            'media' => ['nullable', 'array'],
            'media.*.type' => ['nullable', 'string', 'in:image,video,youtube,vimeo'],
            'media.*.url' => ['nullable', 'string'],
        ];
    }

    public function formattedDate(): string
    {
        return $this->month
            ? sprintf('%d.%02d', $this->year, $this->month)
            : (string) $this->year;
    }
}
