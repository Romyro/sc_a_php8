// JavaScript Document

//***************************************************************
// SOLICITAR NUMERO DE INVENTARIO
//***************************************************************

function pedirInv(n){
	//n=repite:Unidad Repetida; 
	//n=altaT:nuevo Temario; n=modT: Modificar Temario
	//n=modU: Modificar Unidad
	limpiaTodo();
	noVe();	
	//document.getElementById('sonDatos').style.display = "block";	
	//Eliminar cualquier botón previo de búsqueda
	document.getElementById('bBuscaInv').innerHTML = "";	
	document.getElementById('esInventario').style.display = "block";	
	document.getElementById('esTitulo').style.display = "block";
	
	switch(n){
		case "altaD":
			document.getElementById('esTitulo').innerHTML ="ALTA DE UNIDAD DUPLICADA";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(repite)" ';
			boton+= 'onclick="repetirU()"/>';
			var boton2 = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaDu(\'a\')" />';
			document.getElementById('bDuplicado').innerHTML = boton2;			
		break;
		case "altaT":
			document.getElementById('esTitulo').innerHTML ="ALTA DE TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(tema)" ';
			boton+= 'onclick="buscaU()"/>';
			var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;
		break;	
		case "modT":
			document.getElementById('esTitulo').innerHTML ="MODIFICAR TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(modif)" ';
			boton+= 'onclick="editablesT(\'m\')"/>';
			var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;
		break;
		case "eliT":
			document.getElementById('esTitulo').innerHTML ="ELIMINAR TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(elimi)" ';
			boton+= 'onclick="editablesT(\'e\')"/>';
			//var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			//boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;
			
		break;
		case "modU":
			document.getElementById('esTitulo').innerHTML ="MODIFICAR UNIDAD";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar (modU)" ';
			boton+= 'onclick="editarU()"/>';
			
		break;
		case "eliU":
			document.getElementById('esTitulo').innerHTML ="ELIMINAR UNIDAD";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar (modU)" ';
			boton+= 'onclick="eliminableU()"/>';
		break;
	}	
	//Agregar boton de búsqueda de invetario	
	document.getElementById('dInAn').style.display = "block";	
	document.getElementById('bBuscaInv').innerHTML = "" + boton;	
	document.getElementById('inv').focus();
	return;
}