// JavaScript Document

function abrirVentana(div,ij){
	//Calcular donde se posiciona el top de la ventana (abajo del div que la llamo)
	var top = document.getElementById(div).offsetTop;//alert(top);
	var alto = document.getElementById(div).offsetHeight; //alert(alto)
	var abajo = parseInt(top) + parseInt(alto) - parseInt(alto);
	document.getElementById('esVentana').style.top = abajo + "px";
	
	//Calcular el alto de la capa fondo dependiendo de alto de la respuesta
	var top2 = document.getElementById('footer').offsetTop;
	var alto2 = document.getElementById('footer').offsetHeight;
	var abajo2 = parseInt(top2) + parseInt(alto2) +5;
	document.getElementById("esFondo").style.height = abajo2 + "px";
	
	//Colocar el div que llamo para poder verlo cuando cierra
	//var elLink = "link" + div; 
	var elLink = ij; 
	var cierre = '<a href="#" ';
	cierre+= 'onClick="cerrarVentana(\'' + elLink + '\');"';
	cierre+= 'title="Cerrar">Cerrar&nbsp;&nbsp;|x|&nbsp;&nbsp;</a>';
	document.getElementById('cierraS').innerHTML = cierre;
	document.getElementById('cierraI').innerHTML = cierre;
	
	document.getElementById('esFondo').style.visibility = "visible";
	document.getElementById('esVentana').style.visibility = "visible";
	
}

function cerrarVentana(div){
	//Calcular donde se posiciona el top de la ventana (abajo del div que la llamo)
	/*var top = document.getElementById(div).offsetTop;//alert(top);
	var alto = document.getElementById(div).offsetHeight; //alert(alto)
	var abajo = parseInt(top) + parseInt(alto);
	window.scrollTo(200,1000);*/
//	alert(div);return;
	
	div = parseInt(div)+1;
	document.getElementById(div).focus(); //window.scroll(1000,1000);
	document.getElementById("esFondo").style.visibility = "hidden";
	document.getElementById("esVentana").style.visibility="hidden";
	document.getElementById("esVentana").blur();
	
	//document.formulario.bAceptar.blur();
}
