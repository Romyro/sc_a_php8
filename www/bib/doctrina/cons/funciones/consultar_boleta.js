var Encabeza = new Array("Inv._c10 cen","Ubi._c10 cen","Unidad_c75 izq"," _c05 der");

function armaEncabeza(des){ // des = destino
	  	//<div class="row encabeza">
//        	<div class="c10 cen">Inv.</div>
//            <div class="c10 cen">Ubi.</div>
//            <div class="c75 izq">Unidad</div>
//            <div class="c05 der"></div>
//        </div>
		
	
	
	var div = document.createElement("div");
	div.setAttribute('class','row encabeza');	
	
	var i = 0;
	for(i=0; i < Encabeza.length; i++){
		var E  = Encabeza[i].split("_");		
		var d = document.createElement("div");
		d.setAttribute('class',E[1]);		
		var t = document.createTextNode(E[0]); 
		d.appendChild(t);
		div.appendChild(d);		
	} // for
	
	$(des).appendChild(div);
	return;

}



function eligeTema(o){	
	var sel = $(o.id).checked; //alert(sel);	
	var ut =  o.id; // ut = unidad temapág
	
	var UT = ut.split("_");
	var pag = UT[1];
	var inventario = UT[0].slice(1,UT[0].length);
		
		 
	var u = "u" + inventario;
	var Inp = $(u).getElementsByTagName("input");
	
	var padre = "c" + inventario;
	
	if(Inp.length==2){$(padre).checked = sel; }
	
	if(Inp.length > 2){
		var si = 0;
		var i = 0;
		for(i=0; i < Inp.length; i++){
			if(Inp[i].type == 'checkbox'){
				if(Inp[i].className  == 'chkT ' + inventario){
					if(Inp[i].checked == true){si++; }
				}
			}	
		} // for
				
		if(si == 0){$(padre).checked = false; }
		if(si > 0){$(padre).checked = true; }		
	} // if
	
 	
	
	
	
	
	var selUni = "s" + inventario;		
	if(sel == true){
		if(!$(selUni)){
			var c = "c" + inventario;
			var obj = $(c);
			eligeUnidad(obj);
		}
		var tem = "";
		var tema = "tt" + inventario + "_" + pag;
		if($(tema) && $(tema).innerText != ""){tem = $(tema).innerText; }	
		var destino = "sT" + inventario;
		paginaBoleta(inventario,tem,pag,destino,"crear");		
	}else{
		//if($(selUni)){$(selUni).parentNode.removeChild($(selUni));	}
	}
	
	
	
	//armaSeleccion(inventario,'',pag,sel);
	return;	
}



function eligeUnidad(o){
	var sel = $(o.id).checked; //alert(sel); return; //true o false		
	var inventario = (o.id).slice(1,(o.id).length);	
	var i = 0;
	var u = "u" + inventario; // unidad
	var aut = "";
	var autor = "autT" + inventario;
	if($(autor) && $(autor).innerText != ""){aut = $(autor).innerText; }	
	var destino = "";
	var ubi = "";
	var ubicacion = "ubi" + inventario;
	if($(ubicacion) && $(ubicacion).innerText != ""){
		ubi = $(ubicacion).innerText; 
		if(ubi > 0){destino = "boletaLib"; }
		else{
			if(ubi == "Sala de Lectura"){destino = "boletaRev"; }
			else{destino = "boletaLab"; }
		}
	}
	
	var tit = "";
	var titulo = "t" + inventario;
	if($(titulo) && $(titulo).innerText != ""){tit = $(titulo).innerText; }
	
	/*var Inp = $(u).getElementsByTagName("input");	
	for(i=0; i < Inp.length; i++){ // Selecciona o Deselecciona todas las páginas de la unidad
		if(Inp[i].type == 'checkbox'){Inp[i].checked = sel; }		
	}	*/
	
	var selUni = "s" + inventario;	
	if(sel == true){
		if(!$(selUni)){unidadBoleta(selUni,inventario,ubi,tit,aut,destino,"crear"); }		
	}else{
		if($(selUni)){$(selUni).parentNode.removeChild($(selUni));	}
	}
	
	//armaSeleccion(inventario,ubi,'',sel);
	return;	
}


function paginaBoleta(inventario,tem,pag,destino,accion){
	//alert(destino); return;
	if(accion=="crear"){
		//var br = document.createElement("br");
		//d.appendChild(br);
		var p = document.createElement("p");
		var span = document.createElement("span");
		//span.setAttribute('class','pag-bol');
		span.setAttribute('class','c90');
		var t = document.createTextNode("Pág.: " + pag + " " + tem); 
		span.appendChild(t);	
		p.appendChild(span);
		
		var span = document.createElement("span");
		span.setAttribute('class','c10');
		var t = document.createTextNode(" - "); 
		span.appendChild(t);	
		p.appendChild(span);
		
		$(destino).appendChild(p);
	}else{
	
	}
	return;

}


function unidadBoleta(idUni,inventario,ubi,tit,aut,destino,accion){

	if(accion == "crear"){
		  var div = document.createElement("div");
		  div.setAttribute('id',idUni);
		  div.setAttribute('class','row');
		  $(destino).appendChild(div);		  
		  
		  var i = 0;
		  for(i=0; i < Encabeza.length; i++){
			  var E  = Encabeza[i].split("_");		
			  var d = document.createElement("div");
			  d.setAttribute('class',E[1]);		
			  
			  switch(i){
				  case 0: 
				  	var t = document.createTextNode(inventario); 
					d.appendChild(t); 
			  		div.appendChild(d);
				  break;
				  
				  case 1:
				  	var t = document.createTextNode(ubi); 
					d.appendChild(t); 
			  		div.appendChild(d);
				  break;
				  
				  case 2:
				  	var id = "sT" + inventario;
				  	d.setAttribute('id', id);
				  	var p = document.createElement("p");
					var t = document.createTextNode(tit); 
					p.appendChild(t);
					d.appendChild(p);
					if(aut!=""){
						//var br = document.createElement("br");
						//d.appendChild(br);
						var p = document.createElement("p");
						var span = document.createElement("span");
						span.setAttribute('class','eti');
						var t = document.createTextNode("Autor: ");
						span.appendChild(t);
						p.appendChild(span);
						var t = document.createTextNode(aut);
						p.appendChild(t);
						d.appendChild(p); 
					}
			  		div.appendChild(d);
				  break;				  				  
				  
				  case 3: var t = document.createTextNode("X"); 
				  	d.appendChild(t);
			  		div.appendChild(d);
				  break;
			  } // switch			 
			 		
		  } // for
		 
		  return;
	}
	
}




	
function armaSeleccion(inventario,ubi,pag,estado){	


	
	var destino = $('sonSeleccionados');
	var canSel = 0;
	
	var ids= "s" + inventario; // ids = id seleccion
	var idsp = "" // en caso que llame a una página	
	if(pag > 0){idsp = ids + "_" + pag; }
		
	var unidad = ""; 
	var pagina = "";
	








	if(estado == true){			
		if(!$(ids)){
			unidad = "";
			var txt = inventario;
			var divS = document.createElement("div");
			divS.setAttribute('id',ids);
			divS.setAttribute('class',"selu");
			
			
			
			var titu = "t" + inventario;
			if($(titu) && $(titu).innerHTML != "" ){
				var t = document.createTextNode($(titu).innerHTML);
				divS.appendChild(t); 
				//txt+= " | " + $(titu).innerHTML; 
			}
						
			var aut = "au" + inventario;
			if($(aut) && $(aut).innerText != "" ){
				var br = document.createElement("br")
				divS.appendChild(br);
				var t = document.createTextNode($(aut).innerText);
				divS.appendChild(t);
				//txt+= " | Autor : " + $(aut).innerText; 
			}
			
			var br = document.createElement("br")
			divS.appendChild(br);
			var span = document.createElement("span");
			span.setAttribute('class',"etiU");
			var t = document.createTextNode("Inv.: ");
			span.appendChild(t);	
			divS.appendChild(span);
			var t = document.createTextNode(inventario);
			divS.appendChild(t);			
			
			var ubi = "ubi" + inventario
			if($(ubi) && $(ubi).innerText != "" ){				
				var span = document.createElement("span");
				span.setAttribute('class',"etiU");
				var t = document.createTextNode(" - Ubi.: ");
				span.appendChild(t);	
				divS.appendChild(span);				
				var t = document.createTextNode($(ubi).innerText);
				divS.appendChild(t);
			}			
			destino.appendChild(divS);	
			unidad = "creada";		
		}else{unidad = "creada"; }
			
		
		if(idsp != ""){
			if(!$(idsp)){
				pagina = "";
				var txt2 = "* pág.: " + pag;
				var divP = document.createElement("div");
				divP.setAttribute('id',idsp);
				var titema = "tt" + inventario;
				if($(titema) && $(titema).innerHTML != "" ){txt2+= " - " + $(titema).innerHTML; } 				
				var auttema = "autT" + inventario;
				if($(auttema) && $(auttema).innerText != "" ){txt2+= " - " + $(auttema).innerText; }				
				var t = document.createTextNode(txt2);
				divP.appendChild(t);
				pagina = "creada";	
			}else{pagina = "creada";	}
			
			if(unidad=="creada"){
				if(pagina == "creada"){$(ids).appendChild(divP); }
			}
		}
	} // estado == true
	
	
	if(estado == false){
		if(idsp != ""){
			if($(idsp)){$(idsp).parentNode.removeChild($(idsp)); }
		}else{//idsp != ""
			if($(ids)){$(ids).parentNode.removeChild($(ids));}
		}//idsp != ""
	} // estado == false
	
	var U = destino.getElementsByTagName("div");
	
	for(var i = 0; i < U.length; i++){
		if(U[i].getAttribute("class") == "selu"){canSel++; }
	}
	
	
	var imagen = $("imgSel"); 
	
	$('canSeleccionados').innerHTML = canSel;
	
	//if(canSel > 0){
//		$('bot_selecciona').disabled = true;
//		imagen.src = "../../images/seleccion.png";
//		
//		//$('esSeleccion').style.display = "block"; 
//	}else{
//		$('bot_selecciona').disabled = false;
//		imagen.src = "../../images/seleccion2.png";
//		//$('esSeleccion').style.display = "none";
//	}
	return;
}