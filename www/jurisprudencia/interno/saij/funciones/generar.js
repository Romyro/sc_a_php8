function sonAa(){
	var inicio = 2013;
	hoy = new Date();
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	var i = inicio;
	var s = $('aa');
	for(i=inicio;i<aa+1; i++){
		var option = document.createElement("option");
		option.text = i;
		option.value = i;
		s.add(option);
	} 
	s.selectedIndex = s.options.length - 1;
	return;
}


//ta:tabla: corte o carmaras - aa:año de la sentencia
//idf:sc_fallos.id, fa:sc_fallos.fallo, fe:sc_fallos.fecha
//nu:sc_fallos.expediente, ca:sc_fallos.actor, sa:sc_fallos.sala 
//ids:sc_sumarios.sumario 
//idsa:sc_saij.id_saij, nf:sc_saij.num_f, ns:sc_saij.num_s
function busca(ta,aa,idf,fa,fe,nu,ca,sa,ids,idsa,nf,ns){
	var parametros = "funcion=busca";
	parametros+="&ta=" + encodeURIComponent(ta);
	parametros+="&aa=" + encodeURIComponent(aa);
	parametros+="&idf=" + encodeURIComponent(idf);
	parametros+="&fa=" + encodeURIComponent(fa);
	parametros+="&fe=" + encodeURIComponent(fe);
	parametros+="&nu=" + encodeURIComponent(nu);
	parametros+="&ca=" + encodeURIComponent(ca);
	parametros+="&sa=" + encodeURIComponent(sa);
	parametros+="&ids=" + encodeURIComponent(ids);
	parametros+="&idsa=" + encodeURIComponent(idsa);
	parametros+="&nf=" + encodeURIComponent(nf);
	parametros+="&ns=" + encodeURIComponent(ns);
		
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;			
			$('esListado').innerHTML = resp; //return;
			//var r = resp.split("@@");
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}