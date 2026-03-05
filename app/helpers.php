<?php

if (!function_exists('product_image_url')) {
    /**
     * Get the URL for product image with fallback
     */
    function product_image_url($product)
    {
        if (!$product->image) {
            $placeholder = match($product->category) {
                'makanan' => 'makanan-placeholder.svg',
                'minuman' => 'minuman-placeholder.svg',
                'snack' => 'snack-placeholder.svg',
                default => 'placeholder.svg'
            };
            return asset('storage/products/' . $placeholder);
        }

        $imagePath = storage_path('app/public/products/' . $product->image);

        if (file_exists($imagePath)) {
            return asset('storage/products/' . $product->image);
        }

        // Fallback to category placeholder
        $placeholder = match($product->category) {
            'makanan' => 'makanan-placeholder.svg',
            'minuman' => 'minuman-placeholder.svg',
            'snack' => 'snack-placeholder.svg',
            default => 'placeholder.svg'
        };

        return asset('storage/products/' . $placeholder);
    }
}

if (!function_exists('product_has_image')) {
    /**
     * Check if product has a valid image
     */
    function product_has_image($product)
    {
        if (!$product->image) {
            return false;
        }

        return file_exists(storage_path('app/public/products/' . $product->image));
    }
}
