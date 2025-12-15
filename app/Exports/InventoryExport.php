<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Product::with(['category', 'brand'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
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
    }

    /**
     * @param Product $product
     * @return array
     */
    public function map($product): array
    {
        return [
            $product->id,
            $product->product_name,
            $product->product_code,
            $product->category->name ?? 'N/A',
            $product->brand->name ?? 'N/A',
            $product->stock,
            $product->stock_alert,
            $product->stock_status,
            $product->final_price,
            $product->status == 1 ? 'Active' : 'Inactive',
            $product->created_at->format('Y-m-d H:i:s'),
            $product->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
