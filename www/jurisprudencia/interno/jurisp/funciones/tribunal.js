// JavaScript Document
function eligeInst(sT){//alert(sT + "linea2"); return;
	if(sT=='SC2@@1@@sc'){
		$('sInstancia').value = "SC";	
		$('nomtipo').value = "SUPREMA CORTE DE JUSTICIA";
		$('sonTribunales').innerHTML = '<select onchange="cbiaTribunal()" id="sTribunal" name="sTribunal"><option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripción</option></select>';		
		//var sT = $('sTribunal').value;
		return;
	}

	var parametros = "funcion=eligeInst";
	parametros+= "&sTribunal=" + encodeURIComponent(sT);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/tribunal.php";	//alert(parametros);	
		ajax.onreadystatechange=eEligeInst;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}			
}

function eEligeInst(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp);
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");			
			re = resp.split("@@");
			$('sInstancia').value = re[0];	
			$('nomtipo').value = re[1];
			var sT = $('sTribunal').value;
//	alert("resp:"+resp);
			
//			cbiaInstancia();
			
			setTimeout('tribunales()',400);
			setTimeout('eligeT(sT)',800);
		}
	}
}

function eligeT(sT){
	$('sTribunal').value=sT;
	return;
}

function instancias(){
	var parametros = "funcion=instancias";	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/tribunal.php";	//alert(parametros);	
		ajax.onreadystatechange=eInstancias;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eInstancias(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp);
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			
			$('sonInstancias').innerHTML = resp;	
		}
	}
}

function cbiaTribunal(){
	if($('nomTri')){
		var sT = $('sTribunal').value;
		tribuName(sT);		
	}else{return;}
}

function cbiaInstancia(){
	var inst = $('sInstancia').value;
	//alert(inst); return;
	if(inst=="0"){
		/*var sel = '<select name="sTribunal" id="sTribunal">';
		sel+= '<option value="0">Seleccionar...</option>';
		sel+= '</select>';*/
		$('celSala').innerHTML = "";
		$('sonTribunales').innerHTML = "";
		//return;
		//$('sTribunal').disabled = true;
	}else{
		tribunales();
		//setTimeout($('sTribunal').disabled = false,1000)
	}
}



function tribunales(){
	var inst = $('sInstancia').value;
	//alert(inst + "linea 101"); return;
	if(inst!="0"){
		if(inst=="SC"){
			/*$('celSala').innerHTML = "Sala:";
			$('sonTribunales').innerHTML = '<select onchange="cbiaTribunal()" id="sTribunal" name="sTribunal"><option value="0">Seleccionar</option><option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripción</option></select>';*/
			return;
			
		}else{
			$('celSala').innerHTML = "Tribunal:"; 
		}
		
		var parametros = "funcion=tribunal";
		parametros += "&instancia=" + inst;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/tribunal.php";	//alert(parametros);	
			ajax.onreadystatechange=eTribunales;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}				
	}
}

function eTribunales(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp);
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			$('sonTribunales').innerHTML = resp;	
		}
	}
}

function tribuName(sTribunal){
	//alert(sTribunal + "127"); return;
	if(sTribunal=='SC2@@1@@sc'){
		$('nomTri').value = "Suprema Corte de Justicia Sala 2";
		return;
	}
	
	
		var parametros = "funcion=esTribunal";
		parametros += "&sTribunal=" + sTribunal;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/tribunal.php";	//alert(parametros);	
			ajax.onreadystatechange=eTribuName;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}				
}

function eTribuName(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); //return;
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			// $juzgado."@@".$sala."@@".$circunscripcion."@@".$circ."@@".$breve."@@".$tipo_trib."@@".$bd;
			if(resp==""){alert("ERROR");
			}else{
				var re =  resp.split("@@");
				var nomTri = re[0];
				var sala = re[1];
				if(sala!=0){
					$('celSala').innerHTML = "Sala:";//nomTri+= " - " + sala;
				}else{
					$('celSala').innerHTML = "Tribunal:";
					var circunscripcion = re[2];
					var circ = re[3];
					var breve = re[4];
					nomTri+= " - " + circ;
				}
				$('nomTri').value = nomTri;				
			}
		}
	}
}


function buscaTri(){//alert("si"); return;
	var tipo = $('sInstancia').value;
	if(tipo!="0"){
		var parametros = "funcion=buscaTri";
		parametros += "&tipo=" + tipo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/tribunal.php";	
			//alert(parametros);	return;
			ajax.onreadystatechange=eBuscaTri;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{//(tipo!="0")
		$('sonJuzgados').innerHTML = "";		
	}//(tipo!="0")
}

function eBuscaTri(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);//re = resp.replace(/\r/g, "");//re = re.split("@");
		$('sonJuzgados').innerHTML = resp;			
	}
}
function seleccionaTri(){
	var tri = $('sTri').value;	
	//alert("tri: "+tri);//return;
	if(tri!=""){
		$('sTribunal').value = tri;
		//return;
		var parametros = "funcion=seleccionaTri";
		parametros += "&tri=" + tri;
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/tribunal.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eSeleccionaTri;	
			ajax.open("POST",url,true);	
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{//(tipo!="0")
	}		
}

function eSeleccionaTri(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		alert(resp);//re = resp.replace(/\r/g, "");//re = re.split("@");
		$('tribunal').value = resp;		
	}
}
