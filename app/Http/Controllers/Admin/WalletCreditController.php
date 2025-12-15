<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColumnPreference;
use App\Models\User;
use App\Models\WalletCredit;
use App\Services\Admin\WalletCreditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class WalletCreditController extends Controller
{
    protected WalletCreditService $walletCreditService;

    public function __construct(WalletCreditService $walletCreditService)
    {
        $this->walletCreditService = $walletCreditService;
    }

    /**
     * Display a listing of the wallet credits.
     */
    // En WalletCreditController index method
    public function index()
    {
        Session::put('page', 'wallet_credits');

        $result = $this->walletCreditService->walletCredits();
        if ($result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $credits = $result['credits'];
        $walletCreditsModule = $result['walletCreditsModule'];

        // Pre-calculate user balances
        $userIds = $credits->pluck('user_id')->unique()->toArray();
        $userBalances = $this->walletCreditService->activeBalanceMap($userIds);

        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'wallet_credits')->first();

        $walletCreditsSavedOrder = $columnPrefs ? json_decode($columnPrefs->column_order, true) : null;
        $walletCreditsHiddenCols = $columnPrefs ? json_decode($columnPrefs->hidden_columns, true) : [];

        return view('admin.wallet_credits.index')->with(compact(
            'credits',
            'walletCreditsModule',
            'walletCreditsSavedOrder',
            'walletCreditsHiddenCols',
            'userBalances' // Pasar los balances a la vista
        ));
    }

    /**
     * Show the form for creating a new wallet credit.
     */
    public function create()
    {
        $title = 'Add Wallet Credit';
        $credit = new WalletCredit();
        $users = $this->walletCreditService->usersFormSelect();

        return view('admin.wallet_credits.add_edit_wallet_credit', compact(
            'title',
            'credit',
            'users'
        ));
    }

    /**
     * Store a newly created wallet credit.
     */
    public function store(Request $request)
    {
        $result = $this->walletCreditService->createOrUpdateWalletCredit($request);
        return redirect()->route('wallet-credits.index')->with('success_message', $result['message']);
    }

    /**
     * Display the specified wallet credit.
     */
    public function show(string $id)
    {
        $credit = WalletCredit::with(['user', 'addedBy'])->findOrFail($id);
        return view('admin.wallet_credits.show', compact('credit'));
    }

    /**
     * Show the form for editing the specified wallet credit.
     */
    public function edit(string $id)
    {
        $title = 'Edit Wallet Credit';
        $credit = WalletCredit::findOrFail($id);
        $users = $this->walletCreditService->usersFormSelect();

        return view('admin.wallet_credits.add_edit_wallet_credit', compact(
            'title',
            'credit',
            'users'
        ));
    }

    /**
     * Update the specified wallet credit.
     */
    public function update(Request $request, $id)
    {
        $request->merge(['id' => $id]);
        $result = $this->walletCreditService->createOrUpdateWalletCredit($request);
        return redirect()->route('wallet-credits.index')->with('success_message', $result['message']);
    }

    /**
     * Remove the specified wallet credit.
     */
    /**
     * Remove the specified wallet credit.
     */
    public function destroy(string $id)
    {
        try {
            $result = $this->walletCreditService->deleteWalletCredit($id);

            // Para peticiones AJAX
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ]);
            }

            // Para peticiones normales
            return redirect()->route('wallet-credits.index')
                ->with('success_message', $result['message']);
        } catch (\Exception $e) {
            $errorMessage = 'Error al eliminar el crédito: ' . $e->getMessage();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->route('wallet-credits.index')
                ->with('error_message', $errorMessage);
        }
    }

    /**
     * Toggle wallet credit status via AJAX.
     */
    public function updateWalletCreditStatus(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $status = $this->walletCreditService->updateWalletCreditStatus($data);

            return response()->json([
                'success' => true,
                'status' => $status,
                'wallet_credit_id' => $data['wallet_credit_id'],
                'message' => 'Status updated successfully'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid request']);
    }

    /**
     * Get user's current wallet balance
     */
    /**
     * Get user's current wallet balance
     */
    public function getUserBalance(Request $request)
    {
        try {
            $userId = $request->input('user_id');

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User ID is required'
                ], 400);
            }

            // Verificar que el usuario existe
            $user = User::find($userId);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Calcular balance directamente
            $balance = WalletCredit::where('user_id', $userId)
                ->where('is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('expire_at')
                        ->orWhere('expire_at', '>=', now());
                })
                ->sum('amount');

            // Debug info
            $creditsCount = WalletCredit::where('user_id', $userId)->count();
            $activeCreditsCount = WalletCredit::where('user_id', $userId)
                ->where('is_active', 1)
                ->count();

            return response()->json([
                'success' => true,
                'user_id' => (int)$userId,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'balance' => (float)$balance,
                'formatted_balance' => number_format($balance, 2),
                'debug' => [
                    'total_credits' => $creditsCount,
                    'active_credits' => $activeCreditsCount
                ],
                'message' => 'Balance retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting user balance: ' . $e->getMessage(), [
                'user_id' => $request->input('user_id'),
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving balance: ' . $e->getMessage()
            ], 500);
        }
    }
    // Método temporal para testing
    public function testBalance($userId = 2)
    {
        return $this->getUserBalance(new Request(['user_id' => $userId]));
    }
    public function getUserBalanceDebug($userId)
    {
        $request = new Request(['user_id' => $userId]);
        return $this->getUserBalance($request);
    }
}
