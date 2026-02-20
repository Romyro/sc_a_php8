// JavaScript Document
day = new Date();
//miVisit = day.getTime();
//-- ARMAR MENU
function armaTopTabs(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=armaTopTabs";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eArmaTopsTabs;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}


function eArmaTopsTabs(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;			
		document.getElementById("toptabs").innerHTML = resp;
		//insertarFecha();	
		//cargaTribunal(trib);
	}
}
	
function armaNavitabs(n){
	//VALORES de n: fallo, doctrina,
	//alert(n);
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=armaNavitabs&pag="+n;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eArmaNavitabs;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}


function eArmaNavitabs(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;			
		//alert(resp);
		document.getElementById("navitabs").innerHTML = resp;
	}
}

function menuIndex(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuIndex";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
	
}


/*function eArmaDiario(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;			
		document.getElementById("sidebar").innerHTML = resp;
	}
}*/

function menuDoctrina(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuDoctrina";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function menuFallos(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuFallos";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function menuEspecial(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuEspecial";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function menuNovedad(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuNovedad";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function eMenu(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;			
		document.getElementById("sidebar").innerHTML = resp;
	}
}

function insertarFecha(){
	var dd=day.getDay()
	var mm=day.getMonth()
	var aa=day.getFullYear();
	var daym=day.getDate()
	if (daym<10)
	daym="0"+daym
	var dayarray=new Array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sabado")
	var montharray=new Array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre")
	var fecha=dayarray[dd]+" "+daym+" de "+montharray[mm]+" de "+aa;
	document.getElementById('fecha').innerHTML = fecha;
	//insertarClock();
	return;
}

function insertarClock(){
	var dayTwo = new Date();
	var hrNow = dayTwo.getHours();
	var mnNow = dayTwo.getMinutes();     
	var scNow = dayTwo.getSeconds();
	var miNow = dayTwo.getTime();
	if (hrNow == 0){
		var hour = 12;
		var ap = " AM";
	}else if(hrNow <= 11){
		var ap = " AM";
		var hour = hrNow;
	}else if(hrNow == 12){
		var ap = " PM";
		var hour = 12;
	}else if (hrNow >= 13){
		var hour = (hrNow - 12);
		var ap = " PM";
	}
	
	if (hrNow >= 13){hour = hrNow - 12;}
	if (mnNow <= 9){min = "0" + mnNow;}
	else(min = mnNow)
	if (scNow <= 9){secs = "0" + scNow;} 
	else{secs = scNow;}
	var time = hour + ":" + min + ":" + secs + ap;
	//document.form.button.value = time;
	document.getElementById('reloj').innerHTML = time;
//	self.status = time;
	setTimeout('insertarClock()', 1000);
	return;
}
