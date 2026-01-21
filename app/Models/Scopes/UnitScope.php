<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class UnitScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (in_array($user->role, ['admin', 'super_admin'])) {
                return;
            }

            if ($user->plant_id) {
                // Direct column check
                if (in_array('plant_id', $model->getFillable()) || \Illuminate\Support\Facades\Schema::hasColumn($model->getTable(), 'plant_id')) {
                    $builder->where($model->getTable() . '.plant_id', $user->plant_id);
                } 
                // Relationship based checks
                elseif (method_exists($model, 'product')) {
                   $builder->whereHas('product', function($q) use ($user) {
                       $q->where('plant_id', $user->plant_id);
                   });
                }
                elseif (method_exists($model, 'workOrder')) {
                   $builder->whereHas('workOrder', function($q) use ($user) {
                       $q->where('plant_id', $user->plant_id);
                   });
                }
                elseif (method_exists($model, 'qcCheck')) { // For DespatchApproval
                   $builder->whereHas('qcCheck.product', function($q) use ($user) {
                       $q->where('plant_id', $user->plant_id);
                   });
                }
                elseif (method_exists($model, 'despatchApproval')) { // For GateVerification
                   $builder->whereHas('despatchApproval.qcCheck.product', function($q) use ($user) {
                       $q->where('plant_id', $user->plant_id);
                   });
                }
            }
        }
    }
}
