<?php error_reporting(E_ALL);
//session_start();
include("../../biblioteca/adodb/adodb.inc.php");
include("../../Connections/bibli.php");
header('Content-Type: text/html; charset=UTF-8');
$db = NewADOConnection("mysql");
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>


<?php
/*
Author: Javed Ur Rehman
Website: https://www.allphptricks.com
*/

// Enter your Host, username, password, database below.
// I left password empty because i do not set password on localhost.
/*$con = mysqli_connect("localhost","root","","register");
	if (mysqli_connect_errno()){
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		die();
		}

date_default_timezone_set('Asia/Karachi');	
$error="";	*/
?>
