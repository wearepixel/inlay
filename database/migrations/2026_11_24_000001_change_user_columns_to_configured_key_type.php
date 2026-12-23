<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use WeArePixel\Inlay\Enums\UserKeyType;
use WeArePixel\Inlay\Support\Tables;

/**
 * The earlier migrations created created_by and updated_by as bigints. This
 * changes them to config('inlay.user_key_type') when that is not 'int', so
 * apps whose users have UUID, ULID or string keys can record who acted.
 */
return new class extends Migration
{
    public function up(): void
    {
        $type = UserKeyType::configured();

        if ($type === UserKeyType::Int) {
            return;
        }

        $this->change(Tables::PageRevisions->name(), 'created_by', $type);
        $this->change(Tables::DeclarativeSections->name(), 'created_by', $type);
        $this->change(Tables::DeclarativeSections->name(), 'updated_by', $type);
    }

    public function down(): void
    {
        // Left as is: a UUID, ULID or string id already stored may not fit a bigint.
    }

    private function change(string $table, string $column, UserKeyType $type): void
    {
        if (! str_contains(strtolower(Schema::getColumnType($table, $column)), 'int')) {
            return;
        }

        $connection = Schema::getConnection();

        // An integer id cannot name a user whose key is a UUID or ULID, and
        // Postgres refuses to cast one to uuid.
        if ($type === UserKeyType::Uuid || $type === UserKeyType::Ulid) {
            $connection->table($table)->update([$column => null]);
        }

        // Postgres has no implicit cast from bigint to uuid, and Blueprint's
        // using() for change() only exists from Laravel 13.
        if ($type === UserKeyType::Uuid && $connection->getDriverName() === 'pgsql') {
            $grammar = $connection->getQueryGrammar();
            $wrapped = $grammar->wrap($column);

            $connection->statement("alter table {$grammar->wrapTable($table)} alter column {$wrapped} type uuid using null::uuid");

            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($type, $column) {
            $type->column($blueprint, $column)->nullable()->change();
        });
    }
};
