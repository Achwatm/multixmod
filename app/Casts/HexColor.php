<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * A "#rrggbb" color. These values are written into a <style> block, so anything else is rejected
 * on save and ignored on read.
 *
 * @implements CastsAttributes<string|null, string|null>
 */
class HexColor implements CastsAttributes
{
    public const PATTERN = '/^#[0-9a-fA-F]{6}$/';

    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return is_string($value) && preg_match(self::PATTERN, $value) ? strtolower($value) : null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! is_string($value) || ! preg_match(self::PATTERN, $value)) {
            throw new InvalidArgumentException("The {$key} must be a hex color like #6366f1.");
        }

        return strtolower($value);
    }
}
