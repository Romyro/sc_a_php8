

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

function ordenarAa(editorial,nombre,idR,frev,ftom,metodo,accion){

	
	var parametros = "funcion=ordenarAa";
	
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&nombre=" + encodeURIComponent(nombre);
	parametros+= "&idR=" + encodeURIComponent(idR);	
	parametros+= "&frev=" + encodeURIComponent(frev);
	parametros+= "&ftom=" + encodeURIComponent(ftom);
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


*/

function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("porAa");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}