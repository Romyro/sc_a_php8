// JavaScript Document
function eligeInst(sT){//alert(sT);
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
			document.getElementById('sInstancia').value = re[0];	
			document.getElementById('nomtipo').value = re[1];
			var sT = document.getElementById('sTribunal').value;
//	alert("resp:"+resp);
			
//			cbiaInstancia();
			
			setTimeout('tribunales()',400);
			setTimeout('eligeT(sT)',800);
		}
	}
}

function eligeT(sT){
	document.getElementById('sTribunal').value=sT;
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
			
			document.getElementById('sonInstancias').innerHTML = resp;	
		}
	}
}

function cbiaTribunal(){
	if(document.getElementById('nomTri')){
		var sT = document.getElementById('sTribunal').value;
		tribuName(sT);		
	}else{return;}
}

function cbiaInstancia(){
	var inst = document.getElementById('sInstancia').value;
	//alert(inst); return;
	if(inst=="0"){
		var sel = '<select name="sTribunal" id="sTribunal">';
		sel+= '<option value="0">Seleccionar...</option>';
		sel+= '</select>';
		document.getElementById('celSala').innerHTML = "";
		document.getElementById('sonTribunales').innerHTML = "";
		//document.getElementById('sTribunal').disabled = true;
	}else{
		tribunales();
		//setTimeout(document.getElementById('sTribunal').disabled = false,1000)
	}
}



function tribunales(){
	var inst = document.getElementById('sInstancia').value;
	if(inst!="0"){
		if(inst=="SC"){document.getElementById('celSala').innerHTML = "Sala:";
		}else{document.getElementById('celSala').innerHTML = "Tribunal:"; }
		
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
			document.getElementById('sonTribunales').innerHTML = resp;	
		}
	}
}

function tribuName(sTribunal){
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
					document.getElementById('celSala').innerHTML = "Sala:";//nomTri+= " - " + sala;
				}else{
					document.getElementById('celSala').innerHTML = "Tribunal:";
					var circunscripcion = re[2];
					var circ = re[3];
					var breve = re[4];
					nomTri+= " - " + circ;
				}
				document.getElementById('nomTri').value = nomTri;				
			}
		}
	}
}
