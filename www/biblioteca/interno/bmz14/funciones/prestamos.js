// JavaScript Document
//***************************************************************
// PRESTAMOS
//***************************************************************
function agregaPres(mfn,inventario){
	var parametros = "funcion=agregaPres";
	parametros+= "&inventario=" + inventario;
	ajax = crearInstancia();  // alert(parametros); return;
    if(ajax){
	  ajax.abort();
	  var url = "funciones/prestamos.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			resp =ajax.responseText; //alert(resp);			
			resp = resp.trim();
			re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			re = re.split("@@");	
			var id = re[0];//alert(id); // var cl"ase = ClassName(id,'div'); alert(clase);return;
			var dato = re[1];
			if(re!=""){
				
				if(document.getElementById(id)){
					alert("\nLa Unidad Ya Está Agregada.\n");
					
				}else{					
					//Agrega Dato
					var contiene = document.getElementById('sePrestan').innerHTML;
					contiene+= dato;
					document.getElementById('sePrestan').innerHTML = contiene;					
				   // var divE ="estado_" + /(X|\d{1})\d{7}-\D{1}/+ inventario;;
				}	
				var divE = "estado_" + mfn + "_" + inventario;
					//var divE ="estado_" + mfn + "_" + inventario;	//alert(divE);				
					var esta = '<span class="gris">Seleccionado Pr&eacute;stamo</span>';
					document.getElementById(divE).innerHTML = esta;
					//document.getElementById('bPrestamos').disabled = "";
				
			}
		}//ajax.readyState==4...
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);  
	}//ajax
	return;
}


function noelige(ide){	
	 // Obtener el elemento
	// alert(ide); return;
	 var el = document.getElementById(ide); 
	 // Obtener el padre de dicho elemento con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminar el hijo (el) del elemento padre
	 padre.removeChild(el);
	 var div = "estado_" + ide;
	 if(document.getElementById(div)){
		 var vec = ide.split("_");
		 var mfn = vec[0];
		 var inv = vec[1];		 
		 var esLink = '<a href="error.php" ';
		 esLink+= 'onclick="agregaPres(\''+mfn+'\',\''+inv+'\'); ';
		 esLink+= 'return false; ">Prestar</a>';		 
		 var esta = '<span class="verde"><b>Disponible - </b></span>' + esLink;
		 document.getElementById(div).innerHTML = esta;
	 }
	 
	 var id = padre.id; //alert(id); return;
	 var hijos = document.getElementById(id).hasChildNodes(); //alert(hijos);
	 if(hijos==false){
		 document.getElementById('bPrestamos').disabled = "disabled";
		 verPrestamos();
		 return;
	 }
	 
}

function verPrestamos(){
	var ver = document.getElementById('sonPrestamos').style.display;
	if(ver=="none"){
		document.getElementById('sonDatos').style.display = "none";
		document.getElementById('esRespuesta').style.display = "none";
		document.getElementById('sonPrestamos').style.display = "block";	
		document.getElementById('bPrestamos').value = "Volver";
	}else{	
		document.getElementById('sonPrestamos').style.display = "none";		
		document.getElementById('sonDatos').style.display = "block";
		document.getElementById('esRespuesta').style.display = "block";
		document.getElementById('bPrestamos').value = "Préstamos";
	}
	return;
}
