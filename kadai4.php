<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>複合代入演算子の練習</title>
</head>
<body>
    <?php
        echo "<h1>複合代入演算子の練習</h1>";
        $score = 100; //初期スコア
        echo "初期スコア: " . $score . "<br>";
        
        //スコアに50を加算  
        $score += 50; //ボーナスステージクリア
        echo "ボーナス後: " . $score . "<br>";
        
        //スコアから30を減算
        $score -= 30; //ダメージ
        echo "ダメージ後: " . $score . "<br>";
        //2倍アイテム
        $score *= 2; //スコアを2倍
        echo "最終スコア: " . $score . "<br>";
    ?>  
</body>
</html>