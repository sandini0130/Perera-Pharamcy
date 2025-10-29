<html>
<body>
<?php
$con = mysqli_connect("localhost", "root", "","perera_pharmacy");
if (!$con){
die('Could not connect: ' . mysql_error());
}
else
{
echo "congratulations! connection successfully" ;
echo nl2br("\n");
$sql="INSERT INTO staff(staff_id,staff_name,staff_role,contact_no,staff_email)
 VALUES
 ('$_POST[staffId]',
 '$_POST[staffName]',
 '$_POST[staffRole]',
 '$_POST[contactNo]',
 '$_POST[staffEmail]')";

}
if (!mysqli_query($con,$sql))
{
echo "";
die('Error: ' . mysqli_error($con));
}
else{
echo "Your record was added successfully" ;

header("location: main.html");
}
mysqli_close($con);
?>
</body>
</html>