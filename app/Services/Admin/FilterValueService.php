<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\FilterValue;
use Illuminate\Support\Facades\Auth;

class FilterValueService
{
    public function getAll($filterId)
    {
        // Traer valores del filtro filtrando por filter_id
        $filterValues = FilterValue::where('filter_id', $filterId)->get();

        $filterValuesModuleCount = AdminsRole::where([
            'subadmin_id' => Auth::guard('admin')->user()->id,
            'module'      => 'filters_values',
        ])->count();

        $status = "success";
        $message = "";
        $filterValuesModule = [];

        if (Auth::guard('admin')->user()->role == "admin") {
            $filterValuesModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
        } elseif ($filterValuesModuleCount == 0) {
            $status = "error";
            $message = "This feature is restricted for you!";
        } else {
            $filterValuesModule = AdminsRole::where([
                'subadmin_id' => Auth::guard('admin')->user()->id,
                'module'      => 'filters_values',
            ])->first()?->toArray() ?? [];
        }

        return [
            "filterValues" => $filterValues,
            "filterValuesModule" => $filterValuesModule,
            "status" => $status,
            "message" => $message
        ];
    }






    public function store(array $data, int $filterId): FilterValue
    {
        return FilterValue::create([
            'filter_id' => $filterId,
            'value'     => $data['value'],
            'sort'      => $data['sort'] ?? 0,
            'status'    => $data['status'] ?? 1,
        ]);
    }

    public function find(int $filterId, int $id): FilterValue
    {
        return FilterValue::where('filter_id', $filterId)->findOrFail($id);
    }

    public function update(int $filterId, int $id, array $data): FilterValue
    {
        $filterValue = $this->find($filterId, $id);

        $filterValue->update([
            'value'  => $data['value'],
            'sort'   => $data['sort'] ?? 0,
            'status' => $data['status'] ?? 1,
        ]);

        return $filterValue;
    }

    public function delete(int $filterId, int $id): bool
    {
        $filterValue = $this->find($filterId, $id);
        return (bool) $filterValue->delete();
    }
}
