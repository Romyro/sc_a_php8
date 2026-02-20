// JavaScript Document

function buscaFS(idF,fecha,numero,caratula,idS,materia,voces,sumario,tribunal,accion){	
	//$('#esEspere').css("display","block");
	$('#encontrados').empty();
	$('#laLista').empty();
	$('#losAa a.split').remove();
	
	//if(accion!="editaF"){borraHijos($('sonAnteriores')); }
	var parametros = "funcion=buscaFS";
	parametros+= "&idF=" + encodeURIComponent(idF);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&caratula=" + encodeURIComponent(caratula);
	parametros+= "&idS=" + encodeURIComponent(idS);
	parametros+= "&materia=" + encodeURIComponent(materia);
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);
	parametros+= "&accion=" + encodeURIComponent(accion);
	alert(parametros); 
	//return;
	
	
	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/busquedas.php',
		type:  'POST',
		beforeSend: function () {
			$("#esRespuesta").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			
			var resp = response; 
			//var r = resp.split("@@");
			//alert(resp);
// listado			
			if(accion == "listado"){
				var r = resp.split("@@");
				if(r[0]==""){ 
					$('#encontrados').text("Fallos: 0"); 
				}else{ 
					$('#encontrados').text("Fallos: " + r[0]);
					$('#laLista').html(r[1]); 
					
					var A = $('<a>X</a>').addClass("split");
					A.attr("href","#");
					A.click(function () {
						$('#encontrados').empty();
						$('#laLista').empty();
						$(this).remove();
        			});
					$('#losAa').append(A);
					mejorarTabla();
				}				
			}//(accion=="listado")		
			
// elige			
			if(accion == "elige"){				
				var r = resp.split("@@"); //$fallo."@@".$sumarios;
				$('#esFallo').html(r[0]);
				$('#sonSumarios').html(r[1]);		
				//limpia("sonDatosF");
				//ocultaTodo();
				//$('esFallo').style.display = "block";
				//$('sonSumarios').style.display = "block";
			}
			
			
		},
			   
	});

	
	
	/*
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
				//$idF."@@".$tribunal."@@".$fecha."@@".$numero."@@".$caratula."@@".$juez."@@".$www."@@";
				//$ubicacion."@@".$falloencc;		
				ocultaTodo();
				var r = resp.split("@@");
				var idF = r[0];
				var tribunal = r[1];
				$('fecha').value = r[2];
				$('numero').value = r[3];
				$('caratula').value = r[4];
				$('juez').value = r[5];
				//$('tipo').value = r[5];
				$('www').value = r[6];
				$('ubicacion').value = r[7];
				$falloencc = r[8];
				$('sonDatosF').style.display = "block";
				$('bCancelarF').style.display = "inline";				
				var babmF = $('babmF');
				babmF.value = "Modificar";
				//alert("idF " + idF);
				//var ev = eval('babmF.onclick= function(){abmF("m",'+ idF+ ')}');
				babmF.onclick= eval(function(){abmF("m",idF)});
				//alert(ev);
				//alert(babmF);
				//return;
			}//accion=="editaF"			
			
			
			
			
			if(accion=="otraFecha"){				
				//$idF."@@".$tribunal."@@".$fecha."@@".$numero."@@".$caratula."@@".$juez."@@".$www."@@";
				//$ubicacion."@@".$falloencc;		
				ocultaTodo();
				var r = resp.split("@@");
				//var idF = r[0];
				var idF = "";
				var tribunal = r[1];
				//$('fecha').value = r[2];
				$('fecha').value = "";
				$('numero').value = r[3];
				$('caratula').value = r[4];
				//$('juez').value = r[5];
				$('juez').value = "";
				//$('tipo').value = r[5];
				////$('www').value = r[6];
				$('www').value = "";
				//$('ubicacion').value = r[7];
				$('ubicacion').value = "";
				//$falloencc = r[8];
				$falloencc = "";
				$('sonDatosF').style.display = "block";
				$('bCancelarF').style.display = "inline";				
				var babmF = $('babmF');
				//babmF.value = "Modificar";
				babmF.value = "Grabar";
				//alert("idF " + idF);
				//var ev = eval('babmF.onclick= function(){abmF("m",'+ idF+ ')}');
				babmF.onclick= eval(function(){abmF("a","")});
				//alert(ev);
				//alert(babmF);
				//return;
			}//accion=="otraFecha"			
			
			
			if(accion=="editaS" ){				
				//$idS."@@".$materia."@@".$todas."@@".$sumario."@@".$idF;
				var r = resp.split("@@");
				var idS = r[0];
				$('materia').value = r[1];
				$('lasVoces').innerHTML = r[2];
				$('texto').value = r[3];
				var idF = r[4];
				var babmS = $('babmS'); 
				//alert(babmS);
				babmS.value = "Modificar";
				//eval('babmS.onclick=function(){abmS("m",idF,idS)}');		
				babmS.onclick= eval(function(){abmS("m",idF,idS)});		
				//babmF.onclick= eval('function(){abmF("m",' + idF+ ')}');
				//alert(eval('function(){abmS("m",' + idF+ ',' + idS + ')}')); 
				
				$('sonSumarios').style.display = "none";
				$('sonDatosS').style.display = "block";
			}//(accion=="editaS")		
			
				
			if(accion=="listado"){
				var r = resp.split("@@");
				if(r[0]==""){
					$('encontrados').innerHTML = "Fallos: 0"; 
					$('laLista').innerHTML = ""
				}else{
					$('encontrados').innerHTML = "Fallos: "+ r[0]; 
					$('laLista').innerHTML = r[1];
				}
				
				
			}//(accion=="listado")		
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	*/
}