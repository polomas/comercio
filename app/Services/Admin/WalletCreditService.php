<?php

namespace App\Services\Admin;

use App\Models\AdminsRole;
use App\Models\WalletCredit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WalletCreditService
{
    /**
     * Agrega crédito a la billetera de un usuario.
     */
    public function walletCredits()
    {
        $credits = WalletCredit::with('user')
            ->orderBy('id', 'desc')
            ->get();
        $admin = Auth::guard('admin')->user();
        $status = "success";
        $message = "";
        $walletCreditsModule = [];

        if ($admin->role === 'admin') {
            $walletCreditsModule = [
                'view_access' => 1,
                'edit_access' => 1,
                'full_access' => 1,
            ];
        } else {
            $count = AdminsRole::where([
                'subadmin_id' => $admin->id,
                'module' => 'wallet_credits'
            ])->count();
            if ($count == 0) {
                $status = "error";
                $message = "You don't have permission to access this module.";
            } else {
                $walletCreditsModule = AdminsRole::where([
                    'subadmin_id' => $admin->id,
                    'module' => 'wallet_credits'
                ])->first()->toArray();
            }
        }
        return [
            'credits' => $credits,
            'walletCreditsModule' => $walletCreditsModule,
            'status' => $status,
            'message' => $message,
        ];
    }

    public function usersFormSelect($limit = 300)
    {
        // CORRECCIÓN: Esta función solo debe devolver usuarios
        // Eliminé la lógica de crear/actualizar créditos que no pertenece aquí
        return User::select('id', 'name', 'email')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /**
     * Función separada para crear o actualizar créditos
     */
    public function createOrUpdateWalletCredit(Request $request)
    {
        $data = $request->all();

        // Si no se envía action, usar 'credit' por defecto
        $action = $request->input('action', 'credit');

        if (!$request->filled('amount_abs')) {
            throw new \Exception('Amount is required');
        }

        // Siempre construir amount desde action + amount_abs
        $data['amount'] = ($action === 'debit')
            ? -abs((float)$request->input('amount_abs'))
            : abs((float)$request->input('amount_abs'));

        $expiresAt = !empty($data['expire_at'])
            ? Carbon::parse($data['expire_at'])->endOfDay()
            : Carbon::now()->addYear()->endOfDay();

        if (!empty($data['id'])) {
            $credit = WalletCredit::findOrFail($data['id']);
            $message = "Wallet credit updated successfully.";
        } else {
            $credit = new WalletCredit();
            $message = "Wallet credit added successfully.";
        }

        $credit->user_id = $data['user_id'];
        $credit->amount = $data['amount'];
        $credit->expire_at = $expiresAt;
        $credit->reason = $data['reason'] ?? null;
        $credit->is_active = !empty($data['is_active']) ? 1 : 0;
        $credit->added_by = Auth::guard('admin')->id();
        $credit->save();

        return [
            'message' => $message,
            'credit' => $credit
        ];
    }

    public function deleteWalletCredit($id)
    {
        WalletCredit::where('id', $id)->delete();
        return [
            'message' => 'Wallet credit deleted successfully.',
        ];
    }

    public function updateWalletCreditStatus($data)
    {
        $status = ($data['status'] === 'Activate') ? 1 : 0;
        WalletCredit::where('id', $data['wallet_credit_id'])->update(['is_active' => $status]);
        return $status;
    }

    public function activeBalanceMap(array $userIds): array
    {
        if (empty($userIds)) {
            return [];
        }

        // Filtrar IDs válidos
        $validUserIds = array_filter($userIds, function ($id) {
            return !empty($id) && is_numeric($id);
        });

        if (empty($validUserIds)) {
            return [];
        }

        try {
            $results = WalletCredit::whereIn('user_id', $validUserIds)
                ->selectRaw('user_id, SUM(amount) as total')
                ->where('is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('expire_at')
                        ->orWhere('expire_at', '>=', now());
                })
                ->groupBy('user_id')
                ->pluck('total', 'user_id')
                ->toArray();

            // Asegurar que todos los userIds tengan un valor (aunque sea 0)
            $balances = [];
            foreach ($validUserIds as $userId) {
                $balances[$userId] = $results[$userId] ?? 0;
            }

            return $balances;
        } catch (\Exception $e) {
            // Log the error and return empty array
            Log::error('Error calculating wallet balances: ' . $e->getMessage());
            return [];
        }
    }
    public function debugUserBalance($userId)
    {
        $credits = WalletCredit::where('user_id', $userId)
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('expire_at')
                    ->orWhere('expire_at', '>=', now());
            })
            ->get();

        $total = $credits->sum('amount');

        return [
            'user_id' => $userId,
            'total_credits' => $total,
            'credits_count' => $credits->count(),
            'credits_details' => $credits->map(function ($credit) {
                return [
                    'id' => $credit->id,
                    'amount' => $credit->amount,
                    'is_active' => $credit->is_active,
                    'expire_at' => $credit->expire_at,
                    'reason' => $credit->reason
                ];
            })
        ];
    }
    
}
