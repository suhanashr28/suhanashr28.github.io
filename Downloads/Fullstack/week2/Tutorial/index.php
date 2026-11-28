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
// exercise1
        $categories=["Laptops","Phones","Accessories","Audio"];
        foreach($categories as $category){
        	echo $category . "<br>";

        }
        echo "<hr>";

        
        //exercise2
      	$product=[
      		"name" =>"Wireless Mouse",
      		"price" =>"850",
      		"stock" =>12
      	];
      	foreach ($product as $productKey => $productVal){
      		echo "{$productKey} : {$productVal} <br>";

      	}
      	echo "<hr>";

      	//exercise3
      	
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25], 
    ["id" => 103, "name" => "Gaming Laptop", "category" => "Laptop", "price" => 10000, "stock" => 10],
    ["id" => 104, "name" => "SmartPhone", "category" => "Phone", "price" => 50000, "stock" => 3],
    ["id" => 105, "name" => "SmartWatch", "category" => "Watch", "price" => 1000, "stock" => 50]
];


foreach ($products as $product) {
    foreach ($product as $productKey => $productVal) {
        echo "{$productKey} : {$productVal} <br>";
    }
    echo "<hr>";
}

//exercise 4
	
	$product=[
		"name" =>"SmartPhone",
		"price" =>"5000",
		"stock" =>10
	];
	foreach($product as $productKey => $productVal){
      		echo "{$productKey} : {$productVal} <br>";

      	}
      	echo "<hr>";

//exercise5
      	$products =[
      	["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25]
];

	$filteredProduct = array_filter($products, fn($value)=>$value["price"] >500);
	echo "<pre>";
	
	print_r($filteredProduct) ;



	//exercise 6
	$products =[
      	["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 8]
];

	$filteredProduct = array_filter($products, fn($value)=>$value["stock"] <10);
	print_r($filteredProduct) . "<br>";
	
	//exercise 7
	$products =[
      	["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 8]
];
$productNames = array_map(fn($product) => $product['name'], $products);
print_r($productNames);

//exercise 8
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25], 
    ["id" => 103, "name" => "Gaming Laptop", "category" => "Laptop", "price" => 10000, "stock" => 10]
];
$productStrings = array_map(
    fn($product) => "{$product['name']} - Rs. {$product['price']}",
    $products
);
print_r($productStrings);

//exercise9
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25], 
    ["id" => 103, "name" => "Gaming Laptop", "category" => "Laptop", "price" => 10000, "stock" => 10]
];
$reduceProduct = array_reduce($products, fn($sum, $value) => $sum + ($value["price"] * $value["stock"]), 
    0
);
	echo $reduceProduct;


require_once __DIR__ . "/function.php";

// Question 10
$products = [
    ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
    ["id" => 103, "name" => "Gaming Laptop", "category" => "Laptop", "price" => 10000, "stock" => 10]
];

$result = getProductsUnderPrice($products, 1000);

echo "<pre>";
print_r($result);
echo "</pre>";

// Exercise 11
echo formatPrice(850);
	
?>
</body>
</html>


