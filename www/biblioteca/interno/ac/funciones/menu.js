// JavaScript Document
//RELOJ
var now = new Date();
var year = now.getYear();
if (year < 2000) year = year + 1900;

//MENU - IZQUIERDA
function menu(){
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/menu.php";	
		ajax.open("GET",url,true);			
		ajax.onreadystatechange=eMenu;			
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}
	
}

function eMenu(){ 
	if (ajax.readyState==4) { 
	 	resp = ajax.responseText;
		re = resp.split("*");
		var menu = re[0];
		var pie = re[1];
		var arriba = re[2];
		document.getElementById("header").innerHTML = arriba;//alert(arriba);
	   	document.getElementById("izquierda").innerHTML = menu;
		document.getElementById("footer").innerHTML = pie;				
		mueveReloj();
		//altura();
		//setTimeout("altura()",500);
	 } 
} 

function mueveReloj(){
	var momentoActual = new Date();
    var hora = momentoActual.getHours(); //alert(hora);
    var minuto = momentoActual.getMinutes();
    var segundo = momentoActual.getSeconds();

    var str_segundo = new String (segundo)
    if (str_segundo.length == 1)
       segundo = "0" + segundo
	   str_minuto = new String (minuto)
    if (str_minuto.length == 1)
       minuto = "0" + minuto
       str_hora = new String (hora)
    if (str_hora.length == 1)
       hora = "0" + hora

   	var esHora = hora + ":" + minuto + ":" + segundo + " hs.";
	document.getElementById('hora').innerHTML = esHora; //alert(esHora);
 
//    setTimeout("mueveReloj()",1000);
	
} 


function altura(){
		var izq = document.getElementById('izquierda');
		var der = document.getElementById('derecha');
		max = 0;
		try{
			var izq1 = izq.offsetHeight;
			var der1 = der.offsetHeight;
			//alert(izq1+"-"+der1);
			max = mayor(izq1,der1);
			if(max > 0){
				izq.style.height = max + 'px';
				der.style.height = max + 'px';
			}
		}catch(exc){
			alert("Se ha producido un error en la carga del CSS. La página seguirá operativa pero algo más lenta.");
			throw exc;
		}
		//setTimeout("altura()",500);
		/*
				
		
		al = new Array();
		max = 0;
		try{
			if(document.getElementById){
				for(i=0;i<arguments.length;i++){
					if(document.getElementById(arguments[i]))
						al[i] = document.getElementById(arguments[i]).offsetHeight;
				}
				max = mayor(al);
				if(max > 0){
					for(i=0;i<arguments.length;i++){
						if(document.getElementById(arguments[i]))
							document.getElementById(arguments[i]).style.height = max + 'px';
					}
				}
			}
		}
		catch (exc) {
			alert("Se ha producido un error en la carga del CSS. La página seguirá operativa pero algo más lenta.");
			throw exc;
		}
		*/
}

function mayor(izq1,der1){		
		salida = 0;
		datos = new Array();
		datos[0] = izq1;
		datos[1] = der1;
		for(i=0;i<datos.length;i++){
			if(parseInt(datos[i]) > salida)
				salida = datos[i];
		}
		return salida;
}
