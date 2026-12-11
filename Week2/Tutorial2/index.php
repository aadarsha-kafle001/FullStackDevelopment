<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
<?php
$name = "Aadarsh";
echo "<h1>Hello, World!</h1>";
echo "<p>Welcome, $name. This is my first PHP program.</p>";
$categories = ["Laptops", "Phones", "Accessories", "Audio"];
echo implode(",",$categories);
foreach($categories as $value){
    echo $value ."<br>";
}
$product = [
    "name" => "Wireless Mouse",
    "price" => 850,
    "stock" => 12
];
echo $product["name"]."<br>";
foreach ($product as $productKey => $productVal){
    echo "{$productKey} : {$productVal} <br>";
}

$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
    ["id"=>103, "name"=>"Wired Mouse", "category"=>"Accessories", "price"=>850, "stock"=>13],
    ["id"=>104, "name"=>"USB-A Cable", "category"=>"Accessories", "price"=>350, "stock"=>15],    
    ["id"=>105, "name"=>"Laptop Cover", "category"=>"Accessories", "price"=>1200, "stock"=>5]
];
// print_r($products[1]["name"]);
foreach ($products as $pr){
    echo "Product:".$pr["name"] ;
    echo " Price:". $pr["price"]."<br>";
}
$filterarr = array_filter($products , fn($pro) => $pro["price"]>500);
print_r($filterarr);

$filterarr1 = array_filter($products , fn($pro) => $pro["stock"]<5);
print_r($filterarr1);

$productName = array_map(fn($value) => $value["name"], $products);
print_r($productName);
$productMap = array_map(fn($value) =>  $value["name"]." : ". $value["price"], $products);
print_r($productMap);

$total = array_reduce($products, fn($sum, $val) => $sum+ $val["stock"]*$val["price"],0);
echo '<br>'. "Total:" .$total;
$total1 = array_reduce($products, fn($sum, $val) => $sum+ $val["stock"],0);
echo '<br>'. "Quantity:" .$total1 .'<br>';
$reversedArr = array_reverse($products);
print_r($reversedArr);
 require_once "functions.php";

print_r(formatPrice(850, $products));
print_r(getProductsUnderPrice(1000, $products));
?>
</body>
</html>

