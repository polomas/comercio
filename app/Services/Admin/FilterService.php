<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\Filter;
use Illuminate\Support\Facades\Auth;

class FilterService
{
    /**
     * Obtener todos los filtros paginados con sus categorías.
     */
    public function getAll()
    {
        $filters = Filter::with('categories')->get();

        $status = 'success';
        $message = "";
        $filtersModule = [];

        $user = Auth::guard('admin')->user();

        if ($user->role === 'admin') {
            $filtersModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1
            ];
        } else {
            $filtersModuleData = AdminsRole::where([
                'subadmin_id' => $user->id,
                'module' => 'filters'
            ])->first();

            if (!$filtersModuleData) {
                $status = 'error';
                $message = "No tienes acceso a este módulo";
                $filters = collect([]); // o [] si no usas paginator
            } else {
                $filtersModule = $filtersModuleData->toArray();
            }
        }

        return [
            'filters'       => $filters,
            'filtersModule' => $filtersModule,
            'status'        => $status,
            'message'       => $message,
        ];
    }


    /**
     * Crear un nuevo filtro y asignarle categorías.
     */
    public function store(array $data)
    {
        $filter = Filter::create([
            'filter_name'   => $data['filter_name'],
            'filter_column' => $data['filter_column'],
            'sort'          => $data['sort'] ?? 0,
            'status'        => $data['status'] ?? 1,
        ]);

        // Asignar categorías usando la tabla pivote
        if (!empty($data['category_ids'])) {
            $filter->categories()->sync($data['category_ids']);
        }

        return $filter;
    }

    /**
     * Obtener un filtro específico con sus categorías.
     */
    public function find(int $id)
    {
        return Filter::with('categories')->findOrFail($id);
    }

    /**
     * Actualizar un filtro y sus categorías.
     */
    public function update(int $id, array $data)
    {
        $filter = $this->find($id);

        $filter->update([
            'filter_name'   => $data['filter_name'],
            'filter_column' => $data['filter_column'],
            'sort'          => $data['sort'] ?? 0,
            'status'        => $data['status'] ?? 1,
        ]);

        // Actualizar categorías relacionadas
        $filter->categories()->sync($data['category_ids'] ?? []);

        return $filter;
    }

    /**
     * Eliminar un filtro y desasignar sus categorías.
     */
    public function delete(int $id): bool
    {
        $filter = $this->find($id);

        // Desasignar categorías antes de eliminar
        $filter->categories()->detach();

        return (bool) $filter->delete();
    }

    /**
     * Cambiar el estado de un filtro (activo/inactivo) vía Ajax.
     */
    public function updateFilterStatus(array $data)
    {
        $filter = Filter::findOrFail($data['filter_id']);

        // Toggle automático
        $filter->status = $filter->status == 1 ? 0 : 1;
        $filter->save();

        return $filter->status; // devuelve 0 o 1
    }
}
