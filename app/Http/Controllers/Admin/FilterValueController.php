<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterValueRequest;
use App\Models\ColumnPreference;
use App\Models\Filter;
use App\Services\Admin\FilterValueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class FilterValueController extends Controller
{
    protected FilterValueService $filterValueService;

    public function __construct(FilterValueService $filterValueService)
    {
        $this->filterValueService = $filterValueService;
    }

    /**
     * Display a listing of the resource.
     */

    public function index($filterId)
    {
        // Guardar página actual en sesión
        Session::put('page', 'filters_values');

        // Obtener el filtro
        $filter = Filter::findOrFail($filterId);

        // Obtener datos del servicio
        $result = $this->filterValueService->getAll($filterId);

        // Validar si hubo error
        if (!isset($result['status']) || $result['status'] === 'error') {
            $message = $result['message'] ?? 'No se pudo obtener la información';
            return redirect('admin/dashboard')->with('error_message', $message);
        }

        // Asegurarnos que existan las claves
        $filterValues = $result['filterValues'] ?? collect([]);
        $filterValuesModule = $result['filterValuesModule'] ?? [
            'view_access' => 0,
            'edit_access' => 0,
            'full_access' => 0
        ];

        // Obtener preferencias de columnas
        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'filters_values')
            ->first();

        $filtersValuesSavedOrder = $columnPrefs && $columnPrefs->column_order
            ? json_decode($columnPrefs->column_order, true)
            : [];

        $filtersValuesHiddenCols = $columnPrefs && $columnPrefs->hidden_columns
            ? json_decode($columnPrefs->hidden_columns, true)
            : [];

        // Título
        $title = 'Filters Values';

        // Pasar datos a la vista
        return view('admin.filter_values.index', compact(
            'title',
            'filter',
            'filterValues',
            'filterValuesModule',
            'filtersValuesSavedOrder',
            'filtersValuesHiddenCols'
        ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(int $filterId)
    {
        $filter = Filter::findOrFail($filterId);
        $title = 'Add filter value';
        return view('admin.filter_values.add_edit_filter_value', compact('title', 'filter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterValueRequest $request, int $filterId)
    {
        $filter = Filter::findOrFail($filterId);

        $this->filterValueService->store($request->validated(), $filterId);

        return redirect()
            ->route('filter-values.index', $filterId)
            ->with('success_message', 'Filter value added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $filterId, int $id)
    {
        // Si no lo usas, mejor bloquear el acceso
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $filterId, int $id)
    {
        $filter = Filter::findOrFail($filterId);
        $filterValue = $this->filterValueService->find($filterId, $id);
        $title = 'Edit filter value';

        return view('admin.filter_values.add_edit_filter_value', compact('title', 'filter', 'filterValue'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterValueRequest $request, int $filterId, int $id)
    {
        $filter = Filter::findOrFail($filterId);

        $this->filterValueService->update($filterId, $id, $request->validated());

        return redirect()
            ->route('filter-values.index', $filterId)
            ->with('success_message', 'Filter value updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $filterId, int $id)
    {
        $this->filterValueService->delete($filterId, $id);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Filter value deleted successfully']);
        }

        return redirect()
            ->route('filter-values.index', $filterId)
            ->with('success_message', 'Filter value deleted successfully');
    }
}
