<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
Expresiones regulares

<label><input id="numero" type="text"></label>
<a onClick="valida()" >validar</a>
<script language="javascript" type="text/javascript">
var n = '13-03720355-0/1';
var nn = encodeURIComponent(n);
alert(nn); //return;
var expreg = /^[A-Z]{1,2}\s\d{4}\s([B-D]|[F-H]|[J-N]|[P-T]|[V-Z]){3}$/;
var esNumero =/^[0-9]{5,}$/
var numSc = /^13[0-9]{9,}$/
//var er = /^13\-[0-9]{8}\-[0-9]{1}\/?[0-9]{0,2}$/; //valida numero de expediente tipo: 13-03747311-6/1
var er = /^(13\-[0-9]{8}\-[0-9]{1}\/[0-9]{1,2})|(13\-[0-9]{8}\-[0-9]{1}\/?[0-9]{0,2})|([0-9]{5,})$/;	
//http://blog.jgutix.com/2012/05/expresiones-regulares-y-pruebas-en.html
//http://codexexempla.org/articulos/2008/exp_regulares_2.php
//http://chuwiki.chuidiang.org/index.php?title=Expresiones_regulares_en_javascript#Expresiones_simples
//https://www.pedroventura.com/javascript/expresiones-regulares-en-javacript-teoria-y-ejemplos/
//http://programacion.jias.es/2012/03/validar-direccion-de-correo-con-expresiones-regulares-en-javascript


function valida(){ 
	
	var num = document.getElementById('numero').value; //alert(num);
	if(num==""){ 
		document.getElementById('numero').focus();
		return; 
	}
	
	if(esNumero.test(num)){//es numero
		var largo = num.length; //alert("la" +largo)
		if(largo>6){//Verificar formato nuevo 
			if(numSc.test(num)){// 13037473116
				var num0 = num.slice(0,2); //alert(num0)
				var num1 = num.slice(2,10);
				var num2 = num.slice(10); // alert(num3);
				var num3 = "";
				if(num2.length > 1){
					var nu0 = num.slice(10,11);
					var nu1 = num.slice(11);
					num2 = nu0;
					num3 = "/" + nu1;
				}//(num2.length > 1)
				var cuij = num0 + '-' + num1 + '-' +  num2 + num3;
				alert(cuij);
			}else{
				var msg = "ERROR: " + num  + " número inválido. ";
				alert(msg);
			}//(numSc.test(num))		
		}else{
			alert("numero " + num);
		}//(largo>6)
		
	
	}else{//no es número
		if(er.test(num)){
		alert("bien"); return;
			//alert("cuij");
			var C = num.split("-");
			alert(C[2]);
			if(C[2].length==1){var salida = C.join(''); alert(salida); }
			
			if(C[2].length>1){
				var barra = C[2].indexOf("/"); 
				if(barra>0){
					var Fin = C[2].split("/");
					var salida = C[0].concat(C[1],Fin[0],Fin[1]);
				}else{var salida = C.join(''); }
				alert(salida);
			}			
		}else{alert("mal"); return; }
	}//esNumero.test(num)
}
		
	
	

	
</script>

</body>
</html>
