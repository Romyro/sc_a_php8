// JavaScript Document

function inicio(){
	$('fecha').disabled = true;
	$('libro').disabled = true;
	$('fojas').disabled = true;
	$('numero').disabled = true;
	$('articulo').disabled = true;
	$('sonDatos').style.display = "none";
}

function borraTodo(event){
	borra("tesauro");
	borra("libre");
	borra("materia");
	borra("tribunal");
	borra("expediente");
	borra("partes");
	borra("preopinante");
	borra("fecha");
	borra("u");
	borra("n");
	$('mostrar').value = "5";
	if($('tes').getStyle('display')!="none"){$('tes').focus();}
	if($('esSql')){$('esSql').innerHTML = ""; }
}

function borra(o){	
	if(o=="libre" || o=="expediente" || o=="partes" || o=="preopinante"){
		$(o).value = "";  
		if($(o).getStyle('visibility')=="visible"){$(o).focus();}
	}
		
	if(o=="tesauro"){	
		$('tes').value = "";
		var nodo = $('elTe');
		borraHijosRecursiva(nodo);
		var ventana = $('ventanaTe').style.display;
		if(ventana!="none"){cierraT(); }
		$('tes').focus();		
	}

	if(o=="materia" || o=="tribunal"){$(o).value = "0"; 
		if($(o).getStyle('visibility')=="visible"){$(o).focus();}
	}
	
	if(o=="fecha"){
		$('cota').value = "0"; $('fecha').value = ""; 
		$('fecha').disabled = true;
		$('lanzador').disabled = true;
		if($('dFec').getStyle('display')!="none"){$('cota').focus();}
	}
		
	if(o=="u"){
		$('ubica').value = "0"; $('libro').value = ""; $('fojas').value = "";
		$('libro').disabled = true; $('fojas').disabled = true;
		$('ubica').focus(); 
		if($('dUbi').getStyle('display')!="none"){$('ubica').focus();}
	}
		
	if(o=="n"){
		$('norma').value = "0"; $('numero').value = ""; $('numero').disabled = true;
		$('articulo').value = ""; $('articulo').disabled = true; $('norma').focus(); 
		if($('dNor').getStyle('display')!="none"){$('norma').focus();}		
	}
	
	return;		
}


function verFormulario(t){
	//Asignar funcion validar(t) al Botón Buscar
	var elem = $('bBusca');	
	eval("elem.onclick = function(){valida(\'" + t + "\')}"); //validar.js
	var padre = $('sonDatos');
	// Elementos con tag div que hay dentro de 'padre'
	var divs = padre.getElementsByTagName('div');
	var long = divs.length;

	for(i=0;i<long;i++){
		var d = divs[i]; //alert(d); //return;
		var p = d.parentNode.id; //alert(p); //return;		
		if(padre.id==p){
			//Mostrar todos 
			if(ieVer==6){d.style.display = "block";  } //para ie6					
			else{d.style.display = "table"; }
			//inhabilitar botón lanzador de fecha
			$('lanzador').disabled = true;
			
			if(t=="SC"){$('dTri').style.display = "none"; }
			
			if(t=="JCI" || t=="GCI" || t=="JQU" || t=="TTR" || t=="SIMPLE"){
				$('dUbi').style.display = "none";
				$('dNor').style.display = "none";
			}
			if(t=="SIMPLE"){
				$('dMat').style.display = "none";
				$('dTri').style.display = "none";
				$('dExp').style.display = "none";
				$('dPar').style.display = "none";
				$('dPre').style.display = "none";
			}
		}
	}	
}