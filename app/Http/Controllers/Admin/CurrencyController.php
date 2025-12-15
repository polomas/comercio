<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CurrencyRequest;
use App\Models\ColumnPreference;
use App\Models\Currency;
use App\Services\Admin\CurrencyService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CurrencyController extends Controller
{
    protected CurrencyService $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page', 'currencies');
        $result = $this->currencyService->currencies();
        if ($result['status'] === 'error') return redirect('admin/dashboard')->with('error_message', $result['message']);
        $currencies = $result['currencies'];
        $currenciesModule = $result['currenciesModule'];
        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'currencies')->first();
        $currenciesSavedOrder = $columnPrefs ? json_decode($columnPrefs->column_order, true) : null;
        $currenciesHiddenCols = $columnPrefs ? json_decode($columnPrefs->hidden_columns, true) : [];
        return view('admin.currencies.index')->with(compact('currencies', 'currenciesModule', 'currenciesSavedOrder', 'currenciesHiddenCols'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.currencies.add_edit_currency');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CurrencyRequest $request)
    {
        $message = $this->currencyService->addEditCurrency($request);
        return redirect()->route('admin.currencies.index')->with('success_message', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $currency = Currency::findOrFail($id);
        return view('admin.currencies.add_edit_currency', compact('currency'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CurrencyRequest $request, $id)
    {
        $request->merge(['id' => $id]);
        $message = $this->currencyService->addEditCurrency($request);
        return redirect()->route('admin.currencies.index')->with('success_message', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = $this->currencyService->deleteCurrency($id);
        if (!empty($result['status']) && $result['status'] === true) {
            return redirect()->route('admin.currencies.index')->with('success_message', $result['message']);
        }
        return redirect()->route('admin.currencies.index')->with('error_message', $result['message'] ?? 'Could not delete currency');
    }

    public function updateCurrencyStatus(Request $request)
    {
        if (! $request->ajax()) {
            return response()->json(['status' => 'error', 'message' => 'invalid request'], 400);
        }
        $currencyId = (int) ($request->input('currency_id') ?? $request->input('id') ?? 0);
        if ($currencyId <= 0) {
            return response()->json(['status' => 'error', 'message' => 'currency_id missing'], 422);
        }

        try {
            $newStatus = $this->currencyService->updateCurrencyStatus(['currency_id' => $currencyId]);
            if (! is_numeric($newStatus)) {
                return response()->json(['status' => 'error', 'message' => 'could not update status'], 500);
            }

            return response()->json([
                'status' => 'success',
                'currency_id' => $currencyId,
                'status_value' => (int) $newStatus,
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
