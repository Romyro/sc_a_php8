// JavaScript Document
function navega(){
	var m = document.getElementById('mostrar').value;
	m=parseInt(m);
	var t = document.getElementById('total').value;
	t=parseInt(t);
	var d = document.getElementById('desde').value; 
	d=parseInt(d);
	var e = document.getElementById('encontrados').value;	
	//var d = 0; //desde
	//d = d + parseInt(e);
	//Calcular Vistas
	var v = 0; var vc = 0; var vi = 0; //v= vistas, vc=vistas completas, vi=vistas incompletas
	var mo = 0; //módulo
	vc = t/m; vc = parseInt(vc);
	mo = t%m;
	if(mo==0){vi=0;}
	else{vi=1;}
	v = vc + vi;
	document.getElementById('esRespuesta').style.display = "block";
	document.getElementById('esRespuesta').style.visibility = "visible";
	//Calcular upi,última posición de inicio, upi= total - módulo;
	var upi = t-mo;
	if(upi==t){upi=t-m;}
	if(t==0){ocultaNavega();}
	if(t > 0){
		if(t < m){ocultaNavega();}
		if(t==m){ocultaNavega();}
		if(t > m){
			if(v<1){ocultaNavega();}
			if(v==1){ocultaNavega();}
			if(v>1){
				//ve('bAnt','s','i');	ve('bSig','s','i'); ve('bPri','s','i');	ve('bUlt','s','i');
				ve("bAnt","s","i");	ve("bSig","s","i"); ve("bPri","s","i");	ve("bUlt","s","i");
				if(d==0){
					habil('bPri','n');
					habil('bAnt','n');	
					habil('bSig','s');
					habil('bUlt','s');
				}
				if(d==upi){					
					habil('bPri','s');
					habil('bAnt','s');	
					habil('bSig','n');
					habil('bUlt','n');
				}
				if(d>0 && d<upi){
					habil('bPri','s');
					habil('bAnt','s');	
					habil('bSig','s');
					habil('bUlt','s');
				}
			}//(v>1)
		}
	}else{//(t > 0)
	}//(t > 0)
}

function ocultaNavega(){
	ve('bPri','n','0');//ti="b"; display div b= block; i=inline;
	ve('bAnt','n','0');
	ve('bSig','n','0');
	ve('bUlt','n','0');
	return;
}

function muestraNavega(){
	ve('bPri','s','i');//ti="b"; display div b= block; i=inline;
	ve('bAnt','s','i');
	ve('bSig','s','i');
	ve('bUlt','s','i');
	return;
}

function irPri(){
	document.getElementById('desde').value = "0";
	consultar();
}

function irAnt(){
	var desde = document.getElementById('desde').value;
	var mostrar = document.getElementById('mostrar').value;
	desde = parseInt(desde);
	desde = desde - mostrar;
	document.getElementById('desde').value = desde;
	consultar();
}

function irSig(){
	var d = document.getElementById('desde').value; //alert("d "+ d);
	var m = document.getElementById('mostrar').value;
	m = parseInt(m);
	d = parseInt(d);
	d = d + m;
	document.getElementById('desde').value = d;
	//alert("d-desde: "+d+"\nm-mostrar: "+m+"\n");
	consultar();
}

function irUlt(){
	var t = document.getElementById('total').value; //alert("total: "+t);
	t = parseInt(t);
	var m = document.getElementById('mostrar').value; //alert("mostrar: "+m);
	m = parseInt(m);
	var mo = t%m; //módulo	
	//Calcular upi,última posición de inicio, upi= total - módulo;
	var upi = t-mo; //alert("upi: "+upi);
	if(upi==t){upi=t-m;}	
	document.getElementById('desde').value = upi; 	//alert("desde: "+d);
	consultar();
}

function habil(nombre,h){
	var valor = true;
	if(h=="s"){valor = false;}
	else{valor=true;}
	document.getElementById(nombre).disabled = valor;
	return;
}

function ve(nombre,v,ti){//ti="b"; display div b= block; i=inline;
	var objeto = document.getElementById(nombre);
	var dis=""; var vis=""; 
	switch(v){
		case "s": 
			if(ti=="b"){dis="block";}
			if(ti=="i"){dis="inline";}
			//if(ti=="tt"){dis="inherit";}
			vis="visible"; 
		break;
		case "n": dis="none"; vis="hidden"; break;
	}
	objeto.style.display = dis;
	objeto.style.visibility = vis;
	return;
}

function resetea(){
	 document.getElementById('desde').value = "0";
	 document.getElementById('total').value = "0";
	 document.getElementById('encontrados').value = "0";
	 document.getElementById('esCantidad').innerHTML = "";
	 document.getElementById('esRespuesta').innerHTML = "";
	 ve('botNavega','n','0');
}