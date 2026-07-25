<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>複数判定の判定</title>
</head>
<body>
    <?php
        echo "<h1>複数判定の判定</h1>";
        $age = 25; // 年齢
        $is_member = true; // 会員かどうか
        $is_student = false; // 学生かどうか

        //年齢が18歳以上 かつ 会員である場合: 「割引が適用されます」
        if($age>18 && $is_member) {
            echo "割引が適用されます<br>";
        }
        
        //年齢が65歳以上 または 学生である場合: 「シニア・学生割引が適用されます」
        else if($age>65 || $is_student) {
            echo "シニア・学生割引が適用されます<br>";
        }
        
        else {
            echo "割引は適用されません<br>";
        }
    ?>  
</body>
</html>