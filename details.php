<html>
    <head>
        <title>Student details</title>
    </head>
    <body>
        <form action="" method="REQUEST">
            <table border="3px dotted black"> 
            <tr>
                <td>Enter your name:</td>
                <td><input type="text" name="name"><br></td>
            </tr>
            <tr>
                <td>Enter your Email-ID:</td>
                <td><input type="text" name="email"><br>
            </td>
            <tr>
            <td>Enter your Address:</td>
            <td><textarea name="Address"></textarea><br></td></tr>
            <tr>
            <td>Enter your gender:</td><br>
            <td><input type="radio" name="gender" value="Female">Female
            <input type="radio" name="gender" value="Male">Male<br></td>
            <tr>
            <td>Enter your date of birth:</td>
            <td><input type="date" name="DOB"></td>
            <tr>
                <td><input type="submit" name="submit"></td>
            <td><input type="reset" name="clear"></td></tr>
    </table>
            
        </form>
    </body>
</html>

<?php
    $name=$_REQUEST["name"];
    $email=$_REQUEST["email"];
    $address=$_REQUEST["Address"];
    $gender=$_REQUEST["gender"];
    $dob=$_REQUEST["DOB"];
    if(isset($_REQUEST["submit"])){

    echo "Name is $name"."<br>";
    echo "Email-Id is $email"."<br>";
    echo "Address is $address"."<br>";
    echo "Gender is $gender"."<br>";
    echo "Date of birth is $dob"."<br>";}