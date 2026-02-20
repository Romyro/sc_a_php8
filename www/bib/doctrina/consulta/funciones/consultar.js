
function rebuscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial){
//	alert(busqueda);
//	alert(formato); //return;
//	alert(forma);
//	alert(dato);
//	alert(aaaa); 
//	alert(titulo);
//	alert(apellido);
//	alert("reb editorial: " + editorial); return;
	limpiar();
	$('#sBusqueda').val(busqueda);
	
	cambiaBusqueda();
	
	$('#sUbica').val(formato);
	$('#sForma').val(forma);
	$("#dato").val(dato);
	$('#sA').val(aaaa);
	$('#tit').val(titulo);
	$('#ape').val(apellido);
	//$('editorial').value = editorial;
	// PARCHE busqueda bases uni_webU y uni_webT 
	//if(dato < 1000000){ } 
	//Fin Parche
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial);
}


function buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial){
	//alert("busqueda: " + busqueda);
//	alert("fomato: " + formato);
//	alert("forma: " + forma);
//	alert("dato: " + dato);
//	alert("aaaa: " + aaaa); 
//	alert("titulo: " + titulo);
//	alert("apellido: " + apellido);
//	alert("editorial: " + editorial); //return;
//	$('#esRespuesta').html("Buscando...."); return;
	//https://stackoverflow.com/questions/5004233/jquery-ajax-post-example-with-php
	var parametros = "funcion=buscar";
	parametros+= "&busqueda=" + encodeURIComponent(busqueda);
	parametros+= "&formato=" + encodeURIComponent(formato);	
	parametros+= "&forma=" + encodeURIComponent(forma);	
	parametros+= "&dato=" + encodeURIComponent(dato);
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&titu=" + encodeURIComponent(titulo);
	parametros+= "&apel=" + encodeURIComponent(apellido);
	parametros+= "&edit=" + encodeURIComponent(editorial);
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/consultar.php',
		type:  'POST',
		beforeSend: function () {
			$("#esRespuesta").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			
			var resp = response; 
			var r = resp.split("@@");
			
			$("#esRespuesta").html(r[0]);
			
			
			preparaEnlace(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,r[1]);	
			scrollToAnchor('respuesta');
		},
               
    });

	
	
	
}




function eligeUnidad(o){
	var inventario = (o.id).slice(1,(o.id).length);	//alert("inv.: " + inventario);	
	
	var us = "us" + inventario; // unidad seleccionada o no 	
	var u = "#" + us;
	
	if($(o).is(':checked') ){// alert("Seleccionado");		
		
		if($(u).length == 0){ // NO EXISTE EN LA SELECCION
			var ust = ""; // unidad seleccionada o no titulo
			var titulo = "#t" + inventario
			if($(titulo)){ust = $(titulo).text(); }			
			var usa = ""; // unlidad seleccionada o no autor
			var autor =  "#au" + inventario;
			if($(autor)){usa= $(autor).text(); }			
			var usu = "" // unidad seleccionada o no ubicacion
			var ubicacion =  "#ubi" + inventario;
			if($(ubicacion)){usu = $(ubicacion).text(); }		
			var usaa = ""; // unidad seleccionada o no año
			var aaa = "#aa" + inventario;
			if($(aaa)){usaa = $(aaa).text(); }			
			var usto = ""; // unidad seleccionada o no tomo
			var tomo = "#to" + inventario;
			if($(tomo)){usto = $(tomo).text(); }			
			var usre = ""; // unidad seleccionada o no revista
			var revista = "#rev" + inventario;
			if($(revista)){usre = $(revista).text(); }
			
			//var aux01 = armaUnidadSeleccion(us,inventario,ust,usa,usu,usaa,usto,usre);
			//$("#Seleccion_Sa").html(aux01);
			
			
			if(usu > 0){
				$("#Seleccion_Li").append(armaUnidadSeleccion(us,inventario,ust,usa,usu,usaa,usto,usre)); 
			}else{				
				$("#Seleccion_Sa").append(armaUnidadSeleccion(us,inventario,ust,usa,usu,usaa,usto,usre));
			}
				
		}		
		
    }else{
		$(u).remove(); 
		
		var aux = document.getElementById("u"+inventario).getElementsByClassName("chkT");
		for(var i=0; i < aux.length; i++){
			var cheq = aux[i];
			$(cheq).prop("checked", false);
		}
		
	}
	
	//var c = $(".sel");
	//$('#canSel').text(c.length);
	
	verificaSeleccion();
}



function armaUnidadSeleccion(us,inventario,ust,usa,usu,usaa,usto,usre){
	// ust: titulo; usa: autor; usu: ubicacion; usaa: año; usto: tomo; usre: revista
	
	var uni = $('<div class="sel"></div>'); // uni: unidad seleccionada
	uni.attr("id",us);
	
	// inventario | ubicacion
	if(inventario > 0 && usu != ""){		
		var d = $('<div class="row"></div>');
		uni.append(d);
		
		var d1 = $('<div class="c90 izq"></div>');
		d.append(d1);
		
		var d2 = $('<div class="c10 der"></div>');
		d.append(d2);
		
		
		var ii = $('<i class="fas fa-trash-alt"></i>');
		ii.click(
			function(){
				 var s = "#" + us;
				 $(s).remove();
				 var cheq = "c" + inventario; //alert(cheq);
				 if(document.getElementById(cheq)){
					 cheq = "#" + cheq;
					 $(cheq).prop("checked", false);
					 var aux = document.getElementById("u"+inventario).getElementsByClassName("chkT");
					 for(var i=0; i < aux.length; i++){
						var cheq2 = aux[i];
						$(cheq2).prop("checked", false);
					 }
				 }				 
				 verificaSeleccion();
			} //function
		) // click	
		d2.append(ii);
		
		// título, tomo, 
		if(ust!=""){
			var aux_titulo = ust;
			if(usto!=""){aux_titulo+= " - Tomo " + usto; }
			var p = $('<p class="ust"></p>').text(aux_titulo);		
			d1.append(p);			
		} // ust!=""
		
		// revista, año
		if(usre!=""){
			var p = $('<p></p>');				
			var span = $('<span class="eti"></span>').text("Revista: ");
			p.append(span);
			var span = $('<span class="usre"></span>').text(usre);
			p.append(span);
				
			if(usaa!=""){
				span.append("&nbsp;/&nbsp;" );
				span.append(usaa); 
				p.append(span);
			}				
			uni.append(p);
		} // usre!=""		
		
		// autor
		if(usa!=""){
			var p = $('<p><span class="eti">Autor: </span><span class="usa">' + usa + '</span></p>' );
			//d1.append(p);
			uni.append(p);
		}	
		// inventario, ubicacion
		var p = $('<p></p>');
		var span1 = $('<span class="eti">Inv.: </span><span class="usi">' + inventario + '</span> '); 
		p.append(span1);
		var span2 = $('<span class="eti">&nbsp;&nbsp;|&nbsp;&nbspUbi.: </span><span class="usu">' + usu + '</span>');
		p.append(span2);
		uni.append(p);		
		
		
	} //inventario > 0 && usu != ""
	

	
	return uni;
}


function armaTemaSeleccion(invpag,inventario,pagina,ustt){
	
	var d = $('<div class="pag"></div>');
	var aux = "p"+ invpag;
	d.attr("id",aux);
	
	
	var dr = $('<div class="row"></div>');
	d.append(dr);
	
	var d1 = $('<div class="c90 izq"></div');
	dr.append(d1);
	
	//var d2 = $('<div class="c75 izq"></div');
	//dr.append(d2);
	
	var d3 = $('<div class="c10 izq"></div>'); 
	dr.append(d3);
	
	var p = $('<p><span class="eti">p. </span><span class="usp">' + pagina + ' </span></p>');
	d1.append(p);		
	
	var espacios = 7;
	var dif = espacios - parseInt(pagina.length);
	var esp = ".";
	if(dif > 0){
		var span = $('<span></span>'); 
		for(var s=0; s < dif; s++){
			esp+=".";
		}
		span.text(esp);
		p.append(span);
	}
	
	
	var span = $('<span class="ustt"></span>');
	//p.attr("title",ustt);
	p.append(span);
	var ustt2 = capitalizeFirstLetter(ustt.toLowerCase() );
	span.text(ustt2);
	
	var ii = $('<i class="fas fa-minus-square"></i>');
	ii.click(
		function(){
			 var s = "#" + aux;
			 $(s).remove();
			 var cheq = "c" + invpag; //alert(cheq);
			 if(document.getElementById(cheq)){
				 cheq = "#" + cheq;
				 $(cheq).prop("checked", false);
			 }
			 verificaSeleccion();
		}
	)
	d3.append(ii);
	
	

	return d;
}


function eligeTema(ob){	
	
	var usp =  ob.id; // ust = unidad selección pagina
	var invpag = (ob.id).slice(1,(ob.id).length);
	var ipa = "#p" + invpag;
	var UT = usp.split("_");
	var pag = UT[1]; //alert(pag);
	var inventario = UT[0].slice(1,UT[0].length);
		
	var ustt = "" //unidad seleccionada tema 
	var tema = "#tt" + inventario + "_" + pag;
	if($(tema)){ustt = $(tema).text(); }	
		
	var us = "us" + inventario; // unidad seleccionada padre de la pagina actual
	var u = "#" + us;
	
	if($(ob).is(':checked') ){		
		if(!document.getElementById(us)){ // NO esta previamente seleccionado el padre o sea la unidad
			//seleccionar padre
			var ch = "#c" + inventario;
			$(ch).prop("checked",true);
			var o = document.getElementById("c" + inventario);
			eligeUnidad(o);
		}
				
		if(!document.getElementById("p"+invpag)){
			$(u).append(armaTemaSeleccion(invpag,inventario,pag,ustt));		
			//$(ipa).remove(); 
		}
		
	}else{
		if(document.getElementById("p"+invpag)){
			$(ipa).remove();
			//var c =  "c" + invpag;
			//c.prop("checked",false);
		}
	}
	
	verificaSeleccion();
	
	
}


function esTemario(t,inventario){
	alert("funcion: esTemario DESHABILITADA");

}

function elEstado(t,idC,idP){
	alert("funcion: elEstado DESHABILITADA");
}

function capitalizeFirstLetter(string){
	//string = string.toLowerCase();
	return string.charAt(0).toUpperCase() + string.slice(1);
}