<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\Currency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; // ❌ CORREGIDO: Laravel\Pail\File → Illuminate\Support\Facades\File
use Illuminate\Support\Str;

class CurrencyService
{
    /**
     * Create a new class instance.
     */
    // public function __construct()
    // {
    // }

    public function currencies()
    {
        $currencies = Currency::orderBy('is_base', 'desc')->orderBy('code')->get(); // ❌ CORREGIDO: $currecies → $currencies
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $currenciesModule = [];

        if ($admin->role == "admin") {
            $currenciesModule = ['view_access' => 1, 'edit_access' => 1, 'full_access' => 1];
        } else {
            $cnt = AdminsRole::where(['subadmin_id' => $admin->id, 'module' => 'currencies'])->count();
            if ($cnt == 0) {
                $status = "error";
                $message = "This feature is restricted for you!"; // ❌ CORREGIDO: restrited → restricted
            } else {
                $currenciesModule = AdminsRole::where(['subadmin_id' => $admin->id, 'module' => 'currencies'])->first()->toArray();
            }
        }

        // ❌ CORREGIDO: Movido fuera del else y variable corregida
        return [
            "currencies" => $currencies, // ❌ CORREGIDO: $currenciesModule → $currencies
            "currenciesModule" => $currenciesModule,
            "status" => $status,
            "message" => $message
        ];
    }

    public function addEditCurrency($request)
    {
        $data = $request->all();

        // ❌ CORREGIDO: 'did' → 'id'
        if (!empty($data['id'])) {
            $currency = Currency::find($data['id']); // ❌ CORREGIDO: $data['did'] → $data['id']
            $message = "Currency updated successfully"; // ❌ CORREGIDO: update → updated
        } else {
            $currency = new Currency;
            $message = "Currency added successfully!"; // ❌ CORREGIDO: aded → added
        }

        $currency->code = strtoupper(trim($data['code'] ?? $currency->code));
        $currency->symbol = $data['symbol'] ?? $currency->symbol;
        $currency->name = $data['name'] ?? $currency->name;

        $isBase = !empty($data['is_base']) ? 1 : 0;
        if ($isBase) {
            // ❌ CORREGIDO: Sintaxis incorrecta en update
            Currency::where('is_base', true)->where('id', '!=', $currency->id ?? 0)->update(['is_base' => false]); // ❌ CORREGIDO: ['is_base', false] → ['is_base' => false]
            $currency->is_base = 1;
            $currency->rate = 1.00000000;
        } else {
            if (isset($data['rate'])) $currency->rate = (float)$data['rate'];
            $currency->is_base = 0;
        }

        $currency->status = isset($data['status']) ? (int)$data['status'] : ($currency->status ?? 1);

        if ($request->hasFile('flag') && $request->file('flag')->isValid()) {
            $destination = public_path('front/images/flags/');
            if (!File::exists($destination)) File::makeDirectory($destination, 0755, true);

            // remove old
            if (!empty($currency->flag) && File::exists($destination . $currency->flag)) {
                @unlink($destination . $currency->flag);
            }

            $file = $request->file('flag');
            $ext = $file->getClientOriginalExtension();
            $fileName = Str::lower($currency->code ?: 'flag') . '.' . $ext;

            // ❌ CORREGIDO: $filename → $fileName (consistencia de variables)
            $file->move($destination, $fileName); // ❌ CORREGIDO: $filename → $fileName
            $currency->flag = $fileName; // ❌ CORREGIDO: $filename → $fileName
        } elseif (!empty($data['flag'])) {
            $currency->flag = $data['flag'];
        }

        $currency->save();
        return $message;
    }

    public function updateCurrencyStatus($data)
    {
        // ❌ CORREGIDO: findOrFile → findOrFail
        $currency = Currency::findOrFail($data['currency_id'] ?? $data['id']);

        if ($currency->is_base && isset($data['status']) && (int)$data['status'] === 0) {
            return 1; // No permitir desactivar moneda base
        }

        // ❌ CORREGIDO: Lógica incompleta - agregada lógica faltante
        if (isset($data['status'])) {
            $currency->status = (int)$data['status'];
        } else {
            $currency->status = $currency->status ? 0 : 1; // Toggle
        }

        $currency->save();
        return $currency->status;
    }

    public function deleteCurrency($id)
    {
        $currency = Currency::findOrFail($id);

        if ($currency->is_base) {
            return ['status' => false, 'message' => 'Cannot delete base currency.']; // ❌ CORREGIDO: Espacio extra
        }

        // ❌ CORREGIDO: Ruta incorrecta - images(flags → images/flags
        $path = public_path('front/images/flags/' . $currency->flag); // ❌ CORREGIDO: images(flags/ → images/flags/

        if (!empty($currency->flag) && File::exists($path)) {
            @unlink($path);
        }

        $currency->delete();
        return ['status' => true, 'message' => 'Currency deleted successfully!']; // ❌ CORREGIDO: Mensaje sin espacio
    }
}
