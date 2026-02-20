<?php
header('Content-Type: text/html; charset=UTF-8');

$texto = " hola-chau -hoy - mañana  ";
echo "texto: ".$texto."<br>";
$neot = str_replace("-"," - ", trim($texto) );
$neot = str_replace("  "," ",$neot);
echo $neot;
exit;





// $relacionados = "123-159-15989";
$relacionados = "123";
$sacar = "123";
echo "<br>relacionados: ".$relacionados."<br>";

$R = explode("-", $relacionados);
print_r($R);
if (($key = array_search($sacar, $R)) !== false) {
    unset($R[$key]);
}

//$neo = str_replace($sacar, "", $relacionados);
echo "<br>";

print_r($R);
echo "<br>".implode("-", $R);
exit;


////
$magistS = "GOMEZ";
$voto = "";
$adhiereV = "";
$disidente = "GARAY CUELI";
$adhiereD = "ADARO-VALERIO";
$ampliatorio = "";
$adhiereA= "";
$otrovoto = "";
$adhiereO = "";

$jueces = verificarVotos($magistS,$voto,$adhiereV,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otrovoto,$adhiereO);

echo "<br>Jueces: ".$jueces;

function verificarVotos($magistS,$voto,$adhiereV,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otrovoto,$adhiereO){
	
	$args = func_get_args();
    $args_aux = array();
	$J_aux = array();
	$M_aux = array();

    // Aplicar las transformaciones a cada argumento
    foreach ($args as $arg) {
        $arg_aux = str_replace(" - ", "-", $arg);
        $arg_aux = str_replace(" -", "-", $arg_aux);
        $arg_aux = str_replace("- ", "-", $arg_aux);
//        $args_aux[] = $arg_aux;
		
		
		if ( $arg_aux != "" ) {
            if (strpos($arg_aux, "-") !== false) {
                // Si contiene "-", separarlo y agregar cada parte
                $partes = explode("-", $arg_aux);
                foreach ($partes as $parte) {
                    array_push($J_aux,trim($parte));
					//$J_aux[] = trim($parte);
                }
            } else {
                // Si no contiene "-", agregar el argumento completo
                array_push($J_aux,trim($arg_aux));
				//$Apellidos[] = $arg_aux;
            }
        }
		
		
		
    } // foreach

    // Asignar los valores transformados de vuelta a las variables originales
//    list($magistS_aux, $voto_aux, $adhiereV_aux, $disidente_aux, $adhiereD_aux, $ampliatorio_aux, $adhiereA_aux, $otrovoto_aux, $adhiereO_aux) = $args_aux;

//	print_r($args_aux);
	
	print_r($J_aux);
	
	for ( $i_aux = 0; $i_aux < count($J_aux); $i_aux++ ){
		if ( !in_array($J_aux[$i_aux], $M_aux) ) { array_push($M_aux, $J_aux[$i_aux]); } 
	}
	
	echo "<br>".implode(" - ", $M_aux);
	
    // Aquí puedes seguir trabajando con las variables transformadas, por ejemplo:
    //echo "<br>".$magistS_aux . "\n";
//    echo $voto_aux . "\n";
//    echo $adhiereV_aux . "\n";
//    echo $disidente_aux . "\n";
//    echo $adhiereD_aux . "\n";
//    echo $ampliatorio_aux . "\n";
//    echo $adhiereA_aux . "\n";
//    echo $otrovoto_aux . "\n";
//    echo $adhiereO_aux . "\n";
	
	
	
	
	/*
	$magistS_aux = $magistS;
	$magistS_aux = str_replace(" - ", "-", $magistS_aux);
	$magistS_aux = str_replace(" -", "-", $magistS_aux);
	$magistS_aux = str_replace("- ", "-", $magistS_aux);
	
	$M_aux = array();
	
	$pos = strpos($magistS_aux,"-");
	
	if ( $pos !== false ) { 				
		$M_aux = explode("-", $magistS_aux); 
	} else { 
		array_push($M_aux, $magistS_aux);
	} // print_r($M_aux);
	
	if ( $voto != "" && !in_array($voto, $M_aux) ) { array_push($M_aux, $voto); } 
	if ( $adhiereV != "" && !in_array($adhiereV, $M_aux) ) { array_push($M_aux, $adhiereV); } 	
	
	if ( $disidente != "" && !in_array($disidente, $M_aux) ) { array_push($M_aux, $disidente); } 
	if ( $adhiereD != "" && !in_array($adhiereD, $M_aux) ) { array_push($M_aux, $adhiereD); } 
	
	if ( $ampliatorio != "" && !in_array($ampliatorio, $M_aux) ) { array_push($M_aux, $ampliatorio); } 
	if ( $adhiereA != "" && !in_array($adhiereA, $M_aux) ) { array_push($M_aux, $adhiereA); } 	
	
	if ( $otrovoto != "" && !in_array($otrovoto, $M_aux) ) { array_push($M_aux, $otrovoto); } 
	if ( $adhiereO != "" && !in_array($adhiereO, $M_aux) ) { array_push($M_aux, $adhiereO); } 	
	
	return implode(" - ", $M_aux);
	*/
	
}

exit;



?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>prueba</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>


<style>

body {
height: 2000px; /* Para demostrar el desplazamiento */
margin: 0;
padding: 0;
font-family: Arial, sans-serif;
}

#mySidenav {
position: fixed;
top: 50%;
right: 0;
transform: translateY(-50%);
z-index: 1000; /* Asegura que el contenedor esté encima de otros elementos */
}

#mySidenav button {
  position: absolute;
  right: -80px;
  transition: 0.3s;
  padding: 10px 20px;
  width: 100px;
  text-decoration: none;
  font-size: 16px;
  color: white;
  border-radius: 5px 0 0 5px;
  border:none;
}

#mySidenav button:hover {
  right: 0;
}

#about {
  top: 20px;
  background-color: #04AA6D;
}

#blog {
  top: 60px;
  background-color: #2196F3;
}

#projects {
  top: 100px;
  background-color: #f44336;
}

#contact {
  top: 140px;
  background-color: #555
}
</style>
</head>
<body>

<div id="mySidenav" class="sidenav">
 <!-- <a href="#" id="about">About</a>
  <a href="#" id="blog">Blog</a>
  <a href="#" id="projects">Projects</a>
  <a href="#" id="contact">Contact</a>
  <button></button>-->
  <button id="about">About</button>
  <button id="blog">Blog</button>
  <button id="projects">Projects</button>
  <button id="contact">Contact</button>
</div>

<div style="margin-left:80px;">
  <h2>Hoverable Sidenav Buttons</h2>
  <p>Hover over the buttons in the left side navigation to open them.</p>
</div>
   
</body>
</html> 