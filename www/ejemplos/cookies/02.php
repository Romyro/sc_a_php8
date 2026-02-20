<?php


// set the cookies
setcookie("cookie[three]", "cookiethree");
setcookie("cookie[two]", "cookietwo");
setcookie("cookie[one]", "cookieone");
echo "<br>prueba: ".$_COOKIE['cookie']["one"]."<br>";
// después de que la página se recargue, imprime
if (isset($_COOKIE['cookie'])) {
    foreach ($_COOKIE['cookie'] as $name => $value) {
        $name = htmlspecialchars($name);
        $value = htmlspecialchars($value);
        echo "$name : $value <br />\n";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PHP COOKIES</title>

	
</head>

<body>
<p>
	<?php 
		$C = $_COOKIE['cookie'];
		echo "valor: ".$C["two"];
		echo  "<br>valor: ". $_COOKIE['cookie']["three"];
	?>
</p>
</body>
</html>
