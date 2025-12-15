<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Throwable;

class InventoryImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    private $updatedCount = 0;
    private $errors = [];

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Skip if ID is not provided or empty
        if (!isset($row['id']) || empty($row['id'])) {
            return null;
        }

        $product = Product::find($row['id']);

        if (!$product) {
            $this->errors[] = "Product with ID {$row['id']} not found";
            return null;
        }

        // Update stock and stock alert if provided
        if (isset($row['current_stock']) && is_numeric($row['current_stock'])) {
            $product->stock = (int) $row['current_stock'];
        }

        if (isset($row['stock_alert_level']) && is_numeric($row['stock_alert_level'])) {
            $product->stock_alert = (int) $row['stock_alert_level'];
        }

        // Update stock status automatically
        $product->updateStockStatus();
        $product->save();

        $this->updatedCount++;

        return $product;
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:products,id',
            'current_stock' => 'nullable|integer|min:0',
            'stock_alert_level' => 'nullable|integer|min:0',
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'id.required' => 'Product ID is required',
            'id.exists' => 'Product with this ID does not exist',
            'current_stock.integer' => 'Current stock must be a number',
            'current_stock.min' => 'Current stock cannot be negative',
            'stock_alert_level.integer' => 'Stock alert level must be a number',
            'stock_alert_level.min' => 'Stock alert level cannot be negative',
        ];
    }

    /**
     * @param Throwable $e
     */
    public function onError(Throwable $e)
    {
        $this->errors[] = $e->getMessage();
    }

    /**
     * Get the number of updated products
     */
    public function getUpdatedCount()
    {
        return $this->updatedCount;
    }

    /**
     * Get import errors
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
