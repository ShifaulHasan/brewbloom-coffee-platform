<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    public function create(array $data, ?UploadedFile $image): Product
    {
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($image) {
            $data['image_path'] = $image->store('menu', 'public');
        }

        return Product::create($data);
    }

    public function update(Product $product, array $data, ?UploadedFile $image, bool $removeImage): Product
    {
        if ($product->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($image) {
            $this->deleteImage($product);
            $data['image_path'] = $image->store('menu', 'public');
        } elseif ($removeImage) {
            $this->deleteImage($product);
            $data['image_path'] = null;
        }

        $product->update($data);

        return $product;
    }

    public function delete(Product $product): void
    {
        $this->deleteImage($product);
        $product->delete();
    }

    public function setStock(Product $product, bool $soldOut, ?string $note): void
    {
        $product->update([
            'is_sold_out' => $soldOut,
            // stock-e fire elei note muche jay
            'stock_note' => $soldOut ? ($note ?: null) : null,
        ]);
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
    }

    // "Hazelnut Latte" -> hazelnut-latte, ager thakle hazelnut-latte-2
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}