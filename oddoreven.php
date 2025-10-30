<html>
    <body>
        <form method="GET">
            Enter a number;<input type="text" name="num"><br>
            <button type="submit">Submit</button></form>
</body>
</html>
<?php
    $num=$_GET["num"];
    if(isset($num)){
    if($num%2==0){
        echo "$num is even";
    }
    else{
        echo "$num is odd";
    }}
?>
