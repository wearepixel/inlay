<?php

declare(strict_types=1);

namespace WeArePixel\Inlay\Enums;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ColumnDefinition;
use InvalidArgumentException;

/**
 * The type of the host's user primary key, from config('inlay.user_key_type').
 * Inlay's migrations size the columns that record a user (created_by,
 * updated_by) from it. Those columns have no foreign key, because Inlay does
 * not know the host's users table.
 */
enum UserKeyType: string
{
    case Int = 'int';
    case Uuid = 'uuid';
    case Ulid = 'ulid';
    case String = 'string';

    public static function configured(): self
    {
        $value = (string) config('inlay.user_key_type', self::Int->value);

        return self::tryFrom($value) ?? throw new InvalidArgumentException(sprintf(
            'inlay.user_key_type must be one of %s, [%s] given.',
            implode(', ', array_column(self::cases(), 'value')),
            $value,
        ));
    }

    public function column(Blueprint $table, string $name): ColumnDefinition
    {
        return match ($this) {
            self::Int => $table->unsignedBigInteger($name),
            self::Uuid => $table->uuid($name),
            self::Ulid => $table->ulid($name),
            self::String => $table->string($name),
        };
    }
}
