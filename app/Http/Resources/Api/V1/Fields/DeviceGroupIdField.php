<?php

namespace App\Http\Resources\Api\V1\Fields;

use App\Models\DeviceGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

/**
 * Filter-only device group membership, without exposing group data in device attributes.
 */
final class DeviceGroupIdField extends Field
{
    public function __construct(string $name)
    {
        parent::__construct($name, 'groups.id');
    }

    /**
     * @param  Builder<covariant Model>  $query
     */
    public function filter(Builder $query, string $operator, mixed $value): void
    {
        Gate::authorize('view', DeviceGroup::class);
        parent::filter($query, $operator, $value);
    }

    protected function filterValue(mixed $value, string $operator): mixed
    {
        if (in_array($operator, ['is_empty', 'is_not_empty'], true)) {
            return null;
        }

        if (! in_array($operator, ['eq', 'neq', 'in', 'not_in'], true) || $value === []) {
            $this->invalidFilter($operator);
        }

        return $this->convertFilterValue($value, $operator, static function (mixed $id): ?int {
            if (! is_int($id) && ! is_string($id)) {
                return null;
            }

            $parsed = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            return $parsed === false ? null : $parsed;
        });
    }
}
