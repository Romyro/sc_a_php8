//--CREAR INSTANCIA AJAX

var patronNumero =/^(0|[1-9][0-9]*)$/;

function busFallo(id,bd){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?id="+id+"&bd="+bd+"&funcion=busFallo";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBusFallo;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBusFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		//alert(re);			
		var re = re.split("@");
		var id = re[0];
		var fallo = re[1];		
		var fecha = re[2];		
		var expediente = re[3];	
		var actor = re[4];
		var demandado = re[5];
		var objeto = re[6];
		var caratula = expediente + " - " + actor;
		if(demandado!=""){caratula = caratula + "  " + demandado;}
		if(objeto!=""){caratula = caratula + "  " + objeto;}
		var magistrados = re[7];
		var tribunal = re[8];		
		var tipo = re[9];	
		var libro = re[10];
		var fojas = re[11];
		if(libro!="A000" && libro!="S000"){
			var ubicacion = libro + "-" +fojas;
		}else{
			var ubicacion = "&nbsp;No Informada por el Tribunal de Origen.&nbsp;";		
		}
		var otros;
		otros = tipo;
		otros = otros + "&nbsp;&nbsp;" + ubicacion;
		var otros = otros + "&nbsp;&nbsp;<span class='gris'>Id:&nbsp;</span>"+ id;
		otros = otros + "&nbsp;&nbsp;<span class='gris'>Fallo:&nbsp;</span>"+ fallo;
		var final;
		inicio = '<p class="dato">';
		cuerpo = '<label>' + caratula + '</label><br>';
		cuerpo+= '<label class="gris">Fecha</label>' + fecha + '<br>';
		cuerpo+= '<label class="gris">Tribunal</label>' + tribunal + '<br>';
		cuerpo+= '<label class="gris">Ubicación</label>' + ubicacion + '<br>';		
		fin = '</p><hr>';
		cuerpo = inicio + cuerpo + fin;
		document.getElementById('elFallo').innerHTML = cuerpo;
		
	}
}
	

