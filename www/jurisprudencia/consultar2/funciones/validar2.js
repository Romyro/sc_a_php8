// JavaScript Document

function valida(t){
	$('bBusca').disabled = true;
	$('esSql').innerHTML = "";
	var parametros="funcion=armarSql";
	var valido = false;
	var instancia = "";	
	switch(t){
		case "SC": instancia = "SC"; break;
		case "CCI": instancia = "CC"; break;
		case "CCR": instancia = "CR"; break;
		case "CAC": instancia = "CA"; break;
		case "TPM": instancia = "CM"; break;
		case "LAB": instancia = "CT"; break;
		case "JCO": instancia = "CO"; break;
		case "JCI": instancia = "JC"; break;
		case "JQU": instancia = "JQ"; break;
		case "TTR": instancia = "TR"; break;		
		case "CAF": instancia = "CF"; break;
	}
	
	var tesauro = elegidosT(); //tesauro.js 
	if(tesauro!=""){valido=true; parametros+="&tesauro="+encodeURIComponent(tesauro); } 
	
	var libre = $F('libre'); 
	libre = libre.trim(); $('libre').value = libre;
	//if(libre!=""){valido=true;  parametros+="&libre="+encodeURIComponent(libre); }
	if(libre!=""){valido=true;  parametros+="&libre="+libre; }
	var materia = $F('materia') ;
	if(materia!="0"){valido=true; parametros+="&materia="+ materia; }	
	var tribunal = $F('tribunal');
	if(tribunal!="0"){
		valido=true; 
		var tri = tribunal.split("_");
		var num = tri[0];
		var circ = tri[1];
		instancia+=num;
		parametros+="&instancia="+encodeURIComponent(instancia); 
		parametros+="&circunscripcion="+encodeURIComponent(circ); 
	}else{
		if(instancia!="SC"){parametros+="&instancia="+encodeURIComponent(instancia)+"%"; }		
	}
	
	var expediente = $F('expediente');
	expediente = expediente.trim();
	if(expediente!=""){
		valido=true; 
		$('expediente').value = expediente;
		parametros+="&expediente="+encodeURIComponent(expediente); 
	}
	
	var partes = $F('partes');
	partes = partes.trim()
	if(partes!=""){
		$('partes').value = partes;
		valido=true; parametros+="&partes="+encodeURIComponent(partes); 
	}
	
	var preopinante = $F('preopinante');
	preopinante = preopinante.trim();
	if(preopinante!=""){
		$('preopinante').value = preopinante;
		valido=true; parametros+="&preopinante="+preopinante; }
	
	var cota = $F('cota'); var fecha = ""; 
	if(cota!="0"){		
		fecha = $F('fecha'); if(fecha!=""){valido=true; }
		parametros+="&cota="+encodeURIComponent(cota); 
		parametros+="&fecha="+encodeURIComponent(fecha); 
	}
	
	var ubica = $F('ubica'); 	
	var libro = document.getElementById('libro').value; //alert(libro);
	libro = libro.trim(); //alert(libro);
	if(libro!=""){
		var libro = completaCeros(libro,3);
		$('libro').value = libro;		
	}
	
	var fojas = $F('fojas');
	fojas = fojas.trim();
	if(fojas!=""){
		fojas = completaCeros(fojas,3);
		$('fojas').value = fojas;		
	}			
	if(libro=="" && fojas==""){
		$('ubica').value = "0"; ubica="0";
		$('libro').value = ""; $('libro').disabled = true; libro = "";
		$('fojas').value = ""; $('fojas').disabled = true; fojas = "";
	}		
	if(ubica!="0" && (libro!="" || fojas!="")){
		parametros+="&ubica="+ubica; 
		if(libro!=""){valido=true; parametros+="&libro="+libro; } 
		if(fojas!=""){valido=true; parametros+="&fojas="+fojas; }
	}
		
	var norm= $F('norma'); 	//alert(parametros); return;
	if(norm!="0"){				
		var nor = norm.split("_");
		var norma = nor[0]; 
		var desc = nor[1];
		var numley = nor[2]; numley = parseInt(numley);
		valido=true;
		parametros+="&norma="+norma; 
		parametros+="&numley=" + numley;
		var numero = $F('articulo');  //alert(numero); return;
		numero = numero.trim();
		if(numero!=""){numero = parseInt(numero); }
		if(numero==0){numero=""; $('numero').value = ""; }
		if(numero!=""){parametros+="&numero="+numero; }
		var articulo = $F('articulo'); articulo = articulo.trim();
		if(articulo!=""){articulo = parseInt(articulo); }
		if(articulo==0){articulo=""; $('articulo').value = ""; }
		if(articulo!=""){parametros+="&articulo="+articulo; }			
					
	}
	
	if(valido==true){
		cierraT(); //tesauro.js		
		parametros+="&t="+t; //alert(parametros); //return;
		//alert(t);
		armarSql(t,parametros) // buscar.js
	}else{
		$('sonDatos').style.display = "block";
		$('bBusca').disabled = false;
		alert("\nERROR: Ingresar Algún Dato.\n");
		$('libre').focus();
		return;
	}
}

function completaCeros(c,n){//c=cadena; n=longitud final
	//alert(c);
	var long = c.length;
	var t = n-long;
	var i=0;
	//alert(i);
	if(long==n){return c;}
	else{
		var agrega = "";
		for(i;i<t;i++){agrega+="0";}		
		c = agrega + c;
		return c;
	}	
}
