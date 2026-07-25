<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>偶数・奇数判定プログラム</title>
</head>
<body>
    <?php
        echo "<h1>偶数・奇数判定プログラム</h1>";
        $number = 7; // 判定する数値

        if ($number % 2 == 0) {
            echo $number . "は偶数です。";
        } else {
            echo $number . "は奇数です。";
        } 
    ?>
</body>
</html>