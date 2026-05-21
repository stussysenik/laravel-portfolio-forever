<?php

namespace App\Data;

use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

/**
 * Zod/Valibot-style validated Data Transfer Object.
 * Immutable — returns new instances on mutation.
 */
abstract class DataObject
{
    protected array $data;

    final public function __construct(array $data)
    {
        $this->data = $this->validate($data);
    }

    abstract protected function rules(): array;

    protected function validate(array $data): array
    {
        $validator = Validator::make($data, $this->rules());

        if ($validator->fails()) {
            throw new InvalidArgumentException(
                static::class . ': ' . json_encode($validator->errors()->toArray())
            );
        }

        return $data;
    }

    /** Immutable getter */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    /** Return all data as immutable array */
    public function toArray(): array
    {
        return $this->data;
    }

    /** Create a modified copy (immutable update — Effect-TS style) */
    public function with(array $overrides): static
    {
        return new static(array_merge($this->data, $overrides));
    }

    public function __get(string $key): mixed
    {
        return $this->get($key);
    }
}
