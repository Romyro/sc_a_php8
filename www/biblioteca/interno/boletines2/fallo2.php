<?php
header('Content-Type: text/html; charset=UTF-8');
include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("funciones/formato.php"); 

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php


//echo $_SERVER['SERVER_NAME'];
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
if($Ip==""){echo ""; exit; }
?>


<?php 
$id = $_GET[id];
$fila = "";
$query = "SELECT * FROM bol_fallo WHERE id_fallo = $id";		//echo  $query; exit;
$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
if($result->RecordCount()==0){
	$datos = "";		
	$texto = "";
}else{//$result->RecordCount()=0
	$id = $result->fields['id_fallo'];  settype($id, "integer");
	$fecha = $result->fields['fecha'];
	$fecha = date("d/m/Y",strtotime($fecha)); 
	$voces = $result->fields['voces'];
	$numero = $result->fields['numero'];  		
	$caratula = $result->fields['caratula']; 
	$origen = $result->fields['origen'];		
	$editorial = $result->fields['editorial']; 
	$enlace = $result->fields['enlace']; 
	$texto = $result->fields['texto'];
	$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,$texto,$editorial,$enlace,"tc"); //tc = texto completo		
}//$result->RecordCount()=0		
$db->Close();

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<title><?php echo "Fallo ".$id." Boletín del ".$fecha; ?></title>
<style>
*{font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }

#container{
margin:0 1px;
border:1px solid #CCCCCC;
/*border-top:5px solid #CCCCCC;*/
background-color:#F9F9F9;
padding: 0px 20px;
line-height:1.5;
/*color:#084C8D;*/
}

#container #main ul{
	margin:20px;
	padding:5px 30px;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
border-top:5px solid #CCCCCC;
background-color:#118ade;
}

#descarga a, #descarga a:link, #descarga a:visited, #descarga a:hover{
color:#FFFFFF;
font-weight:bold;
font-size:87.5%;
}

#descarga a:hover{color:#FFFFFF; }

div.vetexto{
/*font-size:87.5%;*/
padding:20px 30px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#footer{
text-align:right;
font-size:68.8%;
padding:5px;}
</style>
</head>

<body>
	
	<div id="container">		
		<div id="main">	
			<div id="descarga">
            	<?php 
					//echo '<a href="/biblioteca/interno/boletines2/funciones/falloword.php?id=$id" target="_self">DESCARGAR</a>' ?>
            </div>	
			<?php echo utf8_encode($fila); ?>
				
			 
		</div><!--main-->		
		<div id="footer">Integramente Desarrollado por: Ing. Amira Eluani - Inform&aacute;tica Documental</div>
	</div><!--container-->

</body>

</html>
