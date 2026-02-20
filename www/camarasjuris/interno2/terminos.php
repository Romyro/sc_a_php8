<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
</head>

<body>

<p>Cantidad de sumarios: <span id="cantS"></span></p>
<hr>
<p>Listar voces</p>
<div id="sonVoces"></div>




</body>
<script language="javascript" type="text/javascript">
contarSumarios();

function contarSumarios(){
	var parametros = "funcion=contarSumarios";
	//alert(parametros); //return;	
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/terminos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); //return; 
			$('cantS').innerHTML  = resp;
			/*var r = resp.split("@@");	
			if(r[0]==1){//el fallo existe desde antes
				limpiarF();
				var babmF = $('babmF');				
				eval('babmF.onclick= function(){}');
				limpiarS();	
				$('esFallo').innerHTML = r[2];
				$('losSumarios').innerHTML = r[3];				
			}//(r[0]==1)
		/*	
			if(r[0]!=""){
				$('sonDatosF').style.display = "none";	
				$('titulo').style.display = "none";
				$('esFallo').style.display = "block";
				$('sonSumarios').style.display = "block";
				$('menuS').style.display = "block";
				$('losSumarios').style.display = "block";									
				$('elFallo').innerHTML = r[0];
				if(r[1]!=""){$('losSumarios').innerHTML = r[1]; }					
			}else{//(resp!="")
				//$('sonDatosF').style.display = "block";				
				//alert("\nERROR al grabar/modificar.\n");
			}//(resp!="")
			*/
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


</script>
</html>
