var Erreius = ["Colección Compendio Jurídico: Temas de Derecho Administrativo_12", 
"Colección Compendio Jurídico: Temas de Derecho Civil Persona y Patrimonio_13", 
"Colección Compendio Jurídico: Temas de Derecho Comercial Empresarial y del Consumidor_14", 
"Colección Compendio Jurídico: Temas de Derecho de Familia Sucesiones y Bioética_15", 
"Colección Compendio Juridico: Temas de Derecho Laboral y de la Seguridad Social_16"
]

var Dike = ["La Revista del Foro_10"];


function armaPublicaciones(edi){
	var x = document.createElement("SELECT");	
	x.setAttribute("id", "revista");
	$('lasRevistas').appendChild(x);
	
	var i = 0;
	var long = 0;
	var V;
	
	if(edi == "Erreius"){V = Erreius; }
	if(edi == "Dike"){V = Dike; }
	
	long = V.length;
	if(long > 1){
		var z = document.createElement("option");
  		z.setAttribute("value", "0");
		var t = document.createTextNode("Revista");
		z.appendChild(t);
		$('revista').appendChild(z);
	}
	
	for(i=0; i < long; i++){
		var R = V[i].split("_");
		var titulo = R[0];
		var idR = R[1];
		
		var z = document.createElement("option");
  		z.setAttribute("value", idR);
		var t = document.createTextNode(titulo);
		z.appendChild(t);
		$('revista').appendChild(z);		   
	}// for
	
	return;
}



function validar(accion){
	var editorial = $('editorial').value;
	if(editorial == "0"){
		alert("\nSeleccionar Editorial.\n"); 
		$('editorial').focus(); return;
	}
	var idR = $('revista').value;
	if(idR == "0"){	
		alert("\nSeleccionar Revista.\n"); 
		$('revista').focus(); return;
	}
	var aaaa = $('aaaa').value;
	var mm = $('mm').value;
	if(mm == "0"){		
		alert("\nSeleccionar Mes.\n"); 
		$('mes').focus(); return;
	}
	
	var revista = "";
	
	buscaW('','','',editorial,aaaa,mm,revista,idR,accion)
}


function buscaW(idO,autor,titulo,editorial,aaaa,mm,revista,idR,accion){
	
	var parametros = "funcion=buscaW";
	parametros+= "&idO=" + encodeURIComponent(idO);
	parametros+= "&autor=" + encodeURIComponent(autor);
	parametros+= "&titulo=" + encodeURIComponent(titulo);
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&mm=" + encodeURIComponent(mm);
	parametros+= "&revista=" + encodeURIComponent(revista);
	parametros+= "&idR=" + encodeURIComponent(idR);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/cargaW.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp;
			if(accion == "neoT"){}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	

}

function neoTema(idO){	
	$('babmT').onclick = eval(function(){validarT(idO,"altaT")});
}

function agregaAutor(){
	var ape = $('apellidoT').value.trim().toUpperCase();
	var nom = $('nombreT').value.trim();
	var no = "";
	if(nom!=""){
		var N = nom.split(" ");
		var i = 0;
		for(i=0; i < N.length; i++){
			var n = N[i].toLowerCase();
			n = n[0].toUpperCase() + n.slice(1);
			no+= " " + n;
		}
		no = no.trim();
	}
	
	if(ape != "" && no != ""){
		$('apellidoT').value = "";
		$('nombreT').value = "";
		var autor = ape + ", " + no;
		var div = document.createElement("div");
		div.setAttribute("id", autor);
		div.setAttribute("class", "autor");
		texto = document.createTextNode(autor);
		div.appendChild(texto);
		var boton = document.createElement("button");
		var ii = document.createElement("i");
		ii.setAttribute("class", "far fa-minus-square");
		boton.appendChild(ii);
		boton.onclick = function(){
			$(autor).remove();
		};
		div.appendChild(boton);
		$('autorT').appendChild(div);
	}
	
}

function validarT(idO,accion){
	var autor = "";
	if($('autorT').hasChildNodes() == false){
		alert("\nIngresar Autor/s\n"); 
		$('apellidoT').focus(); return;
	}
	
	var Aut = $('autorT').getElementsByTagName("div")
	var i = 0;
	for(i=0; i < Aut.length; i++){
		if(autor == ""){autor = Aut[i].id; }
		else{autor+= "; " + Aut[i].id; }
	} // alert(autor);
	
	var pagina = $('paginaT').value.trim();	
	var titulo = $('tituloT').value.trim();
	if(titulo == ""){
		alert("\nIngresar Título\n");
		$('tituloT').focus(); return;
	}
	
	var tema = $('temaT').value.trim();
	if(accion == "altaT"){abmT('',idO,autor,titulo,tema,pagina,accion); }
}


function abmT(idT,idO,autor,titulo,tema,pagina,accion){
	
	var parametros = "funcion=abmT";
	parametros+= "&idT=" + encodeURIComponent(idT);
	parametros+= "&idO=" + encodeURIComponent(idO);
	parametros+= "&autor=" + encodeURIComponent(autor);
	parametros+= "&titulo=" + encodeURIComponent(titulo);
	parametros+= "&tema=" + encodeURIComponent(tema);
	parametros+= "&pagina=" + encodeURIComponent(pagina);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/cargaW.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			if(accion == "altaT"){
				if(resp == 1){
					buscaW(idO,'','','','','','','',"actualUT")
				}
			}
			
			//$('esRespuesta').innerHTML = resp;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}


	
	

/*
function armarSC(){
	var parametros = "funcion=armarSC";
	//parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/dscargar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}







function sonEditoriales(accion){
	var parametros = "funcion=sonEditoriales";
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/coleccion.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('sEditorial').innerHTML = resp;
			armarMenuH();
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}


function cbiaColeccion(){	
	var editorial = $('sEditorial').value; //alert(editorial); return;
	borraHijos($('esRespuesta'));
	borraHijos($('lasColecciones'));
	borraHijos($('esColeccion'));
	//closeNav();
	if(editorial != "0"){sonColecciones(editorial,"","listar"); }		
}


function sonColecciones(editorial,idR,accion){
	var parametros = "funcion=sonColecciones";
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&idR=" + encodeURIComponent(idR);
	parametros+= "&accion=" + encodeURIComponent(accion);
	//alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/coleccion.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('lasColecciones').innerHTML = resp;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}


function verCo(idR){

}




function filtroNombre() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("nombre");
  filter = input.value.toUpperCase();
  table = document.getElementById("porNombre");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[1];
    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }       
  }
}



/*
function esEleccion(){
	var editorial = "";	
	var idR = ""; 
	
	borraHijos($('esRespuesta'));
	borraHijos($('esColeccion'));
	//closeNav();
	
	if($('sEditorial')){editorial = $('sEditorial').value; }
	if($('sColeccion')){
		idR = $('sColeccion').value;
		
	}
	
	if(editorial != "" && idR !=""){
		//verTodo(editorial,idR,"","");
	}

	alert(idR);

}

*/

/*
function verTodo(editorial,idR,metodo,accion){	
	borraHijos($('esRespuesta'));
	var parametros = "funcion=verTodo";
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&idR=" + encodeURIComponent(idR);	
	//parametros+= "&coleccion=" + encodeURIComponent(coleccion);	
	parametros+= "&metodo=" + encodeURIComponent(metodo);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp;
			
			//var r = resp.split("@@");	
//			$('esRespuesta').innerHTML = r[0]; 

		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}


function verTema(inventario){
	var parametros = "funcion=verTema";
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	//parametros+= "&nombre=" + encodeURIComponent(nombre);
	//parametros+= "&accion=" + encodeURIComponent(accion);
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRevista').innerHTML = resp;
			openNav();
			//var r = resp.split("@@");	
//			$('esRespuesta').innerHTML = r[0]; 

		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}
*/