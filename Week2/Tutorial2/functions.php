function formatPrice($pr, $products){
    $price1 = array_filter($products , fn($pro) => $pro["price"]==  $pr);
    return $price1;
};
function getProductsUnderPrice($pr1, $products){
    $price2 = array_filter($products , fn($pro) => $pro["price"]< $pr1);
    return $price2;
};