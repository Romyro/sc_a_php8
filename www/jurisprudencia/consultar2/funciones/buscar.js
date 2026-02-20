// JavaScript Document
function armarSql(t,p) {//alert("PARAMETROS\n"+ p); return; //alert("t: "+t);			
	if(t=="" || p==""){alert("Error"); return; }
	//var parametros = p+"&t="+t;
	var parametros = p;
	ajax = crearInstancia();   	
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var res = ajax.responseText;
			if(res!=""){
				var re = res.split("@@");
				//var esSql = re[0];
				//var encontrados = r[1];
				$('esSql').innerHTML = re[0];
				$('encontrados').innerHTML = re[1];
				if(re[1]!=0){buscar("",t); }
				else{
					$('esGif').style.display = "none";
					alert("Sin coincidencias");						    
					$('bBusca').disabled = false;
				}
			}													
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

function buscaporFallo(instancia,fa,su){
	var parametros = "funcion=buscaporFallo" + "&instancia=" + encodeURIComponent(instancia) + "&fallo="+ fa + "&sumario=" + su;
	
	if($('info1')){$('info1').innerHTML = ""; }
	if($('info2')){$('info2').innerHTML = ""; }	
	if($('sonFichas')){$('sonFichas').innerHTML = ""; }
	$('esRespuesta').style.display = "block"; //return;
	$('esGif').style.display = "block";
	$('navega2').style.display = "none";
	var sql=$('esSql').innerHTML;	//alert("sql: " + sql); //return;
	var encontrados=$('encontrados').innerHTML;
	var mostrar = $('mostrar').value;
	
	
	ajax = crearInstancia();   	
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var res = ajax.responseText; //alert(res);
			if(res!=""){
				$('sonDatos').style.display = "none";
				var re = res.split("@@");
				$('botNav1').innerHTML= re[0];
				$('navega2').style.display = "block";
				$('botNav2').innerHTML= re[0];
				var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta">Nueva Consulta</a>';
				$('botNeo1').innerHTML = botNeo;
				$('botNeo2').innerHTML = botNeo;
				$('sonFichas').innerHTML = re[1];		
				$('esGif').style.display = "none";
				$('info1').innerHTML = re[2];
				$('info2').innerHTML = re[2];
			}											
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
	
}


/*function armarSql(t,p) {//alert("PARAMETROS\n"+ p); //return; //alert("t: "+t);			
	$('esGif').style.display = "block";
	var url = 'funciones/buscar.php';		
  	var pedidoSql = new Ajax.Request(url,{				  	
									method: 'post',
									postBody: p, //'voz='+tes+'&tabla=sc&funcion=busT',									
									onSuccess: function(rArmarSql){										
										    var res = rArmarSql.responseText;
											if(res!="0"){
												var re = res.split("@@");
												$('esSql').innerHTML = re[0];
												$('encontrados').innerHTML = re[1];
												if(re[1]!=0){buscar("",t); }
												else{
													$('esGif').style.display = "none";
													alert("Sin coincidencias");						    
													$('bBusca').disabled = false;
												}
											}																			
									    },
									onFailure: function(){alert('Se ha producido un error en armarSql');
														  $('bBusca').disabled = false;	
														  $('esGif').style.display = "none";
														  }
									});	
}
*/

function buscar(next_p,t){	
	if($('info1')){$('info1').innerHTML = ""; }
	if($('info2')){$('info2').innerHTML = ""; }	
	if($('sonFichas')){$('sonFichas').innerHTML = ""; }
	$('esRespuesta').style.display = "block"; //return;
	$('esGif').style.display = "block";
	$('navega2').style.display = "none";
	var sql=$('esSql').innerHTML;	//alert("sql: " + sql); //return;
	var encontrados=$('encontrados').innerHTML;
	var mostrar = $('mostrar').value;
	if(sql!=""){				
		var url = 'funciones/buscar.php';	
  		var pedido = new Ajax.Request(url,{
			method: 'post',
			postBody: 'funcion=buscar&sql='+encodeURIComponent(sql)+"&next_p="+next_p+'&mostrar='+encodeURIComponent(mostrar)+"&t="+encodeURIComponent(t)+"&encontrados="+encodeURIComponent(encontrados), 
			onSuccess: 
function(rBuscar){	
	var resp = rBuscar.responseText;	
	if(resp!=""){
		$('sonDatos').style.display = "none";
		var re = resp.split("@@");
		$('botNav1').innerHTML= re[0];
		$('navega2').style.display = "block";
		$('botNav2').innerHTML= re[0];
		var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta">Nueva Consulta</a>';
		$('botNeo1').innerHTML = botNeo;
		$('botNeo2').innerHTML = botNeo;
		$('sonFichas').innerHTML = re[1];		
		$('esGif').style.display = "none";
		$('info1').innerHTML = re[2];
		$('info2').innerHTML = re[2];
	}											
},
			onFailure: function(){alert('Se ha producido un error'); }
		});
	}else{alert("\nERROR: variable sql vacía.\n"); }
}

function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}