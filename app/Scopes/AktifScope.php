<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class AktifScope implements Scope
{
    /**
     * Global Scope - hanya tampilkan data yang belum dihapus (deleted_at NULL)
     */
    public function apply(Builder $builder, Model $model)
    {
        $builder->whereNull('deleted_at');
    }
}
