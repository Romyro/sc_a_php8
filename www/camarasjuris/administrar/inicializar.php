<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inicializar</title>

<!--<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">-->
<style type="text/css">

*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; text-align:justify; color:#000000; font-size:16px; box-sizing:border-box; }
body{width:95%; margin:2px auto; }


/** TABLAS **/
.subcolumns{width:100%; overflow:hidden; text-align:left; padding:0; margin:0; } 

.c09l, 
.c10l, .c15l, .c19l, 
.c20l, .c25l, .c26l, .c28l, .c29l, 
.c30l, .c33l, .c34l, .c35l, .c37l, .c375l, .c38l,
.c40l, .c445l, .c45l,
.c50l, .c55l, 
.c60l, 
.c70l, .c75l, 
.c80l, .c85l, 
.c90l, 
.c100l{float:left; }
  
.c09r, 
.c10r, .c15r, .c19r, 
.c20r, .c25r, .c26r, .c28r, .c29r, 
.c30r, .c33r, .c34r, .c35r, .c37r, .c375r, .c38r, 
.c40r, .c445r, .c45r,
.c50r, .c55r, 
.c60r,
.c70r, .c75r, 
.c80r, .c85r, 
.c90r, 
.c100r {float:right; margin-left:-5px; }

.c09l, .c09r {width:9%; }
.c10l, .c10r {width:10%; }
.c15l, .c15r {width:15%; }
.c19l, .c19r {width:18.75%; }
.c20l, .c20r {width:20%; }
.c25l, .c25r {width:25%; }
.c26l, .c26r {width:26%; }
.c28l, .c28r {width:28%; }
.c29l, .c29r {width:29%; }
.c30l, .c30r {width:30%; }
.c33l, .c33r {width:33%; }
.c34l, .c34r {width:34%; }
.c35l, .c35r {width:35%; }
.c37l, .c37r {width:37%; }
.c375l, .c375r {width:37.5%; }
.c38l, .c38r {width:38%; }
.c40l, .c40r {width:40%; }
.c445l, .c445r{width:44.5%; }
.c45l, .c45r {width:45%; }
.c50l, .c50r {width:50%; }
.c55l, .c55r {width:55%; }
.c60l, .c60r {width:60%; }
.c70l, .c70r {width:70%; }
.c75l, .c75r {width:75%;  }
.c80l, .c80r {width:80%; }
.c85l, .c85r {width:85%; }
.c90l, .c90r {width:90%; }
.c100l, .c100r {width:100%; }

.subc  {padding:1px 0; text-align:center; margin-bottom:2px; }
.subcl {padding:0 5px 0 10px; }
.subcr {padding:5px 5px 5px 10px; display:block; text-align:right; }

/** Fin Tablas **/

.der, .izq{padding:5px; }
.der{text-align:right; }
.izq{text-align:left; }





input[type=text], select, textarea {
 /*   width: 100%;
    padding: 12px 20px;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    resize: vertical;
	*/
	width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    resize: vertical;
}


input#entrada{
    background-color: white;
    background-image:url(images/searchicon.png);
    background-position: 10px 10px; 
    background-repeat: no-repeat;
    padding: 12px 12px 12px 40px;
}

input[type=button]{
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
	padding:13px 12px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
	text-align:center;
}


#esElegido > div > div > input[type=button]{padding:5px 12px; margin:1px 0; }

input#bBusca, input#bBorra {width:47%; margin:8px 0;}
input#bBusca{margin:8px 2% 8px 0;}
input#bBorra{margin:8px 0 8px 2%; } 
input#bBusca:hover, input[type=button]:hover {
    background-color: #45a049;
}

#vocesT{width: 100%;
    padding: 12px 20px;
    margin: 8px 0;
    display: inline-block;
    /*border: 1px solid #ccc;
    border-radius: 4px;*/
}
	
#txtElegido{padding:5px 0; margin-top:0; margin-bottom:0; height:90px; }

#vocesT a{color:#0000ee; text-decoration:none; font-size:15px; }
label{font-size:13px; }
/*.claMa, .claTg, .claUp, .claTe, .claTrd, .claTr, .claUse, .claDt*/

#vocesT li{list-style-type:none; padding:5px 0 5px 0; }
#vocesT li.claMa{}
#vocesT li.claTg{margin-left:30px; }
#vocesT li.claDt, #vocesT li.claUp, #vocesT li.claUse{margin-left:60px; }
#vocesT li.claUp{padding:0 0 5px 5px; color:#666666; }
#vocesT li.claTe, #vocesT li.claTr, #vocesT li.claTrd, #vocesT li.claDa{margin-left:100px; }

#vocesT li label{  }
#vocesT li.claUp a{color:#666666 }



</style>
</head>


<body>
<div id="top">TOP</div>
<div id="main">
	<div class="subcolumns">
		<div class="c20l"><div class="der"><select id="sMetodo">
                  <option value="1" selected="">Inicializar...</option>
                  <option value="2">Que Sea Igual...</option>
                  <option value="3">Que Contenga...</option>
                </select>
		</div></div>
		
		<div class="c60l"><div class="izq"><textarea id="entrada" cols="" rows=""></textarea></div></div>
		
		
		<div class="c20r"><div class="izq">
		<input id="bBusca" value="Buscar" type="button" onclick="valida();">
		<input id="bBorra" value="Borrar" type="button" onclick="borra()">
		</div></div>
	</div><!--subcolumns-->
	
	<div class="subcolumns">
		<div class="c100l"><div class="izq"><textarea id="salida" cols="" rows=""></textarea></div></div>
	</div><!--subcolumns-->



<!--<textarea id="quote" cols="50" rows="5">Some text here</textarea>
 -->
	<div id="output"></div>


</div> <!--id="main"-->
<div id="pie">Pie</div>

<script language="javascript" type="text/javascript">

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\n/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
	return s;
}


var texto = "FIORITO               BETTINA IRENE POR SUS HIJOS MENORES OVIEDO YACO NAHUEL Y OVIEDO MAITEN EXEQUIEL CONTRA OVIEDO ALEJANDRO DANIEL POR ALIMENTOS    ";
 $('entrada').value = texto.trim();
var entradaarea = document.getElementById('entrada')
var output = document.getElementById('output')
entradaarea.addEventListener('mouseup', function(){
    if (this.selectionStart != this.selectionEnd){ // check the user has selected some text inside field
        var selectedtext = this.value.substring(this.selectionStart, this.selectionEnd)
        output.innerHTML = selectedtext
    }
}, false)
 

/*
//http://www.javascriptkit.com/javatutors/copytoclipboard.shtml
var entradaarea = document.getElementById('entrada')
var output = document.getElementById('output')
entradaarea.addEventListener('mouseup', function(){
    if (this.selectionStart != this.selectionEnd){ // check the user has selected some text inside field
        var selectedtext = this.value.substring(this.selectionStart, this.selectionEnd)
        output.innerHTML = selectedtext
    }
}, false)
*/
//**  EVENTOS **/


//$("sMetodo").addEventListener("click", function(){this.style.backgroundColor = "red"; });

/*

var s = $("sMetodo");
// EVENTOS: Para que funcionen en todos los navegadores
//https://www.w3schools.com/js/js_htmldom_eventlistener.asp
if(s.addEventListener){
	s.addEventListener("change", selecciona);
}else if(s.attachEvent) {
    s.attachEvent("onchange", selecciona);
}


var c = $('entrada');
if(c.addEventListener){c.addEventListener("select", elige);
}else if(c.attachEvent) {c.attachEvent("onselect", elige); }



function elige(){
	//var seleccionado=c.select();
	seleccionado = window.getSelection().toString()
	alert(seleccionado);
	return;
	
}

//https://www.w3schools.com/jsref/coll_select_options.asp
//https://www.w3schools.com/js/js_htmldom_eventlistener.asp
//s.addEventListener("mouseover", myFunction);
//s.addEventListener("click", mySecondFunction);
//s.addEventListener("mouseout", myThirdFunction);
//function myFunction() {$("salida").innerHTML += "Moused over!<br>" }
//function mySecondFunction() {$("salida").innerHTML += "Clicked!<br>" }
//function myThirdFunction() {$("salida").innerHTML += "Moused out!<br>" }



function selecciona(){ 
	//alert(s);
	//var texto = $('entrada').value;
	var No = ["POR", "SU", "SUS", "HIJO", "HIJOS","HIJA", "HIJAS", "P/", "CONTRA"];
	var texto = "FIORITO               BETTINA IRENE POR SUS HIJOS MENORES OVIEDO YACO NAHUEL Y OVIEDO MAITEN EXEQUIEL CONTRA OVIEDO ALEJANDRO DANIEL POR ALIMENTOS    ";
	texto = texto.trim();
	if(texto==""){return; }
	$('entrada').value = texto;
	var i = s.selectedIndex;
    $("salida").innerHTML = s.options[i].text + " " + s.value //+ " " + texto;
	
	if(s.value=="1"){
		var iniciales = "";
		texto= texto.toUpperCase(); //mayuscula
		var Texto = texto.split(" ");
		var t=0;
		//alert(Texto.length);
		iniciales = Texto[0].charAt(0) + ".";
		for(t=1; t<Texto.length; t++){
			iniciales+= " " + Texto[t].charAt(0) + ".";
		}//for
		
		$("salida").value = iniciales;
	 
	}
}
/** Fin Eventos **/



function $(element) {
	var element = document.getElementById(element);
  	return element;
}

String.prototype.capitalizar = function() {
    return this.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
};

//textarea maxlength; 
//http://www.dynamicdrive.com/dynamicindex16/maxlength.htm
//<textarea maxlength="40" onkeyup="return ismaxlength(this)"></textarea>
/*function ismaxlength(obj){
	var mlength=obj.getAttribute? parseInt(obj.getAttribute("maxlength")) : ""
	if (obj.getAttribute && obj.value.length>mlength)
	obj.value=obj.value.substring(0,mlength)
}
*/
function textareaMaximo(){
	var selects = document.getElementsByTagName("textarea");
	for (var i = 0; i < selects.length; i++) { 
		if(selects[i].getAttribute("maxlength") > 0){
			selects[i].onkeydown = function(){
                            if (this.value.length > this.getAttribute("maxlength")) 
                                this.value = this.value.substring(0, this.getAttribute("maxlength"));
                        }
                        selects[i].onblur = function(){
                            if (this.value.length > this.getAttribute("maxlength")) 
                                this.value = this.value.substring(0, this.getAttribute("maxlength"));
                        }
		}
	}
}


function sinAcentos(s){
	//http://know-how.com.es/reemplazar-acentos-con-javascript-gracias-forosdelweb/
	return s = s.replace(/á|é|í|ó|ú|Á|É|Í|Ó|Ú/ig,function(str,offset,s){
	  var str = str=="á"?"a":str=="é"?"e":str=="í"?"i":str=="ó"?"o":str=="ú"?"u":str=="Á"?"A":str=="É"?"E":str=="Í"?"I":str=="Ó"?"O":str=="Ú"?"U":str; return(str); })
}

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\n/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
	return s;
}


String.prototype.capitalize = function(){//http://www.forgottenprojects.com/capitalize-string-en-javascript/
    return this.replace(/\w+/g, function(a){
        return a.charAt(0).toUpperCase() + a.slice(1).toLowerCase();
    });
};
</script>


</body>
</html>
