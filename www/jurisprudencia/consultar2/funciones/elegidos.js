// JavaScript Document
function elig(sum,tab,voz){
	var t=tab.split("_");
	var ta = t[0];
	var st=sum+ta;//sumario y tabla
	//Verifica si no está agregado
	if(document.getElementById(st)){alert("Sumario agregado");var id_origen = 'link_'+sum+ta;
		$(id_origen).innerHTML = '<span class="gris">Seleccionado</span>';	}
	else{
		//Agrega
		var dato = '<div id="'+st+'" class="item">'+voz;
		dato+= " #"+st+"#";
		dato+= '&nbsp;&nbsp;<a onclick="noelige(\''+ st +'\')" /><span class="rojo">|X|</span></a>';		
		dato+= '</div>';
		$('sonElegidos').style.display = "block";
		var elige = $('elige').innerHTML;
		if(elige==""){$('elige').innerHTML = dato;
		}else{$('elige').innerHTML = dato+elige;}
		var id_origen = 'link_'+sum+ta;
		$(id_origen).innerHTML = '<span class="gris">Seleccionado</span>';		
	}
	return;
}

function noelige(st){// st=sumario y tabla
	 // Obtenemos el elemento
	 var el = document.getElementById(st);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);
	 //elegidos
	var e = $('elige').innerHTML
	if(e==""){$('sonElegidos').style.display = "none";}
	else{$('sonElegidos').style.display = "block";}
	
	var id_origen = 'link_'+st;
	if($(id_origen)){$(id_origen).innerHTML = 'Seleccionar'; }
	
}

function elegidos(){
	var fin = "";
	// Obtener el elemento con id "elige"
	var el = $('elige');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs = el.childElements('div'); 
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (var i=0; i<divs.length; i++) {
			 var sts = divs[i].innerHTML;
			 var v_sts = sts.split("#");
			 var st = v_sts[1];
			 if(fin==""){fin+=st;}
			 else{fin+="@@"+st;}		 
		}//alert(fin);
		verElegidos(fin);
	}else{//(el.innerHTML !="")
		alert("\nSeleccionar algún sumario.\n");
	}//(el.innerHTML !="")
	return;
}

function verElegidos(fin){
  if(fin!=""){		
  	var parametros = "funcion=seleccion";
	parametros+= "&fichas=" + encodeURIComponent(fin);
	var url = 'funciones/elegidos.php';
  	var sonElegidos = new Ajax.Request(url,
	{	
		method: 'post',
		postBody: parametros, //'voz='+tes+'&tabla=sc&funcion=busT',									
		onSuccess: function(ajax){ 
			var res = ajax.responseText;
			if(res!=""){
				$('soloTexto').innerHTML = res; 
				$('esPrint').style.display = "block";
				$('esWeb').style.display = "none";
			}
		}, //onSuccess
		onFailure: function(){alert('Se ha producido un error'); }
	});			
	}else{alert("\nERROR\n");}	
}

function limpEle(){		
	$('elige').innerHTML = "";
	var allNodes = getElementsByClass("l_elige");	
	for(i= 0;i< allNodes.length;i++){allNodes[i].innerHTML = 'Seleccionar'; }
	return;
}

function getElementsByClass(searchClass,node,tag) {
	var classElements = new Array();
	if(node==null){node = document; }
	if(tag==null){tag = '*'; }
	var els = node.getElementsByTagName(tag);
	var elsLen = els.length;
	var pattern = new RegExp('(^|\\\\s)'+searchClass+'(\\\\s|$)');
	for (i = 0, j = 0; i < elsLen; i++) {
		if ( pattern.test(els[i].className) ) {
			classElements[j] = els[i];
			j++;
		}
	}
	return classElements;
}

function cierraVer(){
    var nodo = $('soloTexto');
 	borraHijosRecursiva(nodo);
    $('esWeb').style.display = "block";
    $('esPrint').style.display = "none";
}

