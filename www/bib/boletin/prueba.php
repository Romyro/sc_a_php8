<?php error_reporting(E_ALL);
header("Content-Type: text/html;charset=utf-8");
include("../../biblioteca/interno/adodb/adodb.inc.php");
include('../../Connections/bibli.php');
//include("funciones/formato.php"); 
$db = NewADOConnection("mysql");
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?><?php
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

//$id = $_GET['id']; 
$id = 12420;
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
	$texto2 = preg_replace("/class\s*=\s*'[^\']*test2[^\']*'/", "class=''", $texto);
		//echo utf8_encode($texto); exit;
	$editorial = $res->fields['editorial']; 
	$enlace = $res->fields['enlace']; 
	//$fila = armaDoctrina($id,"",$titulo,$autor,$texto,$editorial,$enlace,"tc"); //tc = texto completo		
}//$result->RecordCount()=0		
$db->Close();


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>    
    
    <script src="http://wwwjuri.jus.mendoza.gov.ar/ejemplos/jsPDF-AutoTable-master/examples/libs/faker.min.js"></script>
    
    <script src="funciones/logo.js"></script>-->
    <link href="css/base.css" rel="stylesheet">
  	<link href="css/visualizar.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">
   
    <link href="css/interface.css" rel="stylesheet">
   
  <script src="https://cdn.jsdelivr.net/npm/pagedjs@0.3.5/dist/paged.min.js"></script>

  
	
    

<style>
.imprimir{display:none; }

@media print {
	
	.imprimir{
		display:block; 
		margin:0; 
		padding:0 0 0 0;
		border-bottom: 2px solid #999;
	}
	
	@page {
    	size: A4;
		margin-top: 2.5cm;
		margin-bottom: 2cm;
		margin-left: 2cm;
  		margin-right: 2cm;
	
		
    }
	 
	@page:first {
		margin-top:0.5cm !important;
	}
	
	.imprimir{
			display:block; 
			margin:0 !important; 
			padding:0 !important;
			border-bottom: .1cm solid #999;
	}
	 .imprimir img{margin:0 !important; padding:0 !important; }
	    
	.main {
		margin: 1cm 0cm 0cm 0cm !important;
		padding: 0 !important;
		float:none;
	}
	
	.header,
	.navegador,
	.subtop,
	.botonera, 
	.breadcrumb {
		display:none; 
	}
	
	

}
</style>
    
</head>
  
<body id="esbody">
	<button onclick="topFunction()" id="botonTop" title="Ir a Arriba"><i class="fas fa-angle-up"></i></button>
    

<div class="header">
	<a id="logo" href="http://jusmendoza.gob.ar/" title="Poder Judicial de Mendoza"><img src="../images/logo.png" alt="Poder Judicial Mendoza"></a>
</div>

<div class="navegador">
 	<div class="topnav" id="esTopnav"></div>    
</div>

<div class="subtop"></div>

<ul class="breadcrumb">
    <li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/index.php">Biblioteca Martín Zapata</a></li>
    <li>Boletín</li>
</ul>


<div class="imprimir"><img src="../images/logo_biblio.png" width="50%" height="50%"></div>
<div class="main" id="main">
	
	
  <table id="datos">
        <tr>
            <th scope="row"><span class="eti">Titulo</span></th>
            <td><?php echo utf8_encode($titulo); ?></td>
        </tr>
        <tr>
            <th scope="row"><span class="eti">Autor</span></th>
            <td><?php echo utf8_encode($autor); ?></td>
        </tr>
        <tr>
            <th scope="row"><span class="eti">Origen</span></th>
            <td><?php echo utf8_encode($editorial); ?></td>                
        </tr>
        <tr class="botonera">
        	<td colspan="2" style="text-align:right;">
            	<button class="btn" onClick="window.print()"><i class="fa-regular fa-file-pdf"></i> .Pdf</button>
            </td>
        </tr>
        <!--
        <tr>
        <th scope="row">&nbsp;</th>
        <td>&nbsp;</td>
        <tr>
        <tr id="tab_texto"><td colspan="2"><br><?php echo utf8_encode($texto); ?></td></tr>
        -->
    </table>
    
       
    <div id="elTexto"><?php echo utf8_encode($texto); ?></div>
        
       
</div>  
    


<script type="text/javascript"> 

/*


$("#btnDownload").click(function(){    
	
	var doc = new jsPDF();   
	
		var elementHandler = {
			'#ignorePDF': function(element, renderer) {return true; }    
    	}; 
		
		var margins = { top: 20, right: 20, bottom: 20, left: 20 }
		
		doc.addImage(logo, 'JPEG', 20, 5);
		
		var source = document.getElementById("contenido");
	 	
		doc.fromHTML(source, 20, 30, {    
            'width': 180,    
            'elementHandlers': elementHandler    
        });       
    	doc.save('HTML-To-PDF-Dvlpby-Bhavdip.pdf');    
      
       
});    
*/ 
	

</body>
  
</html>
