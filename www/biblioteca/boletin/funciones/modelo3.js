// JavaScript Document
if(window.addEventListener){
	window.addEventListener("load", inicio);  
	window.addEventListener("load", function(){fix_sidemenu(); });
//	window.addEventListener("scroll", function(){fijamenu(); });
	window.addEventListener("scroll", function(){fix_sidemenu(); });
	window.addEventListener("resize", function(){fix_sidemenu(); });  
	window.addEventListener("touchmove", function(){fix_sidemenu(); }); 
	
}else if(window.attachEvent){
//	window.attachEvent("onload", inicio); 
	window.attachEvent("onscroll", function(){fijamenu(); });
	window.attachEvent("onscroll", function(){fix_sidemenu(); });
	window.attachEvent("onresize", function(){fix_sidemenu(); });  
	window.attachEvent("ontouchmove", function(){fix_sidemenu(); });
	window.attachEvent("onload", function(){fix_sidemenu(); });
}


function inicio(){
/*	var wh = tamVentana(); // wh: [width, height]
	var w = wh[0];
	var h = wh[1];
	var uc = (w - 11)/12; //width de cada una de las 12 columnas; 11 es el border interior de 1px de cada grid 
	var p = 0; //número del porcentaje
	p=(w - 2*uc)*100/w //ancho de la pantalla menos dos columnas, una para cada margen lateral
	$('esBody').style.maxWidth = p + "%";
	$('esBody').style.width = p + "%";
	p = (uc/2)*100/w; // mitad de una columna
	$('esBody').style.paddingRight =  p + "%";
	$('esBody').style.paddingLeft =  p + "%";
	p = (2*uc)*100/w //dos columnas
	$('sidenav').style.width = p + "%";
	$('leftmenuinner').style.width = p + "%";
	p = (2*uc*100/w) + (uc/2)*100/w
	$('belowtopnav').style.marginLeft = p + "%";

//	return;
	var p = tamVentana();
	var h = p[1] - 70; //
	$('sidenav').style.maxHeight = h + "px";
	$('leftmenuinner').style.maxHeight = h + "px";
	$('leftmenuinnerinner').style.maxHeight = h + "px";
	$('esBody').style.width = (p[0]-20) +  "px";//p[0] es el ancho de la pantalla, 20 es el ancho del scroll.
	var pp = (p[0]-20)* 1/100; //p[0] es el ancho de la pantalla, 20 es el ancho del scroll. calculo el 1%
	$('esBody').style.borderLeftWidth = (3*pp) +"px";
	$('esBody').style.borderLeftColor = "#CCC";
	$('esBody').style.borderLeftStyle = "solid";
	$('esBody').style.borderRightWidth = (3*pp) +"px";
	$('esBody').style.borderRightColor = "#CCC";
	$('esBody').style.borderRightStyle = "solid";
	$('contenedor').style.paddingRight = (3*pp) +"px";
	$('contenedor').style.paddingLeft = (3*pp) +"px";
*/	var hoy = esHoy(); //ajax
	//alert(hoy); //return;
	$('esFecha').innerHTML = "BOLET&Iacute;N DEL:" + hoy;	
	buscaBol("",hoy,"visibles"); //modelo3.js
		
}  
/*.c1 {width: 8.33%;}
.c2 {width: 16.66%;}
.c3 {width: 25%;}
.c4 {width: 33.33%;}
.c5 {width: 41.66%;}
.c6 {width: 50%;}
.c7 {width: 58.33%;}
.c8 {width: 66.66%;}
.c9 {width: 75%;}
.c10 {width: 83.33%;}
.c11 {width: 91.66%;}
.c12 {width: 100%;}
*/

function fix_sidemenu() {
	var wh = tamVentana(); // wh: [width, height]
	var w = wh[0];
	var h = wh[1];
	var uc = (w - 11)/12; //width de cada una de las 12 columnas; 11 es el border interior de 1px de cada grid 
	var p = 0; //número del porcentaje
	p=(w - 2*uc)*100/w //ancho de la pantalla menos dos columnas, una para cada margen lateral
	$('esBody').style.maxWidth = p + "%";
	$('esBody').style.width = p + "%";
	p = (uc/2)*100/w; // mitad de una columna
	$('esBody').style.paddingRight =  p + "%";
	$('esBody').style.paddingLeft =  p + "%";
	p = (2*uc)*100/w //dos columnas
	$('sidenav').style.width = p + "%";
	$('leftmenuinner').style.width = p + "%";
	p = (2*uc*100/w) + (uc/2)*100/w
	$('belowtopnav').style.marginLeft = p + "%";
	
	var w, top;
	w = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;	
	
	top = scrolltop();   //alert(top); return;
	
	if(w < 993 && w > 600){
		if (top == 0) {document.getElementById("sidenav").style.top = "138px"; //148 es la altura del encabezado mas topmenu
			
		}
		if (top > 0 && top < 100) {
			document.getElementById("sidenav").style.top = (138 - top) + "px";      
		}
		
		if (top > 100) {
			document.getElementById("sidenav").style.top = document.getElementById("topnav").offsetHeight + "px";
			document.getElementById("belowtopnav").style.paddingTop = "33px";
			document.getElementById("topnav").style.position = "fixed"; 
			document.getElementById("topnav").style.top = "0";
			//document.getElementById("topnav").style.width = "90%";
		} else {
	  		document.getElementById("belowtopnav").style.paddingTop = "0";
	  	//	document.getElementById("topnav").style.position = "relative";
		}
	
		document.getElementById("leftmenuinner").style.paddingTop = "0"; //SCROLLNYTT
		
	}else {
		if (top == 0) {
	  		document.getElementById("sidenav").style.top = "138px";      
		}
		if (top > 0 && top < 66) {
	  		document.getElementById("sidenav").style.top = (138 - top) + "px";      
		}
		if (top > 66) {
	  		document.getElementById("sidenav").style.top = "33px";
	  		if (w > 992) {document.getElementById("leftmenuinner").style.paddingTop = "33px";} //SCROLLNYTT
	  		document.getElementById("belowtopnav").style.paddingTop = "100px";    
	  		//document.getElementById("topnav").style.position = "fixed";
	  		//document.getElementById("topnav").style.top = "0";
		} else {
	  		if (w > 992) { document.getElementById("leftmenuinner").style.paddingTop = (138 - top) + "px";} //SCROLLNYTT
	  		document.getElementById("belowtopnav").style.paddingTop = "0";
			//document.getElementById("topnav").style.position = "relative";
		}
	}
}





///////
function buscaBol(id,fecha,accion){//alert(dia)

	if(accion=="muestra"){
		var A = $('leftmenuinnerinner').getElementsByTagName("A");
		for(var i=0; i < A.length; i++){
			var f = A[i].innerText;
			var clase = A[i].className;
			A[i].className =  A[i].className.replace(" active", "");
			if(f==fecha){A[i].className += " active"; }				
		}//for
	
	}//accion==muestra


	var parametros = "funcion=buscaBol"
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&accion=" + encodeURIComponent(accion); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/modelo3.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			//$('esListado').innerHTML = "";
			var resp = ajax.responseText; 
			if(resp==""){
				//$('esFecha').innerHTML = "No existen boletines disponibles"; 
				return;
			}
			var r = resp.split("@@");	
			$('leftmenuinnerinner').innerHTML+= r[0];
			$('esListado').innerHTML = r[1];
			$('esFecha').innerHTML = "BOLET&Iacute;N DEL: " + r[2];
			//alert(accion);
			if(accion=="visibles"){
				var A = $('leftmenuinnerinner').getElementsByTagName("A");
				for(var i=0; i < A.length; i++){
					var f = A[i].innerText;
					var clase = A[i].className;
					A[i].className =  A[i].className.replace(" active", "");
					if(f==r[2]){A[i].className += " active"; }				
				}//for
			}
			
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}