// JavaScript Document
/********************************************/
/* 	Busca fallos 
function buscaFS(

/*
function buscaFS(idF,fecha,numero,actor,sala,idS,materia,voces,texto,accion){	
	$('esEspere').style.display = "block";
	if(accion!="editaF"){borraHijos($('sonAnteriores')); }
	var parametros = "funcion=buscaFS";
	parametros+= "&idF=" + encodeURIComponent(idF);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&actor=" + encodeURIComponent(actor);
	parametros+= "&sala=" + encodeURIComponent(sala);
	parametros+= "&idS=" + encodeURIComponent(idS);
	parametros+= "&materia=" + encodeURIComponent(materia);
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&texto=" + encodeURIComponent(texto);
	parametros+= "&accion=" + encodeURIComponent(accion);
	//alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('esEspere').style.display = "none";		
			var resp = ajax.responseText; //alert(resp); //return;
			if(accion=="antes"){
				$('sonAnteriores').innerHTML = resp; 	
				if(resp!=""){$('esAntes').style.display = "block"; }
				else{$('esAntes').style.display = "none"; }				
			}//(accion=="antes")
			if(accion=="elige"){				
				var r = resp.split("@@"); //$fallo."@@".$sumarios;
				$('esFallo').innerHTML = r[0];
				$('sonSumarios').innerHTML = r[1];		
				limpia("sonDatosF");
				ocultaTodo();
				$('esFallo').style.display = "block";
				$('sonSumarios').style.display = "block";
			}
			if(accion=="editaF"){				
				//$idF."@@".$expediente."@@".$fecha."@@".$actor."@@".$magistrados
				//."@@".$tipo."@@"$libro."@@".$fojas."@@".$f_completo;
				ocultaTodo();
				var r = resp.split("@@");
				var idF = r[0];
				$('numero').value = r[1];
				$('fecha').value = r[2];
				$('actor').value = r[3];
				$('magistrados').value = r[4];
				$('tipo').value = r[5];
				$('libro').value = r[6];
				$('fojas').value = r[7];
				$('web').value = r[8];
				$('sonDatosF').style.display = "block";
				$('bCancelarF').style.display = "inline";
				blurUbica();
				var babmF = $('babmF');
				babmF.value = "Modificar";
				//eval('babmF.onclick= function(){abmF("m",idF)}');
				babmF.onclick = eval(function(){abmF("m",idF)});
			}//accion=="editaF"			
			if(accion=="editaS"){
				//$idS."@@".$materia."@@".$voces."@@".$texto."@@".$fallo;
				var r = resp.split("@@");
				var idS = r[0];
				$('materia').value = r[1];
				$('lasVoces').innerHTML = r[2];
				$('texto').value = r[3];
				var idF = r[4];
				var babmS = $('babmS');
				babmS.value = "Modificar";
				//eval('babmS.onclick=function(){abmS("m",idF,idS)}');		
				babmS.onclick = eval(function(){abmS("m",idF,idS)});		
				$('sonSumarios').style.display = "none";
				$('sonDatosS').style.display = "block";
			}//(accion=="editaS")		
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}



function buscaMat(){
	var parametros = "funcion=buscaMat"
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/materia.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaMat;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaMat(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		resp = resp.replace(/\n/g, "");
		resp = resp.replace(/\r/g, "");
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		//re = re.split("@");
		document.getElementById('sonMaterias').innerHTML = resp;		
	}
}

function cbiaMat(){
	document.getElementById('tes').focus();
}
*/