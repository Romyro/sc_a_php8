function valeDatos(){	//Búsqueda Normal, NO Simple
	var validar = false;
	var tabla = document.getElementById('tabla').value; 
	var libre = document.getElementById('libre').value;	
	libre = libre.trim();
	document.getElementById('libre').value = libre;
	var tesauro = elegidosT(); //tesauro.js
	var materia = document.getElementById('sMateria').value;	
	if(tabla!="SC"){
		var tribunal = document.getElementById('sTribunal').value;
	}else{var tribunal ="";}
	var expediente = document.getElementById('expediente').value;
	var partes = document.getElementById('partes').value;
	partes = partes.trim();
	document.getElementById('partes').value = partes;
	var preopinante = document.getElementById('preopinante').value;
	preopinante = preopinante.trim();
	document.getElementById('preopinante').value = preopinante;
	var cota = document.getElementById('cota').value; //alert(cota);
	if(cota!="0"){
		var fecha = document.getElementById('fecha').value;
		if(fecha==""){alert("\nIngresar Fecha.\n");}
	}else{//if(cota!="0")
		var fecha = "";
		document.getElementById('fecha').value = fecha;		
	}//if(cota!="0")
	
	if(tabla!="JCI" && tabla!="JQU"){
		var ubica = document.getElementById('ubica').value;
		if(ubica!="0"){
			var libro = document.getElementById('libro').value;
			if(libro!=""){
				libro = libro.trim();
				libro = completaCeros(libro,3)
				document.getElementById('libro').value = libro;
				var fojas = document.getElementById('fojas').value;
				if(fojas!=""){
					fojas = fojas.trim();
					fojas = completaCeros(fojas,3)
					document.getElementById('fojas').value = fojas;	
				}
			}else{
				alert("\nIngresar Libro.\n"); 
				document.getElementById('libro').focus();			
			}		
		}else{//(ubica!="0")	
			var libro = "";
			document.getElementById('libro').value = libro;
			document.getElementById('fojas').value = "";		
		}//(ubica!="0")	
		
		var normativa = document.getElementById('sNorma').value; 
		if(normativa!="0"){
			var n = normativa.split("@@");
			var norma = n[0]; norma = norma.trim();
			var descripcion = n[1]; descripcion = descripcion.trim();
			var numley = n[2]; numley = numley.trim();	
			
			if(numley=="0"){
				var numero = document.getElementById('numero').value;
				if(numero==""){
					alert("\nERROR: Ingresar Número.\n");
					document.getElementById('numero').focus();
					return;
				}
			}else{var numero = numley;}
		}
	}
	
	if(tabla=="SC"){
		if(libre=="" && tesauro=="" && materia=="0" && 
		   expediente=="" && partes=="" && preopinante=="" && 
		   fecha=="" && libro=="" && normativa=="0" ){
			alert("\nERROR: Ingresar Algún Dato.\n");
			document.getElementById('tes').value = "";
			//document.getElementById('bBorra').focus();
		}else{validar = true;}
		
	}//(tabla=="SC")
	
	if(tabla!="SC" && tabla!="JCI" && tabla!="JQU"){
		if(libre=="" && tesauro=="" && materia=="0" && 
		   tribunal=="0" && expediente=="" && partes=="" && 
		   preopinante=="" && fecha=="" && libro=="" && normativa=="0" ){
			alert("\nERROR: Ingresar Algún Dato.\n");
			document.getElementById('libre').focus();
		}else{validar = true;}			
	}//(tabla!="SC" && tabla!="JCI" && tabla!="JQU")
	
	if(tabla=="JCI" || tabla=="JQU"){
		if(libre=="" && tesauro=="" && materia=="0" && 
		   tribunal=="0" && expediente=="" && partes=="" && 
		   preopinante=="" && fecha=="" ){
			alert("\nERROR: Ingresar Algún Dato.\n");
			document.getElementById('libre').focus();
		}else{validar = true;}			
	}	
	return validar;
}