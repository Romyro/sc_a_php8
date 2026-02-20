<?php error_reporting(E_ALL);
header("Content-Type: text/html;charset=utf-8");
include("../../biblioteca/interno/adodb/adodb.inc.php");
include('../../Connections/bibli.php');
//include("funciones/formato.php"); 
$db = NewADOConnection("mysql");
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");

	$Ip = "";
	function getRealIpAddr(){
		$ip = ""; 
		if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
			$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
		} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
		} else {$ip=$_SERVER['REMOTE_ADDR']; }  	
		//return $ip; 
		//$ip="155.555.965.526";
		if($ip!=""){
			$Ip = explode('.', $ip);
			if($Ip[0]==10){return $ip; }
			else{return ""; }
		}else{return ""; }
	}

	$Ip=getRealIpAddr();
	if($Ip==""){echo ""; exit;}

	$id = $_GET['id']; 
	//$id = 12420;
	$fila = "";
	$sql = "SELECT * FROM bol_doctrina WHERE id_doctrina = $id";		//echo  $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	if($res->RecordCount()==0){
		$datos = "";		
		$texto = "";
	}else{
		$id = $res->fields['id_doctrina'];  settype($id, "integer");	
		$titulo = $res->fields['titulo']; 		
		$autor = $res->fields['autor'];// echo $autor; 
		$texto = trim($res->fields['texto']);
		$texto = preg_replace('/class=".*?"/', '', $texto);
		//$texto = preg_replace('/<[^>]*>/', '', $texto);
		$texto = preg_replace('/<span[^>]+\>/i', '', $texto); 
		$editorial = $res->fields['editorial']; 
		$enlace = $res->fields['enlace']; 		
	}		
	$db->Close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="css/documento.css">
</head>
  
<body id="esbody">
	
<button onclick="topFunction()" id="btnTop" title="Go to top"><i class="fa-solid fa-square-caret-up"></i></button>    

<div class="header"><img src="../images/logo_biblio.png" width="432" height="87"></div>

<div class="main">
  <table id="datos">
        <tr class="nover">
            <th scope="row"><span class="eti">Titulo</span></th>
            <td><?php echo utf8_encode($titulo); ?></td>
        </tr>
        <tr class="nover">
            <th scope="row"><span class="eti">Autor</span></th>
            <td><?php echo utf8_encode($autor); ?></td>
        </tr>
        <tr>
            <th scope="row"><span class="eti">Origen</span></th>
            <td><?php echo utf8_encode($editorial); ?></td>                
        </tr>
        <tr class="botonera">
        	<td colspan="2" style="text-align:right;">
            	<button class="btn" onClick="window.print()"> <i class="fa-regular fa-file-pdf"></i> </button>
            </td>
        </tr>
        <tr>
        	<td colspan="2"><div id="elTexto"><?php echo utf8_encode($texto); ?></div></td>
        </tr>
    </table>       
 
        
       
</div>  
<script>
// Get the button
var bTop = document.getElementById("btnTop");

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    bTop.style.display = "block";
  } else {
    bTop.style.display = "none";
  }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}


/*r='@media print{a[href]:after {display:none !important}}'; 
var s=document.createElement('style'); 
s.appendChild(document.createTextNode(r)); document.body.appendChild(s);*/
/*
javascript:(function(){var nS=document.createElement('style'),r='@media print{a[href]::after {display:none!important}}'; nS.id ='style_! !!';nS.setAttribute('type','text/css');nS.textContent=r;document.querySelector('head,body').appendChild(nS)})();
*/
</script>   



</body>
  
</html>
