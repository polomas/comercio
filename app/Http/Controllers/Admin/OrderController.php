<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColumnPreference;
use App\Services\Admin\OrderService;
use App\Services\Admin\OrderEmailService;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Milon\Barcode\DNS1D;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        Session::put('page', 'orders');

        $status = $request->get('status');
        $search = $request->get('search');

        $orders = $this->orderService->getAllOrders($status, $search);

        // Obtener estadísticas directamente desde el modelo
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');

        // Obtener preferencias de columnas
        $columnPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
            ->where('table_name', 'orders')
            ->first();

        // Corrección importante aquí - asegurar arrays
        $ordersSavedOrder = $columnPrefs && $columnPrefs->column_order
            ? $columnPrefs->column_order
            : [];

        $ordersHiddenCols = $columnPrefs && $columnPrefs->hidden_columns
            ? $columnPrefs->hidden_columns
            : [];

        // Obtener módulo de permisos para orders
        // Asumiendo que tienes una estructura similar a categoriesModule
        $ordersModule = [
            'edit_access' => 1,    // Permiso para editar/actualizar
            'full_access' => 1,    // Permiso completo (eliminar, etc.)
            'view_access' => 1,    // Permiso para ver
            'cancel_access' => 1   // Permiso para cancelar órdenes
        ];

        // Si tienes un sistema de módulos en la base de datos, sería algo como:
        // $ordersModule = Module::where('module_name', 'orders')->first();

        return view('admin.orders.index', compact(
            'orders',
            'status',
            'search',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'processingOrders',
            'cancelledOrders',
            'totalRevenue',
            'ordersSavedOrder',
            'ordersHiddenCols',
            'ordersModule'
        ));
    }

    public function show($orderId)
    {
        $order = $this->orderService->getOrderWithDetails($orderId);

        return view('admin.orders.show', compact('order'));
    }

    // En App\Http\Controllers\Admin\OrderController


    public function updateStatus(Request $request, $id)
    {
        try {
            $order = Order::findOrFail($id);

            $request->validate([
                'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,refunded',
                'tracking_number' => 'nullable|string|max:255',
                'shipping_partner' => 'nullable|string|max:255',
                'tracking_link' => 'nullable|url|max:1000',
                'notes' => 'nullable|string'
            ]);

            $previousStatus = $order->status;
            $order->status = $request->status;

            if ($request->status === 'shipped') {
                $order->tracking_number = $request->tracking_number;
                $order->shipping_partner = $request->shipping_partner;
                // Prefer explicit tracking_link from the admin form; otherwise compute it.
                if ($request->filled('tracking_link')) {
                    $order->tracking_link = $request->tracking_link;
                } else {
                    $order->tracking_link = $request->tracking_number ? tracking_url($request->shipping_partner, $request->tracking_number) : null;
                }
            }

            $order->save();

            // Handle inventory reduction when order is confirmed or processed
            if (in_array($request->status, ['confirmed', 'processing']) && $previousStatus === 'pending') {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    if ($product) {
                        $product->decreaseStock($item->quantity);
                    }
                }
            }

            // Handle inventory restoration when order is cancelled
            if ($request->status === 'cancelled' && $previousStatus !== 'cancelled') {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    if ($product) {
                        $product->increaseStock($item->quantity);
                    }
                }
            }

            // Create order log
            OrderLog::create([
                'order_id' => $order->id,
                'previous_status' => $previousStatus,
                'new_status' => $request->status,
                'shipping_partner' => $request->shipping_partner,
                'tracking_number' => $request->tracking_number,
                'tracking_link' => $request->filled('tracking_link') ? $request->tracking_link : ($request->tracking_number ? tracking_url($request->shipping_partner, $request->tracking_number) : null),
                'notes' => $request->notes,
                'admin_id' => Auth::guard('admin')->id()
            ]);

            // Send email notifications
            $emailService = new OrderEmailService();
            $emailService->handleStatusChange(
                $order,
                $previousStatus,
                $request->status,
                $request->notes
            );

            return redirect()->back()->with('success', 'Order status updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating order status: ' . $e->getMessage());
        }
    }

    public function updatePaymentStatus(Request $request, $orderId)
    {
        try {
            $validated = $request->validate([
                'payment_status' => 'required|in:pending,paid,failed,refunded,partially_refunded'
            ]);

            $order = $this->orderService->updatePaymentStatus($orderId, $validated['payment_status']);

            return redirect()->back()->with('success', 'Payment status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel($orderId)
    {
        try {
            $order = $this->orderService->cancelOrder($orderId);

            return redirect()->back()->with('success', 'Order cancelled successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($orderId)
    {
        try {
            $this->orderService->deleteOrder($orderId);

            return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function statistics(Request $request)
    {
        $period = $request->get('period', 'month');
        $stats = $this->orderService->getOrderStatistics($period);

        // Obtener órdenes recientes
        $recentOrders = $this->orderService->getRecentOrders(5);

        return view('admin.orders.statistics', compact('stats', 'recentOrders', 'period'));
    }
    /**
     * Generate invoice for an order
     */
    public function generateInvoice($orderId)
    {
        // Habilita debugging temporalmente
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        try {
            $order = $this->orderService->getOrderWithDetails($orderId);

            if (!$order) {
                return redirect()->back()->with('error', 'Order not found.');
            }

            $invoice_number = 'INV-' . $order->order_number . '-' . now()->format('Ymd');

            Log::info('Generating invoice for order: ' . $order->id);

            // Generar código de barras con manejo de errores
            $barcode = null;
            try {
                $dns1d = new \Milon\Barcode\DNS1D();
                $barcode = $dns1d->getBarcodePNG($invoice_number, 'C128', 2, 70, [0, 0, 0], true);
                Log::info('Barcode generated successfully');
            } catch (\Exception $barcodeException) {
                Log::error('Barcode generation failed: ' . $barcodeException->getMessage());
                // Continuar sin código de barras
            }

            $data = [
                'order' => $order,
                'company' => [
                    'name' => config('app.name', 'Your Company'),
                    'address' => '123 Business Street, City, State 12345',
                    'phone' => '+1 (555) 123-4567',
                    'email' => 'billing@' . config('app.name', 'company.com'),
                    'website' => config('app.url', 'www.company.com'),
                    'tax_id' => 'TAX-123456789',
                ],
                'invoice_date' => now()->format('F d, Y'),
                'due_date' => now()->addDays(30)->format('F d, Y'),
                'invoice_number' => $invoice_number,
                'barcode' => $barcode,
            ];

            Log::info('Loading invoice view');

            // Si se solicita descarga PDF
            if (request()->has('download') && class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
                Log::info('Generating PDF download');
                $pdf = PDF::loadView('admin.orders.invoice-pdf', $data);
                $pdf->setPaper('A4', 'portrait');
                $pdf->setOption('dpi', 150);
                $pdf->setOption('defaultFont', 'Helvetica');
                return $pdf->download('invoice-' . $order->order_number . '.pdf');
            }

            // Mostrar vista HTML normal
            Log::info('Loading HTML view');
            return view('admin.orders.invoice', $data);
        } catch (\Exception $e) {
            Log::error('Error in generateInvoice: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Error generating invoice: ' . $e->getMessage());
        }
    }

    /**
     * Generate invoice and send by email
     */
    public function sendInvoiceByEmail($orderId)
    {
        try {
            $order = $this->orderService->getOrderWithDetails($orderId);

            if (!$order || !$order->user) {
                return redirect()->back()->with('error', 'Order or customer not found.');
            }

            $data = [
                'order' => $order,
                'company' => [
                    'name' => config('app.name', 'Your Company'),
                    'address' => '123 Business Street, City, State 12345',
                    'phone' => '+1 (555) 123-4567',
                    'email' => 'billing@' . config('app.name', 'company.com'),
                ],
                'invoice_date' => now()->format('F d, Y'),
                'invoice_number' => 'INV-' . $order->order_number . '-' . now()->format('Ymd'),
            ];

            $pdf = PDF::loadView('admin.orders.invoice-pdf', $data);
            $pdf->setPaper('A4', 'portrait');

            // Enviar email con el PDF adjunto
            $emailService = new OrderEmailService();
            $emailService->sendInvoiceEmail($order, $pdf);

            return redirect()->back()->with('success', 'Invoice sent to customer successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error sending invoice: ' . $e->getMessage());
        }
    }
}
