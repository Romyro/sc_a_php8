// JavaScript Document
//var sql = '';

//var buscando_loader = $('<div class="contiene_loader"><span class="loader"></span><br><span>Buscando, espere por favor...</span></div>');

function leerDatos(){
	
	$("#sql").empty();
	//sql = "";
	
	
	var valido = false;
	
	var parametro = "";
	
	var tesauro = elegidosT();
	if(tesauro != ""){
		valido = true;
	}

	var libre = $.trim($("#libre").val());
	libre = libre.replace(/^\s+|\s{2,}|\s+$/gm, ' ');
	if(libre != ""){
		$("#libre").val(libre);
		valido = true;	
	}
	
	var materia = $("#materia").val();
	if(materia != "0"){valido = true; } 
	
	var tribunal = document.getElementById('tribunal').value;
	//if ( tribunal == ""  || tribunal == "0") { tribunal = "SC"; }
	if(tribunal != "0"){valido = true; }
	
	var competencia = document.getElementById('competencia').value;
	if(competencia != ""){valido = true; }
	
	
	var expediente = $.trim($("#expediente").val());
	expediente = expediente.replace(/\./g,''); // sacar posibles puntos de miles
	$("#expediente").val(expediente);	
	if(expediente != ""){valido = true; }
		
	var partes = $.trim($("#partes").val());
	partes = partes.replace(/^\s+|\s{2,}|\s+$/gm, ' ');
	if(partes != ""){
		$("#partes").val(partes);
		valido = true;	
	}
		
	var preopinante = $.trim($("#preopinante").val());
	preopinante = preopinante.replace(/^\s+|\s{2,}|\s+$/gm, ' ');
	if(preopinante != ""){
		$("#preopinante").val(preopinante);
		valido = true;	
	}
	
	var cota = $("#cota").val();
	var fecha = $("#fecha").val();
	if(cota != "0"){
		if(fecha != ""){valido = true; }		
	} //alert("cota: " + $("#cota").val());
	//alert("fecha: " + fecha);
	
	
	var ubica = $("#ubica").val();
	var libro = $("#libro").val();
	var fojas = $("#fojas").val();
	if(ubica != "0"){
		if(libro!=""){valido = true; }
	}
	
	var norma = $("#norma").val();
	var numero = $("#numero").val();
	var articulo = $("#articulo").val();	
	
	if(norma != "0"){valido = true;
		//if(numero!=""){valido = true}
	}
		
	// var mostrar = $("#mostrar").val();
	
	
	//if(valido == true){		
		buscando_loader.style.display = "block"	
		//armarSql(tesauro,libre,materia,tribunal,expediente,partes,preopinante,cota,fecha,ubica,libro,fojas,norma,numero,articulo,mostrar);
		
		parametro+= "&tesauro=" +tesauro;
		parametro+= "&libre=" + encodeURIComponent(libre);	
		parametro+= "&materia=" + encodeURIComponent(materia);	
		parametro+= "&tribunal=" + encodeURIComponent(tribunal);
		parametro+= "&expediente=" + encodeURIComponent(expediente);
		parametro+= "&partes=" + encodeURIComponent(partes);
		parametro+= "&preopinante=" + encodeURIComponent(preopinante);
		parametro+= "&cota=" + encodeURIComponent(cota);	
		parametro+= "&fecha=" + encodeURIComponent(fecha);	
		parametro+= "&ubica=" + encodeURIComponent(ubica);	
		parametro+= "&libro=" + encodeURIComponent(libro);
		parametro+= "&fojas=" + encodeURIComponent(fojas);
		parametro+= "&norma=" + encodeURIComponent(norma);
		parametro+= "&numero=" + encodeURIComponent(numero);
		parametro+= "&articulo=" + encodeURIComponent(articulo);
		
		parametro+= "&tribu=" + encodeURIComponent(tribunal);
		parametro+= "&competencia=" + encodeURIComponent(competencia);
		//parametro+= "&mostrar=" + encodeURIComponent(mostrar);
//	}
	
	return parametro;
}


//function armarSql(tesauro,libre,materia,tribunal,expediente,partes,preopinante,cota,fecha,ubica,libro,fojas,norma,numero,articulo,mostrar){
function armarSql() {
	var mostrar = 10;		  
	
	if(tribu == ""){tribu = "SC"; }	

	var parametros = "funcion=armarSql";
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);
	parametros+= leerDatos();
//	parametros+= "&tesauro=" +tesauro;
//	parametros+= "&libre=" + encodeURIComponent(libre);	
//	parametros+= "&materia=" + encodeURIComponent(materia);	
//	parametros+= "&tribunal=" + encodeURIComponent(tribunal);
//	parametros+= "&expediente=" + encodeURIComponent(expediente);
//	parametros+= "&partes=" + encodeURIComponent(partes);
//	parametros+= "&preopinante=" + encodeURIComponent(preopinante);
//	parametros+= "&cota=" + encodeURIComponent(cota);	
//	parametros+= "&fecha=" + encodeURIComponent(fecha);	
//	parametros+= "&ubica=" + encodeURIComponent(ubica);	
//	parametros+= "&libro=" + encodeURIComponent(libro);
//	parametros+= "&fojas=" + encodeURIComponent(fojas);
//	parametros+= "&norma=" + encodeURIComponent(norma);
//	parametros+= "&numero=" + encodeURIComponent(numero);
//	parametros+= "&articulo=" + encodeURIComponent(articulo);
//	
//	parametros+= "&tribu=" + encodeURIComponent(tribu);
//	parametros+= "&mostrar=" + encodeURIComponent(mostrar);

	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/consultar.php',
		type:  'POST',
		beforeSend: function () {	
			//$("#esRespuesta").html(buscando_loader); 
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			buscando_loader.style.display = "none"				
			var resp = response; // can, sql
			resp = resp.trim();
			
			if ( resp.trim()!= "" ) {
				var re = resp.split("@@");					
				if(re[0] > 0){
					$("#sql").html(re[1]);
					buscar("1",re[0],mostrar);				
				} else {
					$("#esRespuesta").html("Sin Coincidencias"); 
					$("#sql").empty();
				}
				
			} else { 
				$("#esRespuesta").html("Sin Coincidencias"); 
				$("#sql").empty();
			}			
			
		},		
               
    });
}




function buscar(next_p,total,mostrar){
	
	var sql = $("#sql").text();
	
	var parametros =  "funcion=buscar";	
	parametros+= "&next_p=" + encodeURIComponent(next_p);	
	parametros+= "&total=" + encodeURIComponent(total);	
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);	
		
	parametros+= "&sql=" + encodeURIComponent(sql);	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/consultar.php',
		type:  'POST',
		beforeSend: function () {
			//$("#esRespuesta").html(buscando_loader); 
			buscando_loader.style.display = "block"	
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			buscando_loader.style.display = "none"			
			var resp = response; 			
			$("#esRespuesta").html(resp);	 
			$("#datosBuscar").css("display","none");
			$("#barraLateral").css("display","block"); 	
		},               
    });	
}


function volverConsulta(){
	$("#esRespuesta").empty();
	$("#sql").empty();
	$("#datosBuscar").css("display","block");
	$("#barraLateral").css("display","none"); 	
	
}

/*
function scrollToAnchor(aid){
    var aTag = $("a[id='"+ aid +"']");
    $('html,body').animate({scrollTop: aTag.offset().top},'slow');
}
*/