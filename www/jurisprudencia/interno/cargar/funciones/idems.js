
function idemSumario(){
	document.fMenu.action = "idems.php";
	document.fMenu.submit();
}
/*
function buscarEsFallo(id,bd){
	//alert("id: "+id);
	//alert("bd: "+bd);
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaFallo.php?id="+id+"&bd="+bd+"&funcion=busFallo";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscarEsFallo;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBuscarEsFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert("resp:\n" + resp);		
		var bd = document.getElementById('hBd').value;				
		var aux
		switch(bd){
			case "SC": aux = "SC"; break
			case "CC": aux = "CCI"; break;
			case "CCI": aux = "CCI"; break;
			case "LAB": aux = "CCI"; break;
			case "CCR": aux = "CCI"; break;
			case "TPM": aux = "CCI"; break;
			case "JCO": aux = "CCI"; break;
			case "JCI": aux = "JC"; break;
			case "JC": aux = "JC"; break;
		}
		bd=aux;  
		var re = resp.split("@");
		var dId = re[0];
		dId = dId.replace(/\n/g, "");
		//alert("dId:"+dId);
		//document.getElementById('dId').innerHTML = "<span class='gris'>Id:&nbsp;</span>"+ dId;
		var dFallo = re[1];	
		//document.getElementById('dFallo').innerHTML = "<span class='gris'>Fallo:&nbsp;</span>"+ dFallo;
		var dFecha = re[2];
		document.getElementById('dFecha').innerHTML = dFecha;
		
		var dExpediente = re[3];	
		var dActor = re[4];
		var dDemandado = re[5];
		var dObjeto = re[6];
		var dCaratula = dExpediente + " - " + dActor;
		if(dDemandado!=""){dCaratula = dCaratula + "  " + dDemandado;}
		if(dObjeto!=""){dCaratula = dCaratula + "  " + dObjeto;}
		document.getElementById('dCaratula').innerHTML = dCaratula;
		
		var dMagistrados = re[7];
		document.getElementById('dMagistrados').innerHTML = dMagistrados;
		
		var dTribunal = re[8];		
		document.getElementById('dTribunal').innerHTML = dTribunal;
		
		var dTipo = re[9];
		alert("dTipo: "+dTipo);
		//document.getElementById('dTipo').innerHTML = "<span class='gris'>Resolución:&nbsp;</span>" + dTipo;
		var dLibro = re[10];
		var dFojas = re[11];
		if(dLibro!="A000" && dLibro!="S000"){
			var dUbicacion = "<span class='gris'>Ubicación:&nbsp;</span>&nbsp;Libro:&nbsp;" + dLibro + "-" + dFojas;
		}else{
			var dUbicacion = "<span class='gris'>Ubicación:&nbsp;</span>&nbsp;No Informada por el Tribunal de Origen.&nbsp;";		
		}
		var dOtros;
		dOtros = dTipo;
		dOtros = dOtros + "&nbsp;&nbsp;" + dUbicacion;
		var dOtros = dOtros + "&nbsp;&nbsp;<span class='gris'>Id:&nbsp;</span>"+ dId;
		dOtros = dOtros + "&nbsp;&nbsp;<span class='gris'>Fallo:&nbsp;</span>"+ dFallo;
		
		document.getElementById('dOtros').innerHTML = dOtros;
		var dLink = re[12];
		//alert(dLink);
		if(dLink==0){
			var parametros = 'javascript:cargaFallo('+dId + ',' + '"' + bd + '")';
			var mostrar = "<a href='" + parametros +"' style='text-decoration:underline; font-weight:bold;'>Cargar Fallo Completo</a>&nbsp;&nbsp;&nbsp;";			
		}
		else{
			if(dLink==1){ 
				var parametros = 'javascript:verFallo('+dId + ',' + '"' + bd + '")';
				var mostrar = "<a href='" + parametros +"' style='text-decoration:underline; font-weight:bold;'>Fallo Completo</a>&nbsp;&nbsp;&nbsp;";
			}
		}
		
		//var linkModificaFallo = 'javascript:modificaFallo('+dId + ',' + '"' + bd + '")';
		var linkModificaFallo = "<a href='falloModifica.php?id="+dId+"&bd="+bd+"' style='text-decoration:underline; font-weight:bold;'>Modificar Datos Fallo</a>&nbsp;&nbsp;&nbsp;";
		document.getElementById('dLink').innerHTML = linkModificaFallo + "&nbsp;&nbsp;&nbsp;&nbsp;" +mostrar;	
		//Mandar fallo para buscar sumario/s
		//var dFallo=re[13];
		//alert("fallo: "+dFallo);
		document.getElementById('hFallo').value = dFallo;
		buscaSumario(dFallo);
	}
}
*/
