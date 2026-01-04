<!DOCTYPE html>
<html>
<head><title>PHP Code</title></head>
<body>


<?php

$uname= "";
$unameerr= "";
$pass= "";
$passerr= "";

if (empty ($_POST["uname"]))
{
$unameerr="User Name is req"; 
}
else{
$uname= test_input($_POST["uname"]); 
if (!preg_match("/^[a-zA-Z ]*$/",$uname))  
{
    $unameerr ="Only letters and white space allowed";
}
}

if (empty ($_POST["pass"]))
{
$passerr="password is req"; 
}
else{
$pass= test_input($_POST["pass"]); }


function test_input($data)
{
$data = trim($data); 
return $data;
}

?>

<form method="post" action="">

<fieldset>

<legend>User_NAME</legend>

<input type="text" uname="uname" value="<?php echo $uname;?>">
<?php echo $unameerr; ?><hr>
<input type="submit" name="submit" value="Submit">



<?php
if($_SERVER["REQUEST_METHOD"]== "POST" && empty($unameerr))
{
echo "<h3> Welcome: ".$uname. "</h3>";

}
?>

</fieldset>
</form>
</body>
</html>