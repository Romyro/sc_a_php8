// JavaScript Document
function esFormulario(){
/*	var D = document.createElement("DIV"); 
	D.setAttribute('id','id01');
	D.setAttribute('class','modal');
	//var formulario = '<div id="id01" class="modal">';
	var F = document.createElement("FORM"); 
	F.setAttribute('id','f1');
	F.classList.add('modal-content','animate');
	var di = document.createElement("div");
	di.setAttribute('class','imgcontainer');
	var s = document.createElement("span");
	s.setAttribute('class','close');
	s.setAttribute('title','Cerrar');
	//var t = document.createTextNode("&times;");
	
	var t = document.createTextNode("X");
	s.appendChild(t);
	di.appendChild(s);
	var img = document.createElement("img");
	img.setAttribute('class','avatar');
	img.setAttribute('src','base/images/avatar.png');
	di.appendChild(img);
	F.appendChild(di);
	
	var di = document.createElement("div");
	di.classList.add('container','mod');
	
	  var r1 = document.createElement("div");
	  r1.setAttribute('class','row');
		var c1 = document.createElement("div");
		c1.classList.add('c10','der');
	  r1.appendChild(c1);
		var c2 = document.createElement("div");
		c2.setAttribute('id','estado');
		c2.classList.add('c90','rojo');
	  r1.appendChild(c2);
	di.appendChild(r1);
	
	  var r1 = document.createElement("div");
	  r1.setAttribute('class','row');
		var c1 = document.createElement("div");
		c1.classList.add('c10','der');
		var t = document.createTextNode('  ');
		c1.appendChild(t);
	  r1.appendChild(c1);
		var c2 = document.createElement("div");
		c2.setAttribute('class','c90');
		var it = document.createElement("imput");
		it.setAttribute('type','text');
		it.setAttribute('id','uname');
		it.setAttribute('placeholder','Ingresar Usuario');
		it.setAttribute("value", "Hello World!");
		//$('content').appendChild(it); return;
		c2.appendChild(it);
	  r1.appendChild(c2);
	di.appendChild(r1);
	
	var r1 = document.createElement("div");
	r1.setAttribute('class','row');
	var c1 = document.createElement("div");
	c1.classList.add('c10','der');
	r1.appendChild(c1);
	var c2 = document.createElement("div");
	c2.setAttribute('class','c90');
	var it = document.createElement("imput");
	it.setAttribute('type','password');
	it.setAttribute('id','psw');
	it.setAttribute('placeholder','Ingresar Contraseña');
	c2.appendChild(it);
	r1.appendChild(c2);
	di.appendChild(r1);
	
	var r1 = document.createElement("div");
	r1.setAttribute('class','row');
	var c1 = document.createElement("div");
	c1.classList.add('c10','der');
	r1.appendChild(c1);
	var c2 = document.createElement("div");
	c2.classList.add('c90','cen');
	var b = document.createElement("button");	
	b.setAttribute('type','button');
	b.setAttribute('id','esLogin');
	b.setAttribute('class','bmod');
	var t = document.createTextNode('Aceptar');
	b.appendChild(t);
	c2.appendChild(b);
	var t = document.createTextNode('  ');
	c2.appendChild(t);
	var b = document.createElement("button");	
	b.setAttribute('type','button');
	b.setAttribute('id','noLogin');
	b.setAttribute('class','bmod');
	var t = document.createTextNode('Cancelar');
	b.appendChild(t);
	c2.appendChild(b);
	r1.appendChild(c2);
	di.appendChild(r1);
	F.appendChild(di);
	D.appendChild(F);
	$('content').appendChild(D);*/
	
	//var formulario = '<div id="id01" class="modal">';
	var D = document.createElement("DIV"); 
	D.setAttribute('id','id01');
	D.setAttribute('class','modal');
	$('content').appendChild(D);
	var formulario = "";
	formulario+='<form id="f1" class="modal-content animate" method="post">';
	formulario+='<div class="imgcontainer">';
	formulario+='<span id="cierraM" class="close" title="Close Modal" onClick="$(\'id01\').style.display=\'none\'">&times;</span>';
	formulario+='<img src="base/images/avatar.png" alt="Avatar" class="avatar">';
	formulario+='</div>';
	formulario+='<div class="container mod">';
	formulario+='<div class="row"><div class="c10 der"> </div><div class="c90 rojo" id="estado"></div></div>';
	formulario+='<div class="row"><div class="c10 der"><label for="uname">Usuario</label></div>';
	formulario+='<div class="c90"><input type="text" placeholder="Ingresar Usuario" id="uname" required></div></div>';
	formulario+='<div class="row"><div class="c10 der"><label for="psw">Contraseña</label></div>';
	formulario+='<div class="c90"><input type="password" placeholder="Ingresar Contraseña" id="psw" required></div></div>';
	formulario+='<div class="row" >';
	formulario+='<div class="c10 der"></div>';
	formulario+='<div class="c90 cen">';
	formulario+='<button id="esLogin" type="button" class="bmod" onClick="loguear()">Login</button> ';
	formulario+='<button type="button" class="bmod" onClick="$(\'id01\').style.display=\'none\'">Cancelar</button>';
	formulario+='</div>';
	formulario+='</div>';
	formulario+='</div>';
	formulario+='</form>';
	//formulario+='</div>';
	
	$('id01').innerHTML = formulario;

	/*if($('esLogin').addEventListener){
		$('esLogin').addEventListener("click",loguear);	
	}else if($('esLogin').attachEvent){
		$('esLogin').attachEvent("onclick",loguear); 
	}*/
}



////////

function loguear(){
	var uname = $('uname').value.trim();
	var psw = $('psw').value.trim();
//	var paginaO = window.location.href;
	if(uname==""){
		alert("\nIngresar Usuario\n");
		$('uname').focus();
		return;
	}
	
	if(psw==""){
		alert("\nIngresar Clave\n");
		$('psw').focus();
		return;
	}
			
	
	var parametros = "funcion=loguear";
	parametros+= "&uname=" + encodeURIComponent(uname);
	parametros+= "&psw=" + encodeURIComponent(psw);	
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "base/funciones/login.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp=="0"){
				$('estado').innerHTML = 'ERROR en Usuario / Contraseña';
			}else{			
				$('estado').innerHTML = ""
				$('id01').style.display='none';
				$('esUsuario').style.display='block';
				$('esUsuario').innerHTML = resp;
				if ($('esUsuario').removeEventListener) {                   // For all major browsers, except IE 8 and earlier
				  $('esUsuario').removeEventListener("click", entrar);
				}else if ($('esUsuario').detachEvent) {                    // For IE 8 and earlier versions
					$('esUsuario').detachEvent("onclick", entrar);
				}	
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	
}
function verUsuario(){

/*	'<?php if(isset($_SESSION["loggedin"]) && ($_SESSION["loggedin"] == true || $_SESSION["loggedin"] == "1")) { ?>'
		document.getElementById('id01').style.display='none';
		$('esUsuario').innerText  = '<?php echo $_SESSION["username"]; ?>';
		
		 
	'<?php }else{ ?>'	
			//header('Location: panel-control.php')
	'<?php } ?>'
	*/
}
