<?php
include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("funciones/formato.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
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
if($Ip==""){echo ""; exit;}


?>



<?php 
$id = $_GET[id]; 
$fila = "";
$query = "SELECT * FROM bol_doctrina WHERE id_doctrina = $id";		//echo  $query; exit;
$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
if($result->RecordCount()==0){
	$datos = "";		
	$texto = "";
}else{//$result->RecordCount()=0
	$id = $result->fields['id_doctrina'];  settype($id, "integer");	
	$titulo = $result->fields['titulo']; 		
	$autor = $result->fields['autor'];// echo $autor; 
	$texto = $result->fields['texto'];	//echo $texto; exit;
	$editorial = $result->fields['editorial']; 
	$enlace = $result->fields['enlace']; 
	$fila = armaDoctrina($id,"",$titulo,$autor,$texto,$editorial,$enlace,"tc"); //tc = texto completo		
}//$result->RecordCount()=0		
$db->Close();

?>
<!--<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	-->
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"> 
<title><?php echo "Doctrina ".$id." del ".$fecha; ?></title>

<script src="funciones/to_rtf/html-to-rtf-browser.js"></script>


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
background-color:#FFCC00;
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
				//echo '<a href="/biblioteca/interno/boletines2/funciones/doctrinaword.php?id='$id; " target="_self">DESCARGAR</a>?>
             </div>		
			<div id="texto"><?php echo $fila; ?></div>
		</div><!--main-->		
		<div id="footer">Integramente Desarrollado por: Ing. Amira Eluani - Inform&aacute;tica Documental</div>
	</div><!--container-->
<script>

var a = window.document.createElement('a');
a.href = window.URL.createObjectURL(new Blob(['Test,Text'], {type: 'text/csv'}));
a.download = 'test.csv';

// Append anchor to body.
document.body.appendChild(a);
a.click();

// Remove anchor from body
document.body.removeChild(a);


//var htmlToRtf = require('html-to-rtf');
var htmlText = document.getElementById("texto").innerHTML; //or whatever html you want to transform
//var htmlAsRtf = htmlToRtf.convertHtmlToRtf(htmlText); 

var htmlToRtfLocal = new window.htmlToRtf();
var rtfContent = htmlToRtfLocal.convertHtmlToRtf(htmlText);
//htmlToRtf.saveRtfInFile('<Path>/<FileName>.rtf', rtfContent);
var url = URL.createObjectURL(rtfContent);
document.getElementById('link').href = url;
</script>

</body>

</html>
