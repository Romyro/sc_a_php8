//--CREAR INSTANCIA AJAX

var patronNumero =/^(0|[1-9][0-9]*)$/;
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

function nombreTribunal(id){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaTribunal.php?id="+id+"&funcion=busTribunal";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eNombreTribunal;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eNombreTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		alert("nombre tribunal: "+resp);		
//		$tribunal."@".$instancia."@".$sala."@".$circunscripcion;
		var re = resp.split("@");
		var tTribunal = re[0];
		var hInstancia = re[1];
		var hSala = re[2];
		var hCircunscripcion = re[3];
		var hBd = re[4];
		document.getElementById('tTribunal').value = tTribunal;
		document.getElementById('hInstancia').value = hInstancia;
		document.getElementById('hSala').value = hSala;		
		document.getElementById('hCircunscripcion').value = hCircunscripcion;
		document.getElementById('hBd').value = hBd.toUpperCase();
		//Arma el select para el tipo de resolución, según sea de Corte o no
		if(hSala==0){
			var sTipo;
			sTipo = "<select name='sTipo' id='sTipo' class='seleccion' onchange='tipoLibro()'>";
			sTipo = sTipo + "<option value='0' selected='selected'>Seleccionar</option>";
			sTipo = sTipo + "<option value='A'>Auto</option>";
			sTipo = sTipo + "<option value='S'>Sentencia</option>";
			sTipo = sTipo + "</select>";			
		}else{
			var sTipo;
			sTipo = "<select name='sTipo' id='sTipo' class='seleccion' onchange='tipoLibro()'>";
			sTipo = sTipo + "<option value='0' selected='selected'>Seleccionar</option>";
			sTipo = sTipo + "<option value='A'>Auto</option>";
			sTipo = sTipo + "<option value='S'>Sentencia</option>";
			sTipo = sTipo + "<option value='P'>Plenario</option>";
			sTipo = sTipo + "<option value='CP'>Corte en Pleno</option>";
			sTipo = sTipo + "</select>";			
		}
		document.getElementById('tdTipo').innerHTML = sTipo;		
		//---
	}
	return;
}

function tipoLibro(){
	var tipo = document.getElementById('sTipo').value;
	//alert(tipo);
	if(tipo=="0"){
		document.getElementById('lLibro').innerHTML ="";
		document.getElementById('tLibro').focus();
	}else{		
		if(tipo=="A" || tipo=="1"){document.getElementById('lLibro').innerHTML ="Libro de Autos:";}
		else{document.getElementById('lLibro').innerHTML ="Libro de Sentencias:";}
	}	
	return;
}

function validarFallo(accion){
	alert(accion);
	var bd = document.getElementById('hBd').value;
	var fecha = document.getElementById('tFecha').value;
	var expediente = document.getElementById('tExpediente').value;
	var actor = document.getElementById('tActor').value; //campo obligatorio
	if(actor==""){
		alert("ERROR: Ingresar Actor.\n");
		document.getElementById('tActor').focus();
		return;
	}else{
		actor = actor.toUpperCase();
		var demandado = document.getElementById('tDemandado').value;
		if(demandado!=""){demandado = demandado.toUpperCase();}
		var objeto = document.getElementById('tObjeto').value;
		if(objeto!=""){objeto=objeto.toUpperCase();}
		var magistrados = document.getElementById('tMagistrados').value; //campo obligatorio
		if(magistrados==""){
			alert("ERROR: Ingresar Magistrados.\n");
			document.getElementById('tMagistrados').focus();
			return;			
		}else{
			magistrados = magistrados.toUpperCase();
			var instancia = document.getElementById('hInstancia').value;
			var sala = document.getElementById('hSala').value;
			var circunscripcion = document.getElementById('hCircunscripcion').value;
			var tipo = document.getElementById('sTipo').value; //obligatorio
			if(tipo=='0'){
				alert("ERROR: Seleccionar \nTipo de Resolución.\n");
				document.getElementById('sTipo').focus();
				return;						
			}else{
				var libro = document.getElementById('tLibro').value; //obligatorio
				if(libro==""){					
					alert("ERROR: Ingresar Libro.\n");
					document.getElementById('tLibro').focus();
					return;			
				}else{
					//Validar que sea un Número
					var esNumero = patronNumero.test(libro);
					if(esNumero==false){
						alert("ERROR: \nLibro Es Un Número \nSin Puntos Ni Espacios.\n");
						document.getElementById('tLibro').focus();
						return;
					}else{
						var fojas = document.getElementById('tFojas').value; //obligatorio						
						if(fojas==""){
							alert("ERROR: Ingresar Fojas.\n");
							document.getElementById('tFojas').focus();
							return;
						}else{
							//Validar que sea un Número
							var esNumero = patronNumero.test(fojas);
							if(esNumero==false){
								alert("ERROR: \nFojas Es Un Número \nSin Puntos Ni Espacios.\n");
								document.getElementById('tFojas').focus();
								return;
							}else{//todos los datos están bien
								XMLHttp = crearInstancia();	
								if(XMLHttp){
									var parametros = "bd=" + bd;		
									parametros = parametros + "&fecha=" + fecha;
									parametros = parametros + "&expediente=" + expediente;
									parametros = parametros + "&actor=" + actor;
									parametros = parametros + "&demandado=" + demandado;
									parametros = parametros + "&objeto=" + objeto;
									parametros = parametros + "&magistrados=" + magistrados;
									parametros = parametros + "&instancia=" + instancia;
									parametros = parametros + "&sala=" + sala;
									parametros = parametros + "&circunscripcion=" + circunscripcion;
									parametros = parametros + "&tipo=" + tipo;
									parametros = parametros + "&libro=" + libro;
									parametros = parametros + "&fojas=" + fojas;									
									//XMLHttp.onreadystatechange=eGrabaFallo;
									if(accion=='agregar'){
										url = "funciones/grabaFallo.php";
										XMLHttp.onreadystatechange=eGrabaFallo;
										}
									if(accion=='modificar'){
										var id_fallo = document.getElementById('hId').value;
										parametros = parametros + "&id_fallo=" + id_fallo;
										//parametros = parametros + "&modifica=modificar";
										url = "funciones/modificaFallo.php";
										XMLHttp.onreadystatechange=eModificaFallo;
									}
									XMLHttp.open('POST', url, true);
									XMLHttp.send(parametros);					
								}
							}
						}
					}		
				}
			}			
		}
	}	
}

function eGrabaFallo(){
	if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		var resp="";
		resp = XMLHttp.responseText;
		alert("RESP:\n"+resp);
		
		var re = resp.split("@");
		var id = re[0];		
		id= id.replace(/\n/g, "");
		var mensaje = re[1];
		mensaje= mensaje.replace(/\n/g, "");
		if(id!=0){
			alert("Mensaje: "+mensaje);
			document.getElementById('hId').value = id;
			//alert(id);
			document.getElementById('fDatos').submit();
		}else{alert("mensaje: "+mensaje)};				
	}
}

function eModificaFallo(){
	if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		var resp="";
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("RESP:\n"+resp);
		//alert(resp);
		if(resp==""){
			alert("MODIFICACIÓN EXITOSA.\n");
			window.document.form.action="falloExiste.php";
			window.document.form.submit();
			/*var hId =""; 
			var hBd ="";
			hId=document.getElementById('hId').value;
			hBd=document.getElementById('hBd').value;
			if(hId!="" && hBd!=""){
				var ruta = "?hId=" + hId + "&hBd=" + hBd;
			*/
				//window.document.form.action="falloExiste.php"; //+ ruta;
			//}else{
			//	window.document.form.action="indice.php";
			//}
			//window.document.form.submit();
		}else{
			alert(resp);
		}
	}
}

function elFallo(id,bd){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaFallo.php?id="+id+"&bd="+bd+"&funcion=busFallo";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eNombreTribunal;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eNombreTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		//alert(re);	
		var re = re.split("@");
		var id = re[0];
		var fallo = re[1];		
		var fecha = re[2];		
		var expediente = re[3];	
		var actor = re[4];
		var demandado = re[5];
		var objeto = re[6];
		var caratula = expediente + " - " + actor;
		if(demandado!=""){caratula = caratula + "  " + demandado;}
		if(objeto!=""){caratula = caratula + "  " + objeto;}
		var magistrados = re[7];
		var tribunal = re[8];		
		var tipo = re[9];	
		var libro = re[10];
		var fojas = re[11];
		if(libro!="A000" && libro!="S000"){
			var ubicacion = libro + "-" +fojas;
		}else{
			var ubicacion = "&nbsp;No Informada por el Tribunal de Origen.&nbsp;";		
		}
		var otros;
		otros = tipo;
		otros = otros + "&nbsp;&nbsp;" + ubicacion;
		var otros = otros + "&nbsp;&nbsp;<span class='gris'>Id:&nbsp;</span>"+ id;
		otros = otros + "&nbsp;&nbsp;<span class='gris'>Fallo:&nbsp;</span>"+ fallo;
		var final;
		inicio = '<p class="dato">';
		cuerpo = '<label>' + caratula + '</label><br>';
		cuerpo+= '<label class="gris">Fecha</label>' + fecha + '<br>';
		cuerpo+= '<label class="gris">Tribunal</label>' + tribunal + '<br>';
		cuerpo+= '<label class="gris">Ubicación</label>' + ubicacion + '<br>';		
		fin = '</p><hr>';
		cuerpo = inicio + cuerpo + fin;
		document.getElementById('elFallo').innerHTML = cuerpo;
		listarMaterias();		
	}
}
	

