// MOVIMIENTOS

function movimientos(apellido,inventario,fecha,rango1,rango2,accion){
	var parametros = "funcion=losMovimientos";
	parametros+= "&apellido=" + encodeURIComponent(apellido); 
	parametros+= "&inventario=" + encodeURIComponent(inventario); 
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	parametros+= "&rango1=" + encodeURIComponent(rango1); 
	parametros+= "&rango2=" + encodeURIComponent(rango2); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/movimientos.php";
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


// UNIDADES

function buscarUn(inv,ubi,aut,tit,accion){//buscar Unidad
	var parametros = "funcion=buscarUn";
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	//parametros+= "&ubicacion=" + encodeURIComponent(ubi); 
	parametros+= "&autor=" + encodeURIComponent(aut); 
	parametros+= "&titulo=" + encodeURIComponent(tit); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			if(accion=="verEstado"){
				var r = resp.split("@@");
				var msg = "";
				if(r[0]==0){msg = "Unidad Inexistente"; }
				if(r[0]==1){msg = "Unidad: " + r[0]; }
				if(r[0]>1){msg = "Unidades: " + r[0]; }
					
				if($('acordUn').classList){
					var n = $('acordUn').parentNode.classList.contains("open");
				}else{
					var n = /\bopen\b/g.test($('acordUn').parentNode.className)	
				}
				
				if(r[0]>0){
					if(n===false){$('acordUn').click();}
				}else{
					if(n===true){$('acordUn').click();}
				}
				$('acordUn').innerText = msg; 
				$('lasUn').innerHTML = r[1];
							
				return;
							
			}
						
			if(accion=="paraDevolver"){
				var r = resp.replace(/\n/ig,"");	
				if(r==""){resp="Ejemplar No Prestado.\n"; }
			}
			
			if(accion=="paraPrestar" && r!=""){
				$('esRespuesta').innerHTML = '<div class="listado">'+r+'</div>'; //return;			
				var As = $('esRespuesta').getElementsByTagName("a");
				var lA = As.length;
				$('esRespuesta').innerHTML = '<span class="registros"><label>REGISTROS: ' + lA +  '</label></span>' + $('esRespuesta').innerHTML;
				if(lA>0){
					for(var i=0;i<lA;i++){
						var aa = As[i].id;
						if(aa!=""){
							var inve = aa.slice(1);
							var ee = "e"+inve;
							if($(ee)){	
								$(aa).innerHTML = "<label>Seleccionado</label>";
							}
						}
					}
				}
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

function validaUn(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; 
	if( tecla==13){
		var inv = $('inventario').value;
		//var ubi = $('ubicacion').value;
		var ubi="";
		if(inv!=""){
			var accion = "verEstado";
			buscarUn(inv,ubi,"","",accion);		
		}else{return; }
	}
}

function eligeUn(inv,ubi,aut,tit,tom){
	//var msg = inv + "\n" + ubi + "\n" + aut + "\n" +tit + "\n" + tom;
	//alert(msg);
	if(!$("e"+inv)){		
		var uni = tit;
		if(aut!=""){uni+= "; " + aut; }
		if(tom!=""){uni+= "; Tomo: " + tom; }
		
		var tr = document.createElement("DIV");
		tr.id = "e" + inv;
		tr.className = "row";
		
		var td = document.createElement("DIV");
		td.className = "c10 cen";
		var t = document.createTextNode(inv);
		td.appendChild(t);
		tr.appendChild(td);
		var td = document.createElement("DIV");
		td.className= "c85";
		var t = document.createTextNode(uni);	 
		td.appendChild(t);
		tr.appendChild(td);
		var td = document.createElement("DIV");
		td.className ="c05 cen";
		td.id = "x" + inv;
		var a = document.createElement("A");
		a.title = "Eliminar Unidad";
		a.className = "boX";
		var t = document.createTextNode("X");
		a.onclick = function(){noeligeUn(inv); }
		a.appendChild(t);
		td.appendChild(a);	 
		tr.appendChild(td);
		
		$('llevaUn').appendChild(tr);
	}//(!$("e"+inv
	
	var enlace = "a"+inv;
	if($(enlace)){
		$(enlace).className = "inhabilita"; 
		$(enlace).innerHTML = "Seleccionado";
	}
	
	if($("llevaUn").innerHTML !=""){$('controles').style.display = "block"; }
	
	
	
}


function noeligeUn(inv){
//http://www.codexexempla.org/curso/curso_4_3_d.php#rmCh
   //elemento_padre.removeChild(nodo_a_eliminar);
	var n = "e" + inv;
	$(n).parentNode.removeChild($(n));
	var enlace = "a"+inv;
	if($(enlace)){ 
		$(enlace).innerHTML = "Seleccionar";
		$(enlace).className = ""; 	
	}  
	if($("llevaUn").innerHTML===""){$('controles').style.display = "none"; }
}

// Fin Unidades

// USUARIOS
function buscarUs(idUs,ape,nom,dni,accion){//buscar Usuario
	var parametros = "funcion=buscarUs";
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&apellido=" + encodeURIComponent(ape); 
	parametros+= "&nombre=" + encodeURIComponent(nom); 
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$('buscando').style.display = "none";
			var resp = ajax.responseText;// alert(resp); retur
			
			if(accion=="paraPrestar"){
				var r = resp.split("@@");
				var msg = "";
				if(r[0]==0){msg = "Usuario Inexistente"; }
				if(r[0]==1){msg = "Usuario: " + r[0]; }
				if(r[0]>1){msg = "Usuarios: " + r[0]; }		
				if($('acordUs').classList){
					var n = $('acordUs').parentNode.classList.contains("open");
				}else{
					var n = /\bopen\b/g.test($('acordUs').parentNode.className)	
				}
				
				if(r[0]>0){	
					if(n===false){$('acordUs').click();}
				}else{
					if(n===true){$('acordUs').click();}
				}
				
				$('acordUs').innerText = msg; 
				$('losUs').innerHTML = r[1];				
				return;
			}//paraPrestar
			
			if(accion=="listarDevolver"){
				$('esRespuesta').innerHTML = resp;
				return;
			}//listarDevolver
			
			
			var r = resp.replace(/\n/ig,"");	
			if(r=="" && (accion=="neoA" || accion=="neoD")){
				borraHijos($('esRespuesta')); return;
			}
			if(r==""){r = "Sin Coincidencias"; }
			else{r=resp; }
			$('esRespuesta').innerHTML = r; //return;
			if(accion=="paraPrestar"){
			}//(accion=="listarUs")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}


function eligeUs(idUs,ape,nom,doL,teL,maL){
//alert(idUs); alert(ape); alert(nom); alert(doL); alert(teL);
	$('esBoleta').style.display = "block";
	var usuario = '<div id="u'+idUs+'" class="linea"><span class="apenom">' + ape + ', ' + nom + '</span>';
	usuario+= ' - ' + doL + ' - <label>T&eacute;l. </label>' + teL;
	usuario+= ' - <label>Email: </label><a class="correo" href="mailto:'+ maL +'">' + maL + '</a>';
	usuario+= '<br><a id="xUs" href="#" style="float:right;" onClick="noeligeUs()" > <img src="images/noperson18.gif"> </a>';
	usuario+= '<div style="clear:right;"> </div>';
	usuario+= '</div>';
	$('esUsuario').innerHTML = usuario;
	return;
}

function noeligeUs(){
	borraHijos($('esUsuario'));
}

// PRESTAMOS

function validarPr(){
	var idUs= "";
	var Inv = new Array();
	var f = $('fecha').value;
	var F = f.split("/"); //alert(F[0]); return;
//var fec = new Date(f.replace( /(\d{2})-(\d{2})-(\d{4})/, "$2/$1/$3") );
	var fec = new Date(Number(F[2]), Number(F[1]) - 1, Number(F[0]));
	var hoy = new Date();
	hoy = Date.now();
	if(fec > hoy){
		alert("\nError: Fecha Inválida!\nPosterior a la fecha actual.\n");
		return false;
	}else{
		fec = $('fecha').value;
		var Fec = fec.split("/");
		fec = Fec[2]+Fec[1]+Fec[0];
	}
	//* id_usuario	
	var D = 0;
	D = getElementsByClass($('esUsuario'),"linea","*");
	var lD = D.length
	if(lD==0){
		alert("\nError: Ingresar Usuario.\n");
		$('apellido').focus();
		return;
	}else{
		if(lD==1){
			var aux = D[0].id;
			idUs=aux.slice(1);	
		}
	}
	//leer inventarios de unidades
	var Un = getElementsByClass($("llevaUn"),"row","*");
	var lUn = Un.length; //alert(lUn); return;
	if(lUn>0){
		for(var i=0;i<lUn;i++){
			if(Un[i].id){
				var aux = Un[i].id
				aux = aux.slice(1);
				if(aux>0){Inv.push(aux); }
			}//agregar id al vector		
		}
	}else{
		if(lUn==1){
			alert("\nError: Ingresar Unidades a Prestar.\n");
			$('inventario').focus();
			return;
		}		
	}
	
	if(idUs!="" && Inv.length>0){prestar(idUs,Inv,fec); }		
	else{
		if(Inv.length==0){
			alert("\nError: Ingresar Unidades a Prestar.\n");
			$('inventario').focus();
			return;
		}
	}	
}


function prestar(idUs,Inv,fec){//Inv es un vector porque pueden prestarse uno o más libros
	var parametros = "funcion=prestar";
	parametros+= "&fecha=" + encodeURIComponent(fec);
	parametros+= "&id_usuario=" + idUs;
	parametros+= "&Inventario=" + Inv;
	alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			// $si."@@".$no."@@".$idsP;
			var resp = ajax.responseText; alert(resp);  //return;			
			var r = resp.split("@@");		
			if(r[0]!=""){
				var u =  r[0].split(",");
				var lu= u.length;
				for(i=0;i<lu;i++){
					var id = "x" +  u[i];
					var id2 = "e" + u[i];
					borraHijos($(id));
					
					var cheq = document.createElement("i");
					cheq.className = "fas fa-check";
					$(id).appendChild(cheq);					
					
					var child = document.getElementById("xUs");
					child.parentNode.removeChild(child);
					
					$("linkP").style.display = "none";
					$("linkI").style.display = "block";
				}
				grabados = r[2];
				$('linkIm').style.display = "inline";
				$('linkCa').onclick = function(){limpiarTodo(); }
			}						
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}

/*

function buscarPr(idPr,idUs,fec,inv,accion){
	//var m = "idPr= " + idPr + "\n";
	//m+= "idUs= " + idUs + "\n";
	//m+= "fec= " + fec + "\n";
	//m+= "inv= " + inv + "\n";
	//m+= "accion= " + accion + "\n";
	//alert(m); return;	
	$('buscando').style.display = "block";	
	$('esRespuesta').innerHTML = "";
	var parametros = "funcion=buscarPr";	
	parametros+= "&id_prestamo=" + encodeURIComponent(idPr); 
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 
	parametros+= "&fecha=" + encodeURIComponent(fec); 
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;			
			var r = resp.replace(/\n/ig,"");	
			if(r==""){r="Sin Coincidencias"; }
			if(accion=="todos"){$('todos').innerHTML = r; }
			else{
				$('esRespuesta').innerHTML = r; 
			}//return;
			if(accion=="listarUs"){
			}//(accion=="listarUs")
			//var r = resp.split("@@");			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}//buscar Prestados

function buscarHis(idHi,idUs,inv,accion){
	var parametros = "funcion=buscarHis";
	parametros+= "&id_historico=" + encodeURIComponent(idHi); 
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&accion=" + encodeURIComponent(accion);
	$('buscando').style.display = "block";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;
			var r = resp.replace(/\n/ig,"");	
			if(r==""){r = "Sin Coincidencias"; }
			else{r=resp; }
			$('esRespuesta').innerHTML = r; //return;			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}



function buscarRango(ini,fin,accion){
	$('buscando').style.display = "block";	
	$('esRespuesta').innerHTML = "";
	var parametros = "funcion=buscarRango";	
	parametros+= "&ini=" + encodeURIComponent(ini); 
	parametros+= "&fin=" + encodeURIComponent(fin); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;			
			var r = resp.replace(/\n/ig,"");	
			if(r==""){r="Sin Coincidencias"; }
			$('esRespuesta').innerHTML = r; 
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}


*/