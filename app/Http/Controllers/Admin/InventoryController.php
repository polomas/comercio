<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\InventoryExport;
use App\Imports\InventoryImport;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        Session::put('page', 'inventory');
        $query = Product::with(['category', 'brand']);

        // Filtros
        if ($request->has('search') && !empty($request->search)) {
            $query->where('product_name', 'like', '%' . $request->search . '%')
                  ->orWhere('product_code', 'like', '%' . $request->search . '%');
        }

        if ($request->has('stock_status') && !empty($request->stock_status)) {
            $query->where('stock_status', $request->stock_status);
        }

        $products = $query->paginate(15);

        return view('admin.inventory.index', compact('products'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.inventory.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'stock_alert' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->stock_alert = $request->stock_alert;
        $product->updateStockStatus();
        $product->save();

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory updated successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|integer',
            'products.*.stock' => 'required|integer|min:0',
            'products.*.stock_alert' => 'required|integer|min:0',
        ]);

        foreach ($request->products as $productData) {
            $product = Product::find($productData['id']);
            if ($product) {
                $product->stock = $productData['stock'];
                $product->stock_alert = $productData['stock_alert'];
                $product->updateStockStatus();
                $product->save();
            }
        }

        return redirect()->route('admin.inventory.index')->with('success', 'Bulk inventory updated successfully.');
    }

    public function export()
    {
        return Excel::download(new InventoryExport, 'inventory_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);

        try {
            $import = new InventoryImport();
            Excel::import($import, $request->file('file'));

            $updatedCount = $import->getUpdatedCount();
            $errors = $import->getErrors();

            $message = "Import completed. {$updatedCount} products updated.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode(', ', $errors);
            }

            return redirect()->route('admin.inventory.index')->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.inventory.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'ID',
            'Product Name',
            'Product Code',
            'Category',
            'Brand',
            'Current Stock',
            'Stock Alert Level',
            'Stock Status',
            'Price',
            'Status',
            'Created At',
            'Updated At'
        ];

        $data = [
            [
                '1', // Example ID
                'Sample Product',
                'SP001',
                'Sample Category',
                'Sample Brand',
                '100', // Current Stock
                '10',  // Stock Alert Level
                'in_stock',
                '29.99',
                'Active',
                now()->format('Y-m-d H:i:s'),
                now()->format('Y-m-d H:i:s')
            ]
        ];

        return Excel::download(new class($headers, $data) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
            private $headers;
            private $data;

            public function __construct($headers, $data)
            {
                $this->headers = $headers;
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }

            public function headings(): array
            {
                return $this->headers;
            }
        }, 'inventory_template.xlsx');
    }
}
