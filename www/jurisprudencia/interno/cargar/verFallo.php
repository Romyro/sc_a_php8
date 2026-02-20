<?php session_start(); ?>
<?php if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>CARGAR JURISPRUDENCIA</title>
	
	<script type="text/javascript" src="funciones/js_funciones.js"></script>
	
	<script language="javascript" type="text/javascript">
		var id = '<? echo $_GET[id]; ?>'// id del fallo en la tabla sc_fallos o cc_fallos o jci_fallos
		id = id.replace(/\n/g, "");
		var bd = '<? echo $_GET[bd]; ?>'; // tipo de tribunal en que hará la búsqueda
								  //valores posibles: SC, CC; CCI, CCR, TPM, LAB, JCI, JCO
		bd = bd.toUpperCase();
	</script>
	<style type="text/css">
	#texto{
	margin:20px;
	padding:10px;
	text-align:justify;
	font-family:Arial, Helvetica, sans-serif;
	font-size:12px;
	}
	</style>

</head>

<body>
	<div id="texto"></div>
</body>
</html>
<script language="javascript" type="text/javascript">

buscaTextoFallo(id,bd);
function buscaTextoFallo(id,bd){
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		var parametros = "id=" + id;		
		var parametros = parametros + "&bd=" + bd;
		//alert(parametros);
		XMLHttp.onreadystatechange=eBuscaTextoFallo;
		url = "funciones/buscaTextoFallo.php";
		XMLHttp.open('POST', url, true);
		XMLHttp.send(parametros);							
	}	
}

function eBuscaTextoFallo(){
	if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;		
		document.getElementById('texto').innerHTML = resp;
	}
}
</script>
