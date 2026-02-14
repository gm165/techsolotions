<?php
$dbname = 'academy';
$cn=mysqli_connect("localhost","root","") or die("Could not Connect My Sql");
mysqli_select_db($cn, $dbname)  or die("Could connect to Database");
?>