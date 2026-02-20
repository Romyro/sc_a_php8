var mostrar = 70;

function buscar(accion,tipo,campo,dato,fila,contador,editorial){
	if(tipo==""){tipo="all"; }
	var parametros = "funcion=buscar"
	parametros+= "&accion=" + accion;
	parametros+= "&tipo=" + tipo;
	parametros+= "&campo=" + campo;
	parametros+= "&dato=" + dato;
	parametros+= "&fila=" + fila;
	parametros+= "&contador=" + contador;
	parametros+= "&editorial=" + editorial;
	//if(accion=="encardex"){alert(parametros); return; }
	if(accion!="info" && accion!="enCardex" ){$('esRespuesta').innerHTML = ""; }
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/ejemplares.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText;  //alert(resp); return;
			resp = resp.trim();
			var r = resp.split("@@");	
			
			/*if(accion=="enCardex"){
				$('verSub').innerHTML =resp;
			}//(accion=="enCardex")*/
			
			/*if(accion=="info"){//$inv."@@".$u
				if(r[0]==0 && r[1]==0){alert("ERROR"); return; }
				$('infoInv').innerHTML = r[0];
				$('infoUbi').innerHTML = r[1];	
			}*/
			
			if(accion=="doctrina"){
				var msg = "";
				if(r[0]==0){
					$('menuD').style.display = "none";
					msg = '<div class="coincidencias"><span class="eti">SIN COINCIDENCIAS </span></div>';					
				}else{
					$('menuD').style.display = "block";
					if(campo=="inventario"){
						if(r[0]>1){msg = '<div class="coincidencias"><span class="eti">UNIDAD CON ' + r[0] + ' TRABAJOS</span></div>'; }
					}else{msg = '<div class="coincidencias"><span class="eti">COINCIDENCIAS ' + r[0] + '</span></div>'; }					
				}
				$('esRespuesta').innerHTML = msg + r[1];
				
			}//(accion=="doctrina")
			
/*			if(accion=="doctrina"){
				var msg = "";
				if(resp==""){							
					msg='<div class="coincidencias"><span class="eti">SIN COINCIDENCIAS </span></div>'; 
					r[1]="";
					$('menuD').style.display = "none";
				}else{		
					$('menuD').style.display = "block";
					msg = '<div class="coincidencias"><span class="eti">COINCIDENCIAS';				
					if(campo == "inventario"){msg+= '</span></div>'; }
					else{msg+= ': ' + r[0] + '</span></div>'; }					
				}//(resp=="")
				
				$('esRespuesta').innerHTML = msg + r[1];
				
				
				if(campo != "inventario"){
					if(r[0]>0){
						var Cantfinal = getElementsByClass($('esRespuesta'),'cantfinal','*')
						var le = Cantfinal.length;
						for(i=0;i<le;i++){Cantfinal[i].innerHTML = r[0];}										
					}
				}				
			}//(accion=="doctrina")*/
			/*
			if(accion=="gestion"){
				var msg = "";
				if(resp==""){		
					msg='<div class="coincidencias"><span class="eti">SIN COINCIDENCIAS </span></div>'; r[1]="";
				}				
				$('esRespuesta').innerHTML = msg + r[1];
				
			}//(accion=="gestion")
			*/
			
			/*
			if(accion=="editarR"){//editarR= editar revista // alert(resp); return;
			  //$can, $inventario, $tipo, $tomo, $revista, $titulo, $tema, autor, $ubicaE, $editorial,
			  //$aaaa, $paginas, $isbn, $idR, $mes
			 //alert(r[9]); return;
			 	limpiaC(); limpiaI();
				$('esRevista').style.display = "none";		
				var msg = "";
				if(r[0]==0){msg = '<hr><br><label>SIN COINCIDENCIAS </label>';  r[1]="";}
				if(r[0]==1){				
					if(r[2]!="Revista"){
						msg = "El inventario No correponde a una Revista";
						$('esRespuesta').innerHTML = msg; return;
					}//r[2]!="Revista"
					
					$('inventario').value=r[1];
					$('inventario').disabled = true;
					if(r[2]=="Revista"){
						$('esRevista').style.display = "block";					
						if($('sRevistas')){ 
							if(r[13]==""){r[13]="otra"; }
							$('sRevistas').value=r[13]; 
							esColeccion(); 
						} 
						$('aaaa').value = r[10];
						$('mes').value = r[14];
						$('tomo').value = r[3];
						$('ubica').value = r[8];				
						
						if(r[13]=="otra"){//otra
							$('editorial').value = r[9];
							$('titulo').value = r[5];
							$('tema').value = r[6];
						}
					}//(r[2]=="Revista")		
				}//r[0]==1
			}//accion=="editarR"
			*/
			if(accion=="verEstado"){
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}

function verTodo(inventario){
	var accion = "verTodo";	
	buscar(accion,'','inventario',inventario,'','','');	
}

