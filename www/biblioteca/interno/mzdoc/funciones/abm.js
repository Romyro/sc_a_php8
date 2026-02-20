
function meConsulta(a){ // Menu Conulta
	accion = a;
	//alert(accion);	
	$('sonDatos').style.display = "none";
	$('esTemario').style.display = "none";
	$('esInventario').style.display = "none";
	if($('buscarInv')){
		var boton = $('buscarInv');
		eval('boton.onclick= function(){validar(accion)}');
	}
	
	var titula = "";
	
	$('inv').value="";
	
	switch(accion){
		case "consulta":
			titula = "BUSCAR LIBRO / REVISTA";		
			$('esInventario').style.display = "block";
			boton.value = "Buscar";					
			$('inv').focus();				
		break;
		case "altaLib": 
			titula = "ALTA DE LIBRO"; 
			$('sonDatos').style.display = "block";
			boton.value = "";
		break;
		case "altaRev": 
			titula = "ALTA DE REVISTA"; 			 
			$('sonDatos').style.display = "block";
			boton.value = "";
		break;
		case "altaT": 
			titula = "ALTA DE TEMARIO";
			$('esInventario').style.display = "block";
			$('inv').focus();	
			boton.value = "Buscar Unidad";			
		break; 
		case "modU": 
			titula = "MODIFICAR UNIDAD"; 
			$('esInventario').style.display = "block";
			$('inv').focus();	
			boton.value = "Modificar Unidad";		
		break; 
		case "modT": 
			titula = "MODIFICAR TEMARIO"; 
			$('esInventario').style.display = "block";
			$('inv').focus();	
			boton.value = "Modificar Temario";		
		break; 
		
	}
	
	$('titula').innerHTML = titula;
	
	
}

function validar(accion){
	alert(accion);
	var mfn=0;
	var inv = 0;
	var aut= "";
	var tit = "";
	var edit="";
	var aaaa="";
	var tom="";
	var rev="";
	var ubi="";
	var temR="";
	var pag=0;
	var obss="";
	var repetido=""
	var relaciona="";
	var pags=0;
	var obs="";
	var edicion="";
	var isbn=""; 
	var origen="";
	var valor="";
	
	if(accion=="consulta" || accion== "altaT" || accion=="modU" || accion=="modT"){
		inv = $('inv').value;
		if(inv>0){alert(inv);
		}else{$('inv').focus(); }
	}
	
	

procesar(mfn,inv,aut,tit,edit,aaaa,tom,rev,ubi,temR,pag,obss, repetido,relaciona,pags,obs,edicion,isbn,origen,valor,accion);

}
//**************************************************************************************************
// 
//**************************************************************************************************
function procesar(mfn,inv,aut,tit,edit,aaaa,tom,rev,ubi,temR,pag,obss,
repetido,relaciona,pags,obs,edicion,isbn,origen,valor,accion){
alert(accion+" "+inv)
	var parametros = "funcion=buscarUI"; //UI=UnidadIndice
	parametros+= "&mfn=" + mfn;
	parametros+= "&inv=" + inv;
	parametros+= "&aut=" + aut;	
	parametros+= "&tit=" + tit;
	parametros+= "&edit=" + edit;
	parametros+= "&aaaa=" + aaaa;
	parametros+= "&tom=" + tom;
	parametros+= "&rev=" + rev;
	parametros+= "&ubi=" + ubi;
	parametros+= "&temR=" + temR;
	parametros+= "&pag=" + pag;
	parametros+= "&obss=" + obss;
	parametros+= "&repetido=" + repetido;
	parametros+= "&relaciona=" + relaciona;
	parametros+= "&pags=" + pags;
	parametros+= "&obs=" + obs;
	parametros+= "&edicion=" + edicion;
	parametros+= "&isbn=" + isbn;
	parametros+= "&origen=" + origen;
	parametros+= "&valor=" + valor;
	parametros+= "&accion=" + accion;
	
	alert(parametros);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abm.php";
		//if(accion=="listar"){var url = "funciones/unidades.php";}
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$('buscando').style.display = "none";
			var resp = ajax.responseText; alert(resp); // return;
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
	
	
	


}