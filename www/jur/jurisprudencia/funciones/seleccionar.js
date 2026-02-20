function eligeFS(o){
	
	var id = (o.id); //alert(id);
	var fs = id.split("_");
	
	var tabla = fs[1]; //alert("tabla: " + tabla);
	var fallo = fs[2]; //alert("fallo.: " + fallo);	
	var sumario = fs[3]; // alert("sumario: " + sumario);
		
	var fallo_existe = false;
	var sumario_existe = false;
	var sel_fallo = "#selF_" + tabla + "_" + fallo;		
	var sel_sumario = "#selS_" + sumario;
	
	
	if( $(o).is(':checked') ) {	
		
		if($('#sonElegidos').find(sel_fallo).length){ 
			fallo_existe = true;         
        }else{ 			
			fallo_existe = crear_selFallo('#sonElegidos',tabla,fallo,sumario);		
        } 
			
		if(fallo_existe == true){
			// ¿ Existe en div#sonElegidos div#selfallo el sumario selS + sumario" ?	
			if($(sel_fallo).find(sel_sumario).length){
           		sumario_existe = true;
        	}else{
            	sumario_existe = crear_selSumario(sel_fallo,tabla,fallo,sumario);	
				if(sumario_existe == false){
					alert("Error al crear sumario seleccionado");
				} // 				
			}			
		} // (fallo_existe == true)
		
		
			
	} else {
		//alert(" NO Seleccionado");			
		
		//¿existe el fallo en los seleccionados?
		if($('#sonElegidos').find(sel_fallo).length){ 
			//existe el sumario en los seleccionado ?
			if($(sel_fallo).find(sel_sumario).length){
				$(sel_sumario).remove();
			
			}
			
			var hijos = $(sel_fallo).children().length;
			//var hijos = $(sel_fallo).find("fichas").length;
			if ( hijos == 2) { $(sel_fallo).remove(); }
		}		
		
	} // $(o).is(':checked') )
	
	botonSeleccionados();
	
}


function crearDatosF(tabla,idfal,idsum){
	var D = ["expte","fecha","trib","juez","ubi","enlace"];
	
	var d_exp = "";
	var d_fec = "";
	var d_tri = "";
	var d_jue = "";
	var d_ubi = "";
	var d_enl = "";
	
	
	var padre = "#" + tabla + "_" + idfal + "_" + idsum;
	
	var datosF = "";
	
	var i = 0;
	for ( i = 0; i < D.length; i++){
		var selector = padre + " ." + D[i]; 
		var cont = $(selector).html();
		switch(D[i]){
			case "expte":  d_exp = cont; break;			
			case "fecha":  d_fec = cont; break;
			case "trib":   d_tri = cont; break;
			case "juez":   d_jue = cont; break;
			case "ubi":    d_ubi = cont; break;	
			case "enlace": d_enl = cont; break;			
		} // switch			
	} // for
	
	
	datosF = '<a href="javascript:void(0)" class="noelige" onclick="noeligeF(this)" title="Eliminar fallo" ><i class="fa-solid fa-trash-can"></i></a>';
	datosF+= '<div class="causaS">';
		datosF+= '<div class="row"><div class="c100">';
		datosF+=  d_exp + '<br>' + d_fec + '<br>' + d_tri + "<br>" + d_jue + "<br>";
		if(d_ubi != ""){datosF+= d_ubi + "<br>"; }
		//if(d_enl != ""){datosF+= d_enl; }
		datosF+= '</div></div>';
	datosF+= '</div>';
	
	
	//datosF = '<div>' + d_exp + '<br>' + d_fec + '<br>' + d_tri + "<br>" + d_jue + "<br>" + d_ubi + "<br>" + d_enl + '</div>';
	return datosF;
	
	
}


function crear_selFallo(destino,tabla,idfal,idsum){	
	var div = '<div id="selF_' + tabla + "_" + idfal + '" class="selfs"></div>';
	$(destino).append(div);
	// Verifica creación correcta
	var neoF = "#selF_" + tabla + "_" + idfal;
	if($(destino).find(neoF).length){ 
		$(neoF).append(crearDatosF(tabla,idfal,idsum));
		return true;
	}else{ return false; }	
}


function crear_selSumario(destino,tabla,idfal,idsum){
	//alert("self= " + destino)	
	var div = '<div id="selS_' + idsum + '" class="fichaS"></div>';
	$(destino).append(div);
	// Verifica creación correcta
	var neoS = "#selS_" + idsum
	if($(destino).find(neoS).length){ 
		$(neoS).append(crearDatosS(tabla,idfal,idsum));
		return true; 
	} else{ return false; }	
}



function crearDatosS(tabla,idfal,idsum){
	var D = ["materia","voces","texto"];
	
	var d_mat = "";
	var d_voz = "";
	var d_tex = "";
		
	var padre = "#" + tabla + "_" + idfal + "_" + idsum;
	//alert("padre " + padre); 
	var datosS = "";
	
	var i = 0;
	for ( i = 0; i < D.length; i++){
		var selector = padre + " ." + D[i]; 
		var cont = $(selector).html();
		switch(D[i]){
			case "materia": d_mat = cont; break;			
			case "voces":   d_voz = cont; break;
			case "texto":   d_tex = cont; break;	
		} // switch			
	} // for
	
	//datosS+= '<div class="row"><div class="c100 der">';
		datosS+= '<a href="javascript:void(0)" class="noelige" onclick="noeligeS(this)" title="Eliminar este sumario"><i class="fa-solid fa-trash-can"></i></a>';
	//datosS+= '</div></div>';
	datosS+= '<div class="row"><div class="c100">';
		datosS+= d_mat + '<br>' + d_voz + '<br>' + d_tex;
	datosS+= '</div></div>';
	
	return datosS;
	
}


function noeligeF(o){
	var padreF = o.parentElement.id;
	//alert(padreF);
	var F = padreF.split("_");
	var f = F[1] + "_" + F[2];
	var ss = document.getElementById(padreF).getElementsByClassName("fichaS");	
	var i = 0;
	for ( i = 0; i < ss.length; i++){
		var sid = ss[i].id;
		var s = sid.split("_")[1]
		var checkOrigen = "#c_" + f + "_" + s;
		$(checkOrigen).prop( "checked", false );
	}
		
	document.getElementById(padreF).remove();
	
	var h = document.getElementById('sonElegidos').hasChildNodes()
	if(h==false){
		$("#esSeleccion").css("display","none");
		botonSeleccionados()
	}
}


function noeligeS(o){ 
	var padreS = o.parentElement.id; //alert(padreS);  
	var s = padreS.split("_")[1];
		
	var padreF = document.getElementById(padreS).parentElement.id; //alert(padreF); //return;
	var F = padreF.split("_");
	var f = F[1] + "_" + F[2];		
	document.getElementById(padreS).remove();
	var checkOrigen = "#c_" + f + "_" + s;
	
	$(checkOrigen).prop( "checked", false );
	
	hijosF(padreF);
	
	
}


function hijosF(fid){
	//alert(fid); //return;
	var f = document.getElementById(fid); 
	var ss = f.getElementsByClassName("fichaS");	//alert(ss.length); return;
	if ( ss.length == 0 ){
		f.remove(); 
		var h = document.getElementById('sonElegidos').hasChildNodes()
		if(h==false){$("#esSeleccion").css("display","none");}
	}
	botonSeleccionados();
}




function botonSeleccionados(){
	
	if ( document.getElementById("sonElegidos").hasChildNodes() ) {
		
		$( "body" ).on("click", "#b_seleccion",function(){
			$("#esSeleccion").css("display","block");
		})
		
		$("#b_seleccion").css("color","#FFF");
		$("#b_seleccion").css("cursor","pointer");
		$("#b_seleccion").on("mouseover",function(){
			$( this ).css( "left", "0" );
			$( this ).css( "text-align", "left" );
			$( this ).text("Selección");
		});
		
		$("#b_seleccion").on("mouseleave", function() {
			$( this ).css( "left", "-70px" );
			$( this ).css( "text-align", "right" );
			$( this ).html( '<i class="far fa-eye"></i>' );
			
		});
		
		$("#bJuSel").css("display","inline-block");
		
					
	} else {
		$("#b_seleccion").css("color","#CCC");
		$( "body" ).off("click", "#b_seleccion");
		$("#b_seleccion").on("mouseover",function(){
			$( this ).css( "left", "-70px" );
			$( this ).css( "text-align", "right" );
			$( this ).html( '<i class="far fa-eye"></i>' );
		});
		
		$("#bJuSel").css("display","none");
	}
	//if ( document.getElementById("sonElegidos").hasChildNodes() ) {}
}




function vaciarSel(){
	$('#sonElegidos').empty();
	$("#esSeleccion").css("display","none");
	var T = document.getElementById("esRespuesta").getElementsByClassName("chk_fs");
	var i = 0;
	for (i=0; i < T.length; i++ ){
		T[i].checked = false;
	}
	
	var enlace_ver = document.getElementById("context_ver");
	enlace_ver.setAttribute("data-action", "nohabil");
	enlace_ver.className = "context-menu__nohabil";
	botonSeleccionados();
}



function tempImprimir(id,clase){
	
	$("body").append('<div id="temporal"></div>');
	
	var o;
	var temp = "";
	
	var temporal = document.getElementById("temporal");
	
	if ( id !== "" && clase === "" ) { o = document.getElementById(id); } 		
	if ( id === "" && clase !== "" ) { o = document.getElementsByClassName(clase); }
	
	
	if ( id == "sonElegidos" ){
		var F = o.getElementsByClassName("selfs");
		var canF = F.length; 
		var i = 0;	
		for ( i = 0; i < canF; i++ ){
			var causa =  F[i].getElementsByClassName("causaS")[0].innerHTML;
			causa = limpiarTags(causa);			
			temp+= '<div style="border-top:2px solid #000000; width:100%; background-color:#000;"></div><br>' + causa + '<br><br>';			
			
			var S =  F[i].getElementsByClassName("fichaS");
			var canS = S.length;			
			var j = 0; 
			
			for ( j = 0; j < canS; j++ ){		
				var sum = S[j].innerHTML;
				sum = limpiarTags(sum);
				temp+= sum + '<br><br>';		
			} // for j
			
		} // for i
		
		temporal.innerHTML = temp;
		
	} // id == "sonElegidos"
	
	if ( clase == "ficha" ) {
		var F = o;
		var canF = F.length;  //alert(canF)
		var i = 0;	
		
		for ( i = 0; i < canF; i++ ){
			//temp+= '<div style="border-top:2px solid #000000; width:100%; background-color:#000;"></div><br>';
			temp+= '<div style="border-top:2px solid #000000; width:100%; padding: 15px 0; font-family:Arial, Helvetica, sans-serif; font-size:14px">';
			
				var materia = F[i].querySelector("div.materia").innerHTML;			
				temp+= materia + '<br><br>';
				
				var voces = F[i].querySelector("div.voces").innerHTML;
				temp+= voces + '<br><br>';
				
				var texto = F[i].querySelector("div.texto").innerHTML;
				temp+= texto + '<br><br>';
				
				temp+= '<div style="font-size:small">';
					var expte = F[i].querySelector("div.expte").innerHTML;
					temp+= expte + '<br>';
					
					var fecha = F[i].querySelector("div.fecha").innerHTML;
					temp+= fecha + '<br>';
					
					var trib = F[i].querySelector("div.trib").innerHTML;
					temp+= trib + '<br>';
					
					var juez = F[i].querySelector("div.juez").innerHTML;
					temp+= juez + '<br>';
					
					var ubi = F[i].querySelector("div.ubi").innerHTML;
					if ( ubi !== "" ){ temp+= ubi + '<br>'; }
				temp+= '</div>';
				
			temp+= '</div>';
		} // for i
		
		temporal.innerHTML = temp;
		window.scrollBy(0, -50);
		$("body").addClass("stop-scrolling");
		
	} // clase == "todasfichas"
	
	
	
	$("#temporal").printThis({
  		importCSS: false,
  		header: "JURISPRUDENCIA"
	});
	
	setTimeout(function () {	
		$("#temporal").empty();
		if ( clase == "ficha" ) {
			$("body").removeClass("stop-scrolling");
			window.scrollBy(0, 50);
		}		
	}, 6000); // Execute something() 6 second later
}

function limpiarTags(t){
	// tag <div>
	var div = new RegExp('<'+'div'+'[^><]*>|<.'+'div'+'[^><]*>','g');
	t  = t.replace(div, '');
	// tag <span>
	var span = new RegExp('<'+'span'+'[^><]*>|<.'+'span'+'[^><]*>','g');
	t  = t.replace(span, ' ');
	// tag <a>
	var a = new RegExp('<'+'a'+'[^><]*>|<.'+'a'+'[^><]*>','g');
	t  = t.replace(a, '');
	// tag <i>
	var i_tag = new RegExp('<'+'i'+'[^><]*>|<.'+'i'+'[^><]*>','g');
	t  = t.replace(i_tag, '');
	
	return t;
}