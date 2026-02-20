<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento Sin título</title>
</head>

<body>

<label>Caratula: </label><br><textarea id="caratula" cols="" rows="5"></textarea><br>

<input id="vector"  onClick="vectoriza() "type="button" value="Vectorizar">
<div id="salida"></div>
<input id="lineas" type="text">
<input id="reem"  onClick="vectoriza() "type="button" value="Reemplaza">
<div id="sale"></div>
<script language="javascript" type="text/javascript">

function vectoriza(){//: "BOTTONE NATALIA NOELIA \nC/ \nTOLEDO MARCOS \nP/ \nEJECUCION DE SENTENCIA\n"
	var cadena = document.getElementById('caratula').value;
	var salto = /\n/;
	//document.getElementById("salida").innerHTML = cadena; return;
	//var C =  cadena.split(" "); 
	var li = document.getElementById('lineas').value;
	var L = li.split(" ");
	var C = cadena.split(salto);
	var text = "";
	//alert(C[0]); return;
	var i;
	var j;
	
	var Cc;
	for(j=0; j<L.length; j++){
		Cc = C[L[j]-1]; alert(Cc);
		var V = Cc.split(" ");
		for(i = 0; i < V.length; i++) {
			text += V[i].charAt(0) + ". " ;
		}
		text += C[L[j]];
		alert(text); 
	}
	 
	//for (i = 0; i < C.length; i++) {
//	
//		
//		
//	}
//	document.getElementById("salida").innerHTML = text;
	
}

</script>

</body>
</html>
