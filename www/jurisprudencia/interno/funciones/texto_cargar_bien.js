//--CREAR INSTANCIA AJAX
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

function borrarFallo(bd){
	document.getElementById('tExpediente').value = "";
	document.getElementById('tFecha').value = "";
	document.getElementById('bBusFallo').style.visibility = "visible";	
	document.getElementById('esFallo').innerHTML = ""
	document.getElementById('tExpediente').focus();
}
/*
function cambiarLibro(){
	var libro = document.getElementById('sFallo').value;
	var ubica;	
	switch(libro){
		case "0": ubica = "";			
		break;
		case "1": ubica = "Libro de Autos";
		break;
		case "2": ubica = "Libro de Sentencias";
		break;
		case "3": ubica = "Libro de Sentencias";
		break;
		case "4": ubica = "Libro de Sentencias";
		break;			
	}	
	document.getElementById('lLibre').innerHTML= ubica;
	//return;
}
*/
function validarFallo(bd){
	var patronNumero =/^(0|[1-9][0-9]*)$/;
	var tExpediente = document.getElementById('tExpediente').value;
	var tFecha = document.getElementById('tFecha').value;	
	if(tExpediente==""){
		alert("ERROR: Ingresar Expediente.\n");
		document.getElementById('tExpediente').focus();
		return;		 
	}else{
		var esNumero = patronNumero.test(tExpediente);	
		if(tExpediente !="" && esNumero==false){
			alert("ERROR: Expediente Es Un Número Sin Puntos.\n");
			document.getElementById('tExpediente').focus();
			return;
		}
		if(tFecha==""){
			alert("ERROR: Ingresar La Fecha.\n");
			document.getElementById('tFecha').focus();
			return;		
		}else{
			XMLHttp = crearInstancia();
			if(XMLHttp){
				var parametros = "expediente="+ tExpediente + "&fecha=" + tFecha;
				XMLHttp.onreadystatechange=eDatosFallo;
				url = "../funciones/phpfallo_sc.php";
				XMLHttp.open('POST', url, true);
				XMLHttp.send(parametros);		
			}else{alert("No se pudo crear la instancia");}			
		}		
	}	
}

function eDatosFallo() {
    if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}

	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;
		//alert("resp: "+ resp);		
		//var respuesta="";
		//$id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$libro."@".$fojas."@".$existefallo;
		
		var re = resp.split("@");
		var id = re[0];				
		var fallo = re[1];
		var fecha = re[2];
		var expediente = re[3];
		var actor = re[4];
		var demandado = re[5];
		var objeto = re[6];
		var magistrados = re[7];
		var libro = re[8];
		var fojas= re[9];
		var existefallo= re[10];
		var f_completo = re[11];
		
		if(id!="0"){
			var resultado;
			resultado = "<br><strong>Expte.: </strong>" + expediente ;
			resultado = resultado + " - " + actor;
			if(demandado!=""){resultado = resultado + " " + demandado;}
			if(objeto!=""){resultado = resultado + " " + objeto;}
			resultado = resultado + "<br><strong>Magistrados: </strong> " + magistrados;
			resultado = resultado + "<br><strong>Ubicación: </strong> L" +libro + "-" + fojas;
			//document.getElementById('esFallo').innerHTML = resultado;
			if(existefallo!="n" && existefallo!=""){
				alert("El Fallo Ya Ha Sido Cargado.\n");
				resultado = resultado + "<div align='right'><a href='javascript:verFallo(" + id +",\"sc\")' style='text-decoration:underline;font-weight:bold;'>Fallo Completo</a>&nbsp;&nbsp;</div><br><hr>";
				document.getElementById('esFallo').innerHTML = resultado;
				document.getElementById('bBusFallo').style.visibility = "hidden";				
				document.getElementById('hId').value=id;
				return;
			}
		}else{
			document.getElementById('esFallo').innerHTML = "";
			alert("No Existen Coincidencias.\n");			
			document.getElementById('hId').value="";
			document.getElementById('tExpediente').focus();
			return;			
		}		
	}
}

function verFallo(id, baseDatos){
	//window.open(URL,nombre_de_la_ventana,forma_de_la_ventana) 
	var URL = "../rte/verFallo.php?id="+ id +"&base="+baseDatos;
	var ventana = "verFallo"; //nombre_de_la_ventana
	var ancho = screen.width;	//Width
	var alto = screen.height;   //Height
	var arriba = 0;             //Top
	var izq = 0;                //Left  
	var barras = "yes"; //Scrollbars "NO" "YES"
	var ajuste = "yes"; //Resizable. Puede o no modificar el tamaño de la ventana. 
	var directorios = "yes" //Directories 
	var ubicacion = "yes" //Location (barra direcciones)
	var menu = "yes" //Menubar(barra de menús)
	var estado = "yes" //Status(barra de estado)
	var titulo = "yes" //Titlebar(barra del título)
	var herramientas = "yes" //Toolbar(barra de herramientas)
	var forma = "width="+ancho;
	forma = forma + "height="+alto;
	forma = forma + ",top="+arriba;
	forma = forma + ",left="+izq;
	forma = forma + ",scrollbars="+barras;
	forma = forma + ",resizable="+ajuste;
	forma = forma + ",directories="+directorios;
	forma = forma + ",location="+ubicacion;
	forma = forma + ",menubar="+menu;
	forma = forma + ",status="+estado;
	forma = forma + ",titlebar="+titulo;
	forma = forma + ",toolbar="+herramientas;	
	ventanaFallo = window.open(URL, ventana, forma);
}