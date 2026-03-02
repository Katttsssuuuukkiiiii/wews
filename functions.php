<?php
// Function to validate numbers (reject negative values)
function validateNumber($value) {
    if (!is_numeric($value)) {
        return false;
    }
    if ($value < 0) {
        return false;
    }
    return true;
}

// Function to compute total (Price × Quantity)
function computeTotal($price, $quantity) {
    return $price * $quantity;
}

// Function to redirect pages
function redirectPage($url) {
    header("Location: " . $url);
    exit();
}
?>
