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
$sql="INSERT INTO orders(drug_id, order_id, order_date, supplier_id, delivery_date)
 VALUES
 ('$_POST[drug_id]',
 '$_POST[order_id]',
 '$_POST[order_date]',
 '$_POST[supplier_id]',
 '$_POST[delivery_date]')";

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