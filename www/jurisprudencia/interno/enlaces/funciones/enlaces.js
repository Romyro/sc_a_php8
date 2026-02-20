// JavaScript Document

function buscaFal(){//alert(dia)
	var expte = $('expte').value.trim();
	var tri = $('sTri').value;
	if(tri=="0"){
		alert("\nSeleccionar Tribunal\n");
		$('sTri').focus();
		return;	
	}
	
	borraHijos($('sonFallos'));
	$('buscando').innerHTML = "Buscando....";
	
	var parametros = "funcion=buscaFal";
	parametros+= "&tri=" + encodeURIComponent(tri);
	parametros+= "&expte=" + encodeURIComponent(expte);
/*	parametros+= "&accion=" + encodeURIComponent(accion); */
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/enlaces.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
			
		if(ajax.readyState==4 && ajax.status==200){		
			
			var resp = ajax.responseText;
			var r = resp.split("@@");
			if(r[0]=="fin"){$('buscando').innerHTML = ""; }
			
			$('sonFallos').innerHTML += r[1];
			
						
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
	
	
}


function leerCbios(tabla){
	
	var x = document.querySelectorAll(".neo");
	var m = "";//alert(x.length);
	var i = 0;
	var lo = x.length;
	//alert(lo);
	
	var F = [];
	
	for(i=0;i<lo;i++){
	
		//alert(x[i].id);
		var fal = x[i].id;
		var ww = x[i].innerText.trim();
		if(ww!=""){//alert(ww+" "+id); 
			var f = fal + "_" + ww;
			F.push(f);
		
			/*m =	modificaFal(fal,ww,tabla); //alert(m);
			
			$(fal).contentEditable = "false";
			$(fal).classList.remove("neo");

			if(m.trim()=="1"){	
				$(fal).innerHTML = '<b>Grabado </b> '+ ww;
			}else{
				$(fal).innerHTML = '<b>ERROR </b> '+ ww;
			}
			*/
		} // ww!=""
	
	} // for
	if(F.length > 0) {modificaFal(F,tabla)}
}



function modificaFal(F,tabla){

	var parametros = "funcion=modificaFal";
	parametros+= "&F=" + encodeURIComponent(F);
	//parametros+= "&web=" + encodeURIComponent(ww);
	parametros+= "&tabla=" + encodeURIComponent(tabla);
/*	parametros+= "&accion=" + encodeURIComponent(accion); */
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/enlaces.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
			
		if(ajax.readyState==4 && ajax.status==200){		
			
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			var j = 0;
			for(j=0; j<r.length; j++){
				var aux = r[j].split("_");
				var fal = aux[0];
				$(fal).contentEditable = "false";
				$(fal).classList.remove("neo");
				if(aux[1]=="1"){
					$(fal).innerHTML = '<b>Grabado </b> '+ $(fal).innerText;
				}else{
					$(fal).innerHTML = '<b>Error </b> '+ $(fal).innerText;
				}
			}
			
			
			/*if(resp.trim()=="1"){
				
				$(fal).contentEditable = "false";
				$(fal).classList.remove("neo");
				$(fal).innerHTML = '<b>Grabado </b> '+ ww;
			}*/
			//$('esListado').innerHTML = resp;
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	

}