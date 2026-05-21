<?php

namespace App\States;

enum WorkStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Featured = 'featured';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => '◆ DRAFT',
            self::Published => '◇ PUBLISHED',
            self::Featured => '● FEATURED',
            self::Archived => '□ ARCHIVED',
        };
    }

    public function transitions(): array
    {
        return match ($this) {
            self::Draft => [self::Published],
            self::Published => [self::Featured, self::Archived],
            self::Featured => [self::Published, self::Archived],
            self::Archived => [self::Draft],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->transitions(), true);
    }

    /** XState-style: get allowed next states for UI rendering */
    public function next(): array
    {
        return array_map(fn($s) => $s->value, $this->transitions());
    }
}
