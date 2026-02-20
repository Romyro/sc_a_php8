// JavaScript Document
var mostrar = 10;
function validar(){
// Todos las variables, con o sin valores, se envían al servidor para armar el sql 
// y consultar la cantidad de registros encontrados
	$('esGif').style.display = "block";
	var parametros = "funcion=armarSql";
	var voces = leeSeleccion(); //alert(voces);
	parametros+= "&voces=" + encodeURIComponent(voces); 
	var libre = $('libre').value; 
	libre = libre.trim(); 
	$('libre').value = libre;
	parametros+= "&libre=" + encodeURIComponent(libre); 
	var materia = $('materia').value; 
	parametros+= "&materia=" + encodeURIComponent(materia); 
	var numero = $('numero').value;
	parametros+= "&expediente=" + encodeURIComponent(numero); 
	var caratula = $('caratula').value; caratula = caratula.trim(); $('caratula').value = caratula;
	parametros+= "&caratula=" + encodeURIComponent(caratula); 
	var juez = $('juez').value; juez = juez.trim(); $('juez').value = juez;
	parametros+= "&juez=" + encodeURIComponent(juez); 
	var cota = $('cota').value; 
	parametros+= "&cota=" + encodeURIComponent(cota);
	var fecha = $('fecha').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	var u = 0;	
	var ubi = $('ubica').value;
	parametros+= "&ubi=" + encodeURIComponent(ubi);
	var libro = $('libro').value;
	var fojas = $('fojas').value; 
	if(ubi!="0"){		
		if(libro!=""){libro = completaCeros(libro,3); u=1; }
		if(fojas!=""){fojas = completaCeros(fojas,3); u=1; }
	}
	$('libro').value = libro;
	$('fojas').value = fojas; 
	parametros+= "&libro=" + encodeURIComponent(libro); 
	parametros+= "&fojas=" + encodeURIComponent(fojas); 
	var tipo = $('tipo').value;	
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	
	if(voces=="" && libre=="" && materia=="0" && numero=="" && caratula=="" && juez=="" && (cota=="0" || fecha=="") && u==0 && tipo=="0"){
		$('esGif').style.display = "none";
		alert("\nINGRESAR DATO/S \n"); 
		return; 
	}	
	//alert(parametros); //return;	
	$('esGif').style.display = "block";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			//$encontrados."@@".$sql; 
			var resp = ajax.responseText; //alert(resp);
			$('esGif').style.display = "none";
			var r = resp.split("@@");
			$('encontrados').innerHTML = r[0];
			if(r[0]==0){alert("\nSin coincidencias.\n"); }
			if(r[0]>0){
				$('esSql').innerHTML = r[1];
				buscar('1');
			}					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia"); }  		
}


function buscar(next_p){//next_p: pagina siguiente	
	//$('sonFichas').innerHMTL = "";
	$('esRespuesta').style.display = "none";
	$('esGif').style.display = "block";
	var parametros = "funcion=buscar"; 
	parametros+= "&next_p=" + encodeURIComponent(next_p); 
	parametros+= "&mostrar=" + encodeURIComponent(mostrar); 
	var sql = $('esSql').innerHTML;
	parametros+= "&sql=" + encodeURIComponent(sql); 
	var encontrados = $('encontrados').innerHTML;
	parametros+= "&encontrados=" + encodeURIComponent(encontrados); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText; //alert(resp); return;
			var r = resp.split("@@");
			$('esRespuesta').style.display = "block";
			$('esGif').style.display = "none";
			$('botNav1').innerHTML = r[0];
			$('botNav2').innerHTML= r[0];
			$('sonFichas').innerHTML = r[1];
			var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta">Nueva Consulta</a>';
			$('botNeo1').innerHTML = botNeo;
			$('botNeo2').innerHTML = botNeo;
			$('info1').innerHTML = r[2];
			$('info2').innerHTML = r[2];			
			$('sonDatosF').style.display = "none";
			
			//$('esRespuesta').style.display = "block";				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia"); }  		
}


function completaCeros(c,n){//c=cadena; n=longitud final
	var long = c.length;
	var t = n-long;
	var i=0;
	if(long==n){return c;}
	else{
		var agrega = "";
		for(i;i<t;i++){agrega+="0";}		
		c = agrega + c; return c;
	}	
}

function nuevaConsulta(){	
	if($('esSql')){$('esSql').innerHTML = ""; }
	if($('botNav1')){$('botNav1').innerHTML = ""; }
	if($('botNav2')){$('botNav2').innerHTML = ""; }
	if($('botNeo1')){$('botNeo1').innerHTML = ""; }	
	if($('botNeo2')){$('botNeo2').innerHTML = ""; }	
	if($('info1')){$('info1').innerHTML = ""; }
	if($('info2')){$('info2').innerHTML = ""; }	
	if($('sonFichas')){$('sonFichas').innerHTML = ""; }
	if($('encontrados')){$('encontrados').innerHTML = ""; }	
	$('esRespuesta').style.display = "none";
	$('sonDatosF').style.display = "block";
	//$('bBusca').disabled = false;
}