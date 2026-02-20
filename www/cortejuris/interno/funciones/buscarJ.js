// JavaScript Document

function buscaJ(dato){
	var parametros = "";	
	var Dato = dato.split("&");
	var lonD = Dato.length; //alert(lonD);
	for(i=0;i<lonD;i++){
		var par = Dato[i];
		var Par = par.split("=");
		parametros+= "&"+Par[0]+ "=" +encodeURIComponent(Par[1]);
	} //alert(parametros);// return;
	if(parametros==""){alert("\nERROR INGESAR ALGÚN DATO.\n"); return; }
	else{var parametros = "funcion=buscaJ" + parametros; }
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarJ.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;
			//$fallo."@@".$sumarios."@@".$hechos."@@".$reclamantes
			var r = resp.split("@@");
			if(r[0]!=""){
				if(document.getElementById('sonDatosF')){
					document.getElementById('sonDatosF').style.visibility = "hidden"; 
					document.getElementById('sonDatosF').style.display = "none"; 
				}
				if(document.getElementById('esFallo')){
					document.getElementById('esFallo').style.visibility = "visible";
					document.getElementById('esFallo').style.display = "block";
					
				}
				
				if(document.getElementById('elFallo')){
					document.getElementById('elFallo').innerHTML = r[0];
				}
//				if(document.getElementById('sonSumarios')){
				if(document.getElementById('sonSumarios')){					
					document.getElementById('sonSumarios').style.visibility = "visible"; 
					document.getElementById('sonSumarios').style.display = "block"; 
					document.getElementById('losSumarios').innerHTML = r[1];					
				}
				
				if(document.getElementById('elHecho')){
					if(r[2]!=""){
						document.getElementById('elHecho').innerHTML = r[2]; 
						var boton = document.getElementById('b_agregarI');
						boton.value = "Agregar Reclamante";
						eval('boton.onclick= function(){cargarR()}')
					}
					else{
						var boton = document.getElementById('b_agregarI');
						boton.value = "Agregar Hechos";
						eval('boton.onclick= function(){cargarH()}')
					}
				}
				
				if(document.getElementById('losReclamantes')){
					document.getElementById('losReclamantes').innerHTML = r[3];
				}
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}
