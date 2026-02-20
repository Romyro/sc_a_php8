window.onload = function(){		
	MasI.sort();
	
	for(i=0; i<MasI.length; i++){
		var option = document.createElement("option");
		option.text = MasI[i];
		option.value = MasI[i];
		$('sMas').add(option); 
	}
	$('sMas').value = '0';

	esMenuD(); 
	$('menuD').style.display = "block";
	var accion = "";
	limpiaE();
	buscar("info","","","","","");	//ejemplares.js	
	$('inventario').disabled = true;
	$('busInv').style.display = "none";
	$('esEjemplar').style.display = "none";
	$('esIndice').style.display = "none";
	$('IniFin').style.display = "none";
	
	$('bus_inventario').onkeypress = soloNumeros;
	$('bus_inventario').onkeyup = function(event){
		var evento = window.event || event; 
		var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
		var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
		var te = String.fromCharCode(tecla); //alert(te); //return;
		if(tecla==13){armaBusI();}
	}
	
	$('in_titulo').onkeyup = maxiLargo;
	$('in_titulo').onfocus = maxiLargo;
	$('in_titulo').onblur = maxiLargo;
	
	var sTipo = "";
	
	$('editorial').onkeypress = soloLetras;
	$('editorial').onkeyup = function(){
		if($('ManejaAutor')){cancelaAutor();} //autores.js
		$('sEditorial').innerHTML = "";
		var e = $('editorial').value.trim();
		var le = e.length; 
		if(le>0){buscaEditorial("listar",e); }	
		else{$('listaEditoriales').innerHTML = ""; }
	}
	
	$('autor').onkeypress = soloLetras;
	$('autor').onkeyup = function(){		
		if($('ManejaEditorial')){cancelaEditorial();} //editoriales.js
		var a = $('autor').value;
		var la = a.length; 
		if(la>0){
			$('autor').value = a;
			buscarA(a,"listarA","autor");	//autores.js
		}else{borraHijos($('listaAutor')); }
	}
	
	/*$('coordinador').onkeypress = soloLetras;
	$('coordinador').onkeyup = function(){
		if($('ManejaEditorial')){cancelaEditorial();} //editoriales.js
		var a = $('coordinador').value;
		var la = a.length; 
		if(la>0){
			$('coordinador').value = a;
			buscarA(a,"listarA","coordinador");	//autores.js
		}else{borraHijos($('listaAutorC')); }
	}*/
	$('director').onkeypress = soloLetras;
	$('director').onkeyup = function(){
		if($('ManejaEditorial')){cancelaEditorial();} //editoriales.js
		var a = $('director').value;
		var la = a.length; 
		if(la>0){
			$('director').value = a;
			buscarA(a,"listarA","director");	//autores.js
		}else{borraHijos($('listaAutorD')); }
	}
	
	
	$('in_autor').onkeypress = soloLetras;
	$('in_autor').onkeyup = function(){		
		//if($('ManejaEditorial')){cancelaEditorial();} //editoriales.js
		var a = $('in_autor').value;
		var la = a.length; 
		if(la>0){
			$('in_autor').value = a;
			buscarA(a,"listarA","indice");	//autores.js
		}else{borraHijos($('listaAutorI')); }
	}	
	
//	var s = "aáéíóúe";
//var s = "—";
	//alert(UTF8.encode("'+s+'"));
	//document.write(
  //  ('UTF8.encode("' + s + '") = ').bold(), UTF8.encode(s), "<br />",
   // ('UTF8.decode(UTF8.encode("' + s + '"))) = ').bold(), UTF8.decode(UTF8.encode(s))
//);
}

function eligeMes(){
	var idR = $('sRevistas').value;	
	var mes = $('mes').value; //alert(mes); return;
	if(mes==13){
		if(idR==1){$('tor').innerHTML = "Tomo"; }
		
		$('IniFin').style.display = "none";
		$('esIsPa').style.display = "block";			
	}
	else{
		$('tor').innerHTML = "Revista"; 		
		$('IniFin').style.display = "block";
		$('esIsPa').style.display = "none";			
		
		
	}
	$('tomo').disabled = false; 
	
}




function cancelaE(){
	//alert(accion);	
	if(accion=="modificaE"){SabmI('gestion'); }
	if(accion=="gestion" || accion=="altaE"){
		$('esEjemplar').style.display="none";
		limpiaE();
		limpiaI();
		borraHijos($('esRespuesta'));		
		$('bus_inventario').value = "";	
		$('busInv').style.display="none";					
	}	
}

/*function limpiaDatos(){
	var inventario = $('inventario').value;
	limpiaE();
	$('inventario').value = inventario;
}*/

function Sabm(a){
	accion=a;
	limpiaE();
	limpiaI();
	if(accion=="altaE"){
		$('sub2').className = "";
		//$('sub3').className = "";
		$('sub1').className = "active";		
		$('busInv').style.display = "none";
		$('bus_inventario').value = "";
		borraHijos($('esRespuesta'));
		$('esEjemplar').style.display = "block";
		$('sonDatos').style.display = "none";		
	}
	if(accion=="gestion"){	
		$('sub1').className = "";
		$('sub2').className = "active";
	//	$('sub3').className = "";	
	}
	/*if(accion=="modificaE"){	
		$('sub1').className = "";
		$('sub2').className = "";	
		$('sub3').className = "active";
	}*/
}


function veTipo(){	
	var sTipo = $('sTipo').value; //alert(tipo); return;
	if(accion=="altaE"){
		limpiaE();
		$('sTipo').value = sTipo;
	}//var tipo = $('sTipo').value; alert(tipo); return;
	
	var boton = $('abmE');		
	$('sonDatos').style.display = "block";			
	
	if(sTipo=="Libro"){		
		$('IniFin').style.display = "none";
		$('esIsPa').style.display = "block";			
		$('esCol').style.display = 'none';
		$('esCol').style.display = 'none';
		$('esDir').style.display = "block";
		$('liautorD').style.display = "block";
		//$('esCoor').style.display = "block";
		//$('liautorC').style.display = "block";
		$('esAut').style.display = "block";
		$('liautor').style.display = "block";
		$('esTem').style.display = "block";
		$('editorial').disabled = false;
		$('titulo').disabled = false;
		$('tema').disabled = false;
		$('autor').disabled = false;
		$('director').disabled = false;
		//$('coordinador').disabled = false;
		$('aaaa').disabled = false;
		$('mes').disabled = true;
		$('ubica').disabled = false;
		$('tomo').disabled = false;		
		$('tor').innerHTML = "Tomo";		
		boton.value = "Grabar Libro";			
		$('editorial').focus();		
	}//sTipo=="Libro"
	
	if(sTipo=="Revista"){
		$('esCol').style.display = 'block';		
		$('titulo').disabled = true;
		$('editorial').disabled = true;
		$('esTem').style.display = "none";
		$('mes').disabled = true;
		$('tomo').disabled = true;
		$('autor').disabled = true;	
		
		$('esDir').style.display = "none";
		$('liautorD').style.display = "none";
		//$('esCoor').style.display = "none";
		//$('liautorC').style.display = "none";
		$('esAut').style.display = "none";
		$('liautor').style.display = "none";
		$('busInv').style.display = "none";
		boton.value = "Grabar Revista";			
	}//sTipo=="Revista"
	eval('boton.onclick= function(){validaE(idE,sTipo)}'); 	
	
	if(accion=="altaE"){
			buscar("info","","","","","");	//ejemplares.js	
		var ultimo = $('infoInv').innerHTML; 
		if(isNaN(ultimo) == true){
			alert("Error en inventario"); return;		
		}else{$('inventario').value = Number(ultimo) + 1; }
	}
}


function limpiaE(){
	var i=0;
	var inputs = document.getElementsByTagName("input");
	var longI = inputs.length; 
	for(i=0;i<longI;i++){
		var ele = inputs[i];
		var ide = ele.id;// alert(ide)
		if(ide && ide!=""){
			var tipo = document.getElementById(ide).type;
			if(tipo=="text"){document.getElementById(ide).value = ""; }			
		}		
	}	
	//var selects = document.getElementsByTagName("select-one");
	var selects = document.getElementsByTagName("select");
	var longS = selects.length;
	for(i=0;i<longS;i++){
		var ele = selects[i];
		var id = ele.id;
		if(id && id!=""){$(id).value = "0"; }
	}
	
	var areas = document.getElementsByTagName("textarea");
	var longA = areas.length;
	for(i=0;i<longA;i++){
		var ele = areas[i];
		var id = ele.id;
		if(id && id!=""){$(id).value = ""; }
	}
	
	borraHijos($('sEditorial'));
	borraHijos($('listaAutorD'));
	//borraHijos($('listaAutorC'));
	borraHijos($('listaAutor'));
	borraHijos($('sAutorD'));
	borraHijos($('sAutor'));
	borraHijos($('listaAutorI'));
	esAaa();
	return;
}

function esColeccion(){
	var idR = $('sRevistas').value; //alert(idR);
	esAaa();	
	$('esDir').style.display = "none";
	$('liautorD').style.display = "none";
	//$('esCoor').style.display = "none";
	//$('liautorC').style.display = "none";
	$('esAut').style.display = "none";
	$('liautor').style.display = "none";
	if(idR==15){
		$('esAut').style.display = "block";
		$('liautor').style.display = "block";
	}
	
	if(idR==11){	
		//$('esCoor').style.display = "block";
		//$('liautorC').style.display = "block";
	}
	
	if(idR==18){
		$('mes').disabled = false;
	}
		
	if(idR=="otra"){		
		
		$('esDir').style.display = "block";
		$('liautorD').style.display = "block";
		//$('esCoor').style.display = "block";
		//$('liautorC').style.display = "block";
		$('esAut').style.display = "block";
		$('liautor').style.display = "block";
		$('esTem').style.display = "block";
		$('editorial').value = ""; 
		$('editorial').disabled = false;
		$('titulo').value = ""; 
		$('titulo').disabled = false;
		$('autor').value = ""; 
		$('autor').disabled = false;
		$('mes').disabled = false;
		$('tomo').disabled = false;
		$('editorial').focus();
		return;
	}//otra
	
	$('esTem').style.display = "none";
	$('mes').disabled = true;
	$('tomo').disabled = true;
	$('autor').disabled = true;
	
	var texto = $('sRevistas').options[$('sRevistas').selectedIndex].text;
   	var t = texto.split(" | ");
	$('titulo').value = t[0]; 
	$('editorial').value = t[1];
	if(idR==1){
		$('mes').disabled = false; 
		//$('esMas').style.display = "block";
		//$('tor').innerHTML = "Tomo";
		//$('tomo').disabled = false; 
	}else{$('tor').innerHTML = "Revista"; }
	
	if(idR==3 || idR==5 || idR==7 || idR==8 || idR==9 || idR==11 || idR==16 || idR==17){
		$('tomo').disabled = false; 
		$('mes').disabled = false; 
	}	

	if(idR==2 || idR==6 || idR==10 || idR==14 || idR==15 || idR==21){$('mes').disabled = false; }
	
	if(idR==1 || idR==2 || idR==10 || idR==16 || idR==17){
	 var option = document.createElement("OPTION");  
	 option.value = 13;
	 if(idR==1 || idR==2){option.text = "Tomo"; }
	 if(idR==10){option.text = "Anuario"; }
	 if(idR==16 || idR==17){option.text = "Repertorio";}
	 $('mes').appendChild(option);     
	}
	if((idR==3 || idR==11 || idR==14 || idR==15)){$('esTem').style.display = "block"; } 
	else{$('esTem').style.display = "none";  }
	
	if(idR==15){		
		$('autor').value = ""; 
		$('autor').disabled = false;
	}
	
	if(idR==16){
	}
	
}


function validaE(idE,tipo){//alert(idE + " " + tipo); return;
	//var idE="";
	var revista="";
	var idR="";

	borraHijos($('listaAutor'));
	borraHijos($('listaEditorial'));
//idE,inventario,tipo,tomo,revista,mes,titulo,tema,autor,ubica,editorial,aaaa,paginas,isbn,observaciones,idR
	if(tipo==""){alert('\nERROR: variable "tipo" vacia.\nfuncion: validaE.\n'); return;	}
	var inventario = $('inventario').value;
	if(inventario==""){alert('\nERROR: variable "inventario" vacia.\nfuncion: validaE.\n'); return;	}
	var titulo = $('titulo').value.trim().signos().toUpperCase();	
	$('titulo').value = titulo;
	var tema = $('tema').value.trim().signos();
	$('tema').value = tema;
	var aaaa = $('aaaa').value;
	if(aaaa==""){
		alert('\nSeleccionar Mes.\n');
		$('aaaa').focus(); return;
	}
	var mes = $('mes').value; //alert(mes);
	var ubica = $('ubica').value.trim(); //alert(ubica);
	$('ubica').value = ubica;
	var tomo = $('tomo').value.trim();
	$('tomo').value = tomo;
	var isbn = $('isbn').value.trim();
	$('isbn').value = isbn;
	var paginas = $('paginas').value.trim();
	$('paginas').value = paginas;
	var pini = $('pini').value.trim();
	$('pini').value = pini;	
	var pfin = $('pfin').value.trim();
	$('pfin').value = pfin;
	
	
	var observaciones = $('observaciones').value.trim().signos();
	$('observaciones').value = observaciones;
	var autor = "";
	var director = leerAutores("sAutorD");
	if(director!=""){autor = director; }
	/*var coordinador = leerAutores("sAutorC");
	if(coordinador!=""){
		if(autor==""){autor = coordinador; }
		else{autor+= " - " + coordinador; }
	}*/
	var autores = leerAutores("sAutor");
	if(autores!=""){
		if(autor==""){autor = autores; }
		else{autor+= " - " + autores; }
	}
		
	if(tipo=="Libro"){
		if(titulo==""){
			alert('\nIngresar Título.\n');
			$('titulo').focus(); return;
		}
		var editorial = $('sEditorial').innerHTML;	
		if(editorial==""){
			alert("\nSeleccionar Editorial.\n");
			$('editorial').focus(); return;
		}
		if(titulo==""){
			alert("\nIngresar Titulo.\n");
			$('titulo').focus(); return;
		}
		if(autor==""){
			alert("\nIngresar Autor.\n");
			$('autor').focus(); return;
		}
		/*if(paginas==""){			
			alert("\nIngresar Páginas.\n");
			$('paginas').focus(); return;
		}*/
	}//tipo=="Libro"
	
	
	if(tipo=="Revista"){
		
		var editorial = $('editorial').value;
		if(editorial==""){			
			editorial = $('sEditorial').innerHTML;	
			if(editorial==""){
				alert("\nSeleccionar Editorial.'n"); 
				return;
			}
		}
		
		idR = $('sRevistas').value; //alert(idR); //return;
		
		if(idR<1){
			alert('\nSeleccionar Colección.\n');
			$('sRevistas').focus(); return;
		}
		
		if(idR=="otra"){
			if(titulo==""){
				alert('\nIngresar Título.\n');
				$('titulo').focus(); return;
			}				
		}
		
		if(idR==1){		
			tomo = tomo.toUpperCase();
			$('tomo').value = tomo;
			
			if($('mes').value==13){
				if(tomo!="A" && tomo!="B" ){
					alert("\nTomo debe ser \'A\' o \'B\'\n");
					$('tomo').focus(); return;			
				}
				
			}else{//($('mes').value==13)
				revista = aaaa + ' - ' + tomo;
			}
		} 
		
		
		if((idR>1 && idR<18)||idR==21){		
			if(mes=="0"){
				alert("\Seleccionar Mes.\n"); 
				$('mes').focus(); return; 
			}		
		}
						
		if(idR==3 || idR==5 || idR==7 || idR==8 || idR==9 || idR==11){
			if(isNaN(tomo)==true || tomo==""){
				alert("\nIngresar número de Revista. \n");
				$('tomo').focus(); return;									
			}
		}	
				
		if(idR==3){revista = tomo;}
		
		if((idR==5 || idR==7 || idR==8 || idR==9 || idR==11) && mes!="0"){			
			
			var m = parseInt(mes); //alert(m); return;
			var nm = Meses[m-1]; //alert(nm); return;
			revista = tomo + ' - ' + nm;
		}
		if((idR==6 || idR==21) && mes!="0"){
			var m = parseInt(mes); //alert(m); return;
			var nm = Meses[m-1]; //alert(nm); return;
			tomo = nm.slice(0,3);			
			revista = nm;
		}//(idR==6)
		
		if((idR==2 || idR==10 || idR==14 || idR==15) && mes!="0"){
			var m = parseInt(mes); 
			var nm = Meses[m-1];
			if(m==13){tomo="Anuario"; }
			else{
				tomo=m;
				if(idR==2){revista = tomo + " - " + nm; }
				if(idR==10){revista = tomo + " - " + nm; }
				if(idR==14){revista = tomo; }
				if(idR==15){revista = ""; }
			}
		}
		
		if((idR==16 || idR==17) && mes!="0"){
			if(tomo==""){
				alert("\nIngresar número de Revista. \n");
				$('tomo').focus(); return; 
			}else{
				if(mes==13){					
					revista = "Revistas: " + tomo;
					tomo = "Repertorio";
				}else{revista = tomo + ' | Mes: ' + mes; }			
			}			
		}
		
		if(idR==3 || idR==11 || idR==14 || idR==15 ){
			if(tema.trim()==""){
				alert("\nIngresar Tema.\n"); 
				$('tema').focus(); return;				
			}
		}
	}//(tipo=="Revista")
	abmE(idE,inventario,tipo,tomo,revista,mes,titulo,tema,autor,ubica,editorial,aaaa,paginas,isbn,observaciones,idR,pini,pfin);
}

function eliminaE(idE){
	if(idE=="0" || idE==""){alert('\nERROR: variable "idE" vacia.\nfuncion: editaE.\n'); return; }
	var msg = confirm("Eliminará el ejemplar y sus temas asociados..");	
	if(msg==false){alert("\nNOOOOOO...!\n"); }
	else{//alert(accion);	
		accion="eliminaE";
	}//(msg==false)
}

function editaE(idE){	
	$('bus_inventario').value = "";
	$('busInv').style.display = "none";
	if(idE=="0" || idE==""){alert('\nERROR: variable "idE" vacia.\nfuncion: editaE.\n'); return; }
	accion = "editaE";
	abmE(idE,"","","","","","","","","","","","","","","","","");
}



function abmE(idE,inventario,tipo,tomo,revista,mes,titulo,tema,autor,ubica,editorial,aaaa,paginas,isbn,observaciones,idR,pini,pfin){
	var parametros = "funcion=abmE";
	parametros+= "&accion=" + accion; 
	parametros+= "&idE=" + idE; 
	parametros+= "&idR=" + idR;
	parametros+= "&inventario=" + inventario;
	parametros+= "&tipo=" + encodeURIComponent(tipo);
	parametros+= "&tomo=" + encodeURIComponent(tomo);
	parametros+= "&revista=" + encodeURIComponent(revista);
	parametros+= "&mes=" + mes;
	parametros+= "&titulo=" + encodeURIComponent(titulo);
	parametros+= "&tema=" + encodeURIComponent(tema);
	parametros+= "&autor=" + encodeURIComponent(autor);
	parametros+= "&ubica=" + ubica;
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&aaaa=" + aaaa;
	parametros+= "&paginas=" + encodeURIComponent(paginas);
	parametros+= "&isbn=" + encodeURIComponent(isbn);
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);
	parametros+= "&pini=" + encodeURIComponent(pini);
	parametros+= "&pfin=" + encodeURIComponent(pfin);
//	alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/abm.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText;  
			resp = resp.trim(); //return;
			var r = resp.split("@@");	
			var msg = "";
			if(accion=="altaE" || accion=="gestion"){//$can."@@".$afe."@@".$salida;
				limpiaE();
				$('esEjemplar').style.display = "none";
				$('esRespuesta').innerHTML = r[2];				
				buscar("info","","","","","");					
			}//alta
			
			if(accion=="modificaE"){
				var ms = "";
				limpiaE();
				limpiaI();				
				$('esEjemplar').style.display = "none";
				if(r[1]==1){ms ='<div class="aviso">Modificación Exitosa</div>'; }
				$('esRespuesta').innerHTML = ms + r[3];
				
			}//(accion=="modificaE")
			
			if(accion=="editaE"){				
				//$can, $afe, $inventario, $tipo, $tomo, $revista, $titulo, $tema, $autor, $ubicaE, 
				//$editorial, $aaaa, $paginas, $isbn, $idR, $mes, $idE
				var error = false;
				var msg = "\nERROR en function abmE, accion = editaE:\n";
				borraHijos($('esRespuesta'));
				$('esEjemplar').style.display = "block";
				
				var inventario = r[2];
				var tipo = r[3];
				var tomo = r[4];
				var revista = r[5];
				var titulo = r[6];
				var tema = r[7];
				var autor = r[8];
				var ubicaE = r[9];
				var editorial = r[10];
				var aaaa = r[11];
				var paginas = r[12];
				var isbn = r[13];
				var idR = r[14];
				var mes = r[15];
				var idE = r[16];			
				
				if(idE=="" || idE=="0"){msg+= "var. idE = vacia.\n"; error = true; }
				if(inventario=="" || inventario=="0"){msg+="var. inventario = vacia.\n"; error=true; }				
				if(tipo!="Libro" && tipo!="Revista"){msg+= "var. tipo = vacio.\n"; error = true; }
				if(titulo==""){msg+= "var. titulo = vacio.\n"; error = true; }
				if(aaaa==""){msg+= "var. año = 0.\n"; error = true; }
				
				if(error==true){alert(msg); return;	}
				
				$('sTipo').value = tipo;
				veTipo();
				if(tipo=="Revista"){
					if(idR>0){$('sRevistas').value = idR; }
					else{$('sRevistas').value = "otra"; }
					esColeccion();
				}
				if(tomo!=""){$('tomo').value = tomo; }					
								
				if(idR=="" || idR=="0"){
					$('titulo').value = titulo; 
					$('editorial').value = editorial;
					$('sEditorial').innerHTML = editorial
				}
				
				$('inventario').value = inventario;
				$('tema').value = tema;				
				$('ubica').value = ubicaE;
				$('aaaa').value = aaaa;
				$('paginas').value = paginas;
				$('isbn').value = isbn;
				if(mes!="0"){$('mes').value = mes; }
				//Procesar autor
				if(autor.trim()!=""){
					var a = autor.split("##");	
					if(a[0].trim()!=""){$('sAutorD').innerHTML = a[0];}
					if(a[1].trim()!=""){$('sAutor').innerHTML = a[1];}
				}
				accion="modificaE";
				var boton = $('abmE');
				boton.value = "Modificar"
				eval('boton.onclick= function(){validaE(idE,tipo)}'); 					
			}//(accion=="editaE")
					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
	
	
}

/////////////////////////////////////////
// INDICE
/////////////////////////////////////////

function SabmI(a){
	accion = a;
	limpiaE();
	limpiaI();
	borraHijos($('esRespuesta'));
	$('esEjemplar').style.display = "none";
	$('busInv').style.display = "block";
	
	var boton = $('botBus');
	if(accion=="gestion"){
		eval('boton.onclick= function(){armaBusI()}'); 	
		if($('bus_inventario')){
			$('bus_inventario').focus();
		}
	}
}

function armaBusI(){
	//alert(accion); //return;
	if(accion=="gestion"){		
			/////
	var enlace = $('l_agrega')
//	eval('enlace.onclick= function(){alert("hola")}'); 	
	/////
		var tipo = "all";
		var campo = "inventario";
		var fila = 0;
		var contador = 0;
		var dato = $('bus_inventario').value.trim();
		if(dato==""){$('bus_inventario').focus(); return; }
		buscar(accion,tipo,campo,dato,fila,contador);
		
	}
}

function agregarI(idE,idI,inv,tip){
	limpiaI();
	var b = $('b_abmI');
	b.value = "Grabar";	
	//eval('b.onclick= function(){validarI(\""+ idE + "\",\"" + idI + "\",\"" + inv + "\",\"altaI\")}');
	eval('b.onclick= function(){validarI(\""+ idE + "\",\"" + idI + "\",\"" + inv + "\",\"altaI\",\"" + tip + "\")}');
	$('esIndice').style.display = "block";
	
	$('id_ejemplar').value = idE;
	$('in_autor').focus();
	return;	
}

function eliminarI(idI){
	if(idI=="0" || idI==""){alert('\nERROR: variable "idI" vacia.\nfuncion: eliminarI.\n'); return; }
	var msg =confirm("Seguro que desea Eliminar?..");	
	if(msg==false){alert("\nNOOOOOO...!\n"); }
	else{//alert(accion);	
		abmI("",idI,"","","","","","","eliminaI");	
	}//(msg==false)
}

function editarI(idI){	
	if(idI=="0" || idI==""){alert('\nERROR: variable "idI" vacia.\nfuncion: editarI.\n'); return; }
	abmI("",idI,"","","","","","","editaI");	
}

function modificarI(){
	//function validarI(idE,idI,inv,accion,tip)
}

function validarI(idE,idI,inv,accion,tip){//alert(accion);
	if(accion==""){alert("ERROR DEL PROGRAMA: FALTA variable accion"); return; }
	if(idE==""){alert("ERROR DEL PROGRAMA: FALTA variable idE - id_ejemplar"); return; }
	if(inv==""){alert("ERROR DEL PROGRAMA: FALTA variable inv - inventario"); return; }
	
	var in_mas = $('sMas').value; // alert(in_mas); return;
	
	var in_autor = leerAutores("sAutorI"); 
	if(in_autor==""){
		if(tip=="Revista" && in_mas!="LEGISLACION"){$('in_autor').focus(); return; }
		
	}	
	var pagina = $('pagina').value.trim();
	if(pagina==""){
		$('pagina').focus(); return; 
	}	
	var in_titulo = $('in_titulo').value.trim().signos();
	//in_titulo = signos(in_titulo);
	if(in_titulo==""){
		$('in_titulo').focus(); return; 
	}	
	var in_tema =$('in_tema').value.trim().signos();
	
	
	abmI(idE,idI,inv,in_autor,in_titulo,in_tema,pagina,in_mas,accion);
}


function abmI(idE,idI,inv,in_autor,in_titulo,in_tema,pagina,in_mas,accion){
	var parametros = "funcion=abmI&accion=" +  encodeURIComponent(accion);
	parametros+="&id_ejemplar=" + idE;
	parametros+="&inventario=" + inv;
	parametros+="&id_indice=" + idI;
	parametros+="&in_autor=" +  encodeURIComponent(in_autor);
	parametros+="&in_titulo=" +  encodeURIComponent(in_titulo);
	parametros+="&in_tema=" + encodeURIComponent(in_tema);
	parametros+="&pagina=" + pagina;
	parametros+="&in_mas=" + in_mas;
//alert(parametros); //return;	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/indices.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);   return;
			var r = resp.split("@@");
			limpiaI();
			if(accion=="editaI"){
				var tip ="";							//$can."@@".$in_autor."@@".$in_titulo."@@".$in_tema."@@".$pagina."@@".$inventario."@@".$idE;

				if(r[0]>0){		//alert(r[0]);
					$('sAutorI').innerHTML = r[1];
					$('in_titulo').value = r[2];
					$('in_tema').value = r[3];
					$('pagina').value = r[4];
					var inv = r[5]; 	
					var idE = r[6];
					if(r[7]==""){$('sMas').value = '0'; }
					else{$('sMas').value = r[7]; }
					$('id_ejemplar').value = idE;
					var b = $('b_abmI');							
					accion = "modificaI";
					eval('b.onclick= function(){validarI(\''+ idE + '\',\'' + idI + '\',\'' + inv + '\',\'modificaI\',\'' + tip + '\')}');
					
					//alert(accion);
					b.value = "Modificar";	
					$('esIndice').style.display = "block";					
				}
				
			}else{//$afe."@@"."@@"."".$salida;				
				$('esIndice').style.display = "none";		
				$('esRespuesta').innerHTML = r[2];		
			}
				
			
								
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

function limpiaI(){
	$('id_ejemplar').value = "";
	$('in_autor').value = "";
	borraHijos($('listaAutorI'));
	borraHijos($('sAutorI'));
	$('pagina').value = "";
	$('in_titulo').value = "";
	$('in_tema').value = "";
	//$('sMas').value = "0";
	return;
}
//Fin Indices

////UNIDADES

function modificaU(idE,idU){
	alert(idE);
	alert(idU);
}

function eliminaU(idE,idU){
	alert(idE);
	alert(idU);
}




// Fin Unidades


function esMenuD(){
	var d = '<a href="#arriba"><img vspace="1" border="0" src="picts/subir.gif"></a><br>';
	d+='<a id="l_agrega" ><img vspace="1" border="0" src="picts/agregar.gif"></a><br>';
	d+='<a href="#abajo"><img vspace="1" border="0" src="picts/bajar.gif"></a><br>';
	$('menuD').innerHTML = d;
	return;
}

function esAaa(){//listas años y meses
	//Listar Años 
	hoy = new Date();
	var aa = hoy.getYear();
	if(aa < 1000){aa+=1900; }
	var aaa = ''; //'<option value="0"> </option>';
	
	for(i=aa;i>1944;i--){
		aaa+= '<option value="' + i + '">' + i + '</option>';
	}
	var mm= '<option value="0"> </option>';
	for (i=1;i<13;i++){
		if(i<10){mm+= '<option value="0' + i + '">' + i + '</option>'; }
		else{mm+= '<option value="' + i + '">' + i + '</option>'; }
	}	
	$('aaaa').innerHTML = aaa;
	$('mes').innerHTML = mm; 
	return; //fe;
}


