<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
	<title>Cargar Texto del Fallo</title>	
	<script language="JavaScript" type="text/javascript" src="richtext.js"></script>
	<link rel="stylesheet" type="text/css" href="../css/estilo.css" media="screen" />	
</head>
<body>
<div id="maincontainer">
	<div id="topsection">
		<div class="innertube">
			<h1>CSS Fixed Layout #2.1- (Fixed-Fixed)</h1>
		</div><!--innertube-->
	</div><!--topsection-->	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
		  <div class="innertube">
			<form name="RTEDemo" method="post" >
				<input name="hBd" id="hBd"type="hidden" value="<?php echo $hBd; ?>">
				<input name="hResultado" id="hResultado" type="hidden" value="<?php echo $hResultado; ?>">
				<input name="hId" id="hId" type="hidden" value="<?php echo $hId; ?>">
				<?php echo $hResultado; ?>
			  <script language="JavaScript" type="text/javascript">
				<!--
				function validar() {
					//make sure hidden and iframe values are in sync before submitting form
					//to sync only 1 rte, use updateRTE(rte)
					//to sync all rtes, use updateRTEs
					//updateRTE('rte1');
					updateRTEs();
					var rte1 = document.RTEDemo.rte1.value;
					if(rte1 == ""){
						alert("ERROR: Ingresar Texto.\n");						
						return;
					}else{
						//alert("rte1 = " + document.RTEDemo.rte1.value);	
						//change the following line to true to submit form
						//return false;
						var bd = document.getElementById('hBd').value;
						var id = document.getElementById('hId').value;
						XMLHttp = crearInstancia();						
						if(XMLHttp){
							var parametros = "bd=" + bd + "&id=" + id + "&texto="+rte1;
							XMLHttp.onreadystatechange=eTextoGrabar;
							url = "../funciones/phptexto.php";
							XMLHttp.open('POST', url, true);
							XMLHttp.send(parametros);		
						}else{alert("No se pudo crear la instancia");}		
					}
				}
				
				function eTextoGrabar() {
					if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
				
					if (XMLHttp.readyState == 4){
						resp = XMLHttp.responseText;
						//alert("resp: "+ resp);									
						var re = resp.split("@");
						var valor = re[0];				
						var mensaje = re[1];
						alert(mensaje);	
						salir();								
					}										
				}
								
			
				//Usage: initRTE(imagesPath, includesPath, cssFile)
				initRTE("images/", "", "");
				//-->
			  </script>
			 
				<script language="JavaScript" type="text/javascript">
					<!--
					//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
					document.writeln('<br><br>');
					writeRichText('rte1', '', 690, 180, true, false);
					//-->
				</script>
			<br>
			<p align="center"><input class="boton" type="button" onClick="validar();" name="submit" value="Grabar"></p>
			</form>
			<form name="f1" id="f1" method="get"></form>
		  </div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->
</body>
</html>
<script language="javascript" type="text/javascript">
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function salir(){
	var bd = window.document.getElementById('hBd').value;
	window.document.f1.action = 'indice.php';
	window.document.f1.submit();
}
</script>