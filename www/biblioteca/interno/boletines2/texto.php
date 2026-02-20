<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/mendoza.css">
	
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/eventos.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/mendoza.js"></script>
	


<title>Texto</title>
<style>
*{font-family:Arial, Helvetica, sans-serif; font-size:14px; }
#container{
margin:1px;
border:1px solid #CCCCCC;
border-top:5px solid #CCCCCC;
background-color:#F9F9F9;
color:#084C8D;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
border-top:5px solid #CCCCCC;
background-color:#FFCC00;
}

#descarga a, #descarga a:link, #descarga a:visited, #descarga a:hover{
color:#6699FF;
font-weight:bold;
font-size:87.5%;
}

#descarga a:hover{color:#FFFFFF; }

div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#footer{
text-align:right;
font-size:68.8%;
padding:5px;}
</style>
</head>

<body>
	
	<div id="container">		
		<div id="main">	
			<div id="descarga"><a href="/biblioteca/interno/boletines2/funciones/falloword.php?id=<?php echo $id; ?> " target="_self">DESCARGAR</a></div>		
			<div id="esRespueta"></div>
		</div><!--main-->		
		<div id="footer">Integramente Desarrollado por: Ing. Amira Eluani - Inform&aacute;tica Documental</div>
	</div><!--container-->

<script>
var w = window.location.href; //alert(w); //return;
var b = '=';
var p = w.search(b); //alert(p); //return;
p = p + 1;
var idF = "";
if(p>0){
	idM = w.substr(p); //alert(idM)
	buscar("texto",idM,"","","","","","","","","","","","",""){
}else{}
//alert("La resolución de tu pantalla es: " + screen.width + " x " + screen.height) 
/*
var pantalla = tamVentana();//alert(tam)
//var T = tam.split(",");
var tam = pantalla[1];
//alert(alto);
tam = tam - 75;
tam = tam - 35;
//alert(tam);

function buscarM(idM){
	var parametros = "funcion=buscarM";
	parametros+= "&idM=" + encodeURIComponent(idF);
	//alert(parametros);// return;
	abortarAjax();
	ajax = crearInstancia();  
	if(ajax){
		var url = "funciones/listaspenales.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){	
			var resp = ajax.responseText; //alert(resp);	//$www."@@".$ftxt;
			var r = resp.split("@@");
			if(r[0]!=""){
			
				$("ifr").src = r[0];
				$("ifr").style.height = tam + "px";
				$("ifr").style.display = "block";
				$("Respuesta").style.display = "none";
				if(r[2] && r[2]!=""){document.getElementsByTagName("TITLE")[0].text = r[2];}
			}else{
				$('Respuesta').innerHTML = convert(r[1]);
				//$('Respuesta').innerHTML = convert2(r[1]);
			}
			
			
			
			
			//convert(resp);
			//$('Respuesta').style.display = "none";
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);  
		return;
	}else{alert("No se pudo crear la instancia");} 		
}

*/
function convert(text) {	
	var text = text.replace(/&/g, "&amp;").
  replace(/</g, "&lt;").
  replace(/>/g, "&gt;");

  // 2: Line Breaks
 // text = text.replace(/\r\n?|\n/g, "<br>");
	// text = text.replace(/\n/g, "<br>");
//	 
	 text = text.replace(/\r\n/g, "</p>\r<p>"); 
	 text = text.replace(/\t/g, "<br>"); 
	 //text = text.replace(/\n/g, "#n#");
	
////	text = text.replace(/(?:\r\n|\r|\n)/g, '<br>');
  // 3: Paragraphs
  // text = text.replace(/<br>\s*<br>/g, "</p><p>");

  // 4: Wrap in Paragraph Tags
	text = "<p>" + text + "</p>";

return text;
}

function convert2(input_str){

	//var input_str; //store input
	var text_input; //store input after beging trim()med
	var output_html=""; //store output
	var counter;	
	
	//input_str=document.getElementById('in_txt').value; //get input and store it in input_str
	text_input=input_str.trim(); //trim() input
	if(text_input.length > 0){
		output_html+="<p>"; //begin by creating paragraph
		for(counter=0; counter < text_input.length; counter++){
			switch (text_input[counter]){
				case '\n':
					if (text_input[counter+1]==='\n'){
						output_html+="</p>\n<p>";
						counter++;
					}
					else output_html+="<br>";			
					break;
				
				case ' ':
					if(text_input[counter-1] != ' ' && text_input[counter-1] != '\t')
						output_html+=" ";														
					break;
					
				case '\t':
					if(text_input[counter-1] != '\t')
						output_html+=" ";
					break;
												
				case '&':
					output_html+="&amp;";
					break;
				
				case '"':
					output_html+="&quot;";
					break;
				
				case '>':
					output_html+="&gt;";
					break;
				
				case '<':
					output_html+="&lt;";
					break;				
				
				default:
					output_html+=text_input[counter];
					
			}
					
		}
		output_html+="</p>"; //finally close paragraph
	}
	//document.getElementById('out_html').value = output_html; // display output html	
	//document.getElementById('Respuesta').value = output_html;
	return output_html;
}
/*
var el = document.getElementById('btn');
el.onclick = convert;*/

function tamVentana() {
 var tam = [0, 0];
 if (typeof window.innerWidth != 'undefined')
 {
  tam = [window.innerWidth,window.innerHeight];
 }
 else if (typeof document.documentElement != 'undefined'
   && typeof document.documentElement.clientWidth !=
   'undefined' && document.documentElement.clientWidth != 0)
 {
  tam = [
    document.documentElement.clientWidth,
    document.documentElement.clientHeight
  ];
 }
 else  {
  tam = [
    document.getElementsByTagName('body')[0].clientWidth,
    document.getElementsByTagName('body')[0].clientHeight
  ];
 }
 return tam;
}
</script>
</body>

</html>
