<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
</head>

<body>

<div id="salida"></div>
</body>
</html>
<script language="javascript" type="text/javascript">

//function bus(){
	var parametros = "funcion=bus";
	ajax = crearInstancia();	
	if(ajax){
		var url = "bus.php";
		ajax.onreadystatechange=eBus;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
//}

function eBus(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText;
			if(resp!=""){
				document.getElementById('salida').innerHTML = resp;
			}	
		}
	}
}

/*var p= document.getElementById('prueba').value;

String.prototype.guion = function(){
	var s = this
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/-{1,}/g," - ");	
	s = s.replace(/\s{1,}/g," ");
	return s;
}

pe=p.guion();
document.getElementById('prueba').value = pe;
*/
</script>