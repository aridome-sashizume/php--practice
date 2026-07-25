<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $product_name = "ノートパソコン";
        $price = 80000;
        $quantity = 2;
        $tax_rate = 0.1;

        // 小計の計算
        $subtotal = $price * $quantity; 

        // 消費税の計算
        $tax = $subtotal * $tax_rate;

        // 合計金額の計算
        $total = $subtotal + $tax;

        echo "商品名: " . $product_name . "<br>";
        echo "価格: " . $price . "円<br>";
        echo "数量: " . $quantity ."個 <br>";
        echo "小計: " . $subtotal . "円<br>";
        echo "消費税（10%）: " . $tax . "円<br>";
        echo "<strong>合計金額: " . $total . "円 </strong><br>";    
    ?>  
</body>
</html>