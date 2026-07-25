<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 割引計算プログラム</title>
</head>
<body>
    <?php
        echo "<h1>割引計算プログラム</h1>";
        $original_price = 5000; //元の価格
        $discount_rate = 0.20; //割引率

        $discount_amount = $original_price * $discount_rate;
        $final_price = $original_price - $discount_amount;

        echo "元の価格：" .$original_price . "円<br>";
        echo "割引率：" . ($discount_rate * 100) . "%<br>";
        echo "割引額：" . $discount_amount . "円<br>";
        echo "<strong>最終価格：" . $final_price . "円</strong><br>"
    ?>
</body>
</html>