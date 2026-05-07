<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class FilterByFilialScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        try {
            if (auth()->check() && auth()->user()->isProfessor()) {
                $user = auth()->user();
                $builder->where($model->getTable() . '.filial_id', $user->filial_id);
            }
        } catch (\Throwable $e) {
            // auth may not be available during certain CLI operations
        }
    }
}
