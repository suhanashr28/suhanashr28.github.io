<?php

function formatPrice($price) {
    return "Rs. " . number_format($price, 2);
}

function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($value) => $value["price"] <= $maxPrice);
}