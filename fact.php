<?php
    $n=$_POST["num"];
    if(isset($n)){
    function fact($n){
        if($n<=1){
            return 1;
        }
        else{
            return $n*fact($n-1);
        }
    }

    echo "Factorial of $n is ".fact($n);}
?>
<!DOCTYPE html>
<html>
<body>
        <form action="" method="POST">
            Enter a Number:<input type="text" name="num"><br>
        <button type="submit">Submit</button></form>
</body>
</html>