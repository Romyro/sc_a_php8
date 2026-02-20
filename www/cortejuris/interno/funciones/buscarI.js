// JavaScript Document

function buscaI(dato){
	var parametros = "";	
	var Dato = dato.split("&");
	var lonD = Dato.length; //alert(lonD);
	for(i=0;i<lonD;i++){
		var par = Dato[i];
		var Par = par.split("=");
		parametros+= "&"+Par[0]+ "=" +encodeURIComponent(Par[1]);
	} //alert(parametros); return;
	if(parametros==""){alert("\nERROR INGESAR ALGÚN DATO.\n"); return; }
	else{var parametros = "funcion=buscaI" + parametros; }
	//alert(parametros); //return;	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp==""){
				if(document.getElementById('sonDatosI')){
					document.getElementById('sonDatosI').style.display = "block";		
					document.getElementById('hechos').focus();
				}
			}else{
				var re = resp.split("@@");
				if(re[0]=="ver"){
					document.getElementById('sonDatosI').style.display = "none";		
					document.getElementById('esRespuestaI').innerHTML = re[1];
				}//(accion=="ver")
				
				if(re[0]=="editar"){										//$idI."@@".$eda."@@".$sex."@@".$cap."@@".$ocu."@@".$eci."@@".$hij."@@".$mon."@@".$por."@@". $les."@@".$sec."@@".$lug."@@".$esp."@@".$obs;		
					var esRespuestaI = document.getElementById('esRespuestaI');
					borraHijos(esRespuestaI);
					document.getElementById('sonDatosI').style.display = "block";	
					document.getElementById('idI').innerHTML = re[1];
					document.getElementById('edad').value = re[2];
					document.getElementById('sexo').value = re[3];
					document.getElementById('capacitacion').value = re[4];
					document.getElementById('ocupacion').value = re[5];
					document.getElementById('estadocivil').value = re[6];
					document.getElementById('hijos').value = re[7];
					document.getElementById('monto').value = re[8];
					document.getElementById('porcentaje').value = re[9];
					document.getElementById('tipolesion').value = re[10];
					document.getElementById('secuelas').value = re[11];
					document.getElementById('lugar').value = re[12];
					if(re[12]!=""){
						verEspecifico("");
						if(re[13]!=""){document.getElementById('especifico').value = re[13]; }
					}
					document.getElementById('observaciones').value = re[14];
					document.getElementById('hechos').value = re[15];
				}//(re[0]=="editar")
			}//(resp=="")
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}