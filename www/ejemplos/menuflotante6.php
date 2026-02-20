<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html> 

<head> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>floattest</title>
<meta name="generator" content="Virtual Mechanics SiteSpinner Pro V2 291L">
<meta http-equiv="imagetoolbar" content="false">
<SCRIPT LANGUAGE="JavaScript">
<!--
floatX=0;
floatY=0;
layerwidth=185;
layerheight=200;
halign="right";
valign="center";
delayspeed=2;

// This script is copyright (c) Henrik Petersen, NetKontoret
// Feel free to use this script on your own pages as long as you do not change it.
// It is illegal to distribute the script as part of a tutorial / script archive.
// Updated version available at: http://www.echoecho.com/toolfloatinglayer.htm
// This comment and the 4 lines above may not be removed from the code.

NS6=false;
IE4=(document.all);
if (!IE4) {NS6=(document.getElementById);}
NS4=(document.layers);

function adjust(){
	if((NS4)||(NS6)){
		if(lastX==-1 || delayspeed==0){
			lastX=window.pageXOffset + floatX;
			lastY=window.pageYOffset + floatY;
		}else{
			var dx=Math.abs(window.pageXOffset+floatX-lastX);
			var dy=Math.abs(window.pageYOffset+floatY-lastY);
			var d=Math.sqrt(dx*dx+dy*dy);
			var c=Math.round(d/10);
			if(window.pageXOffset+floatX>lastX) {lastX=lastX+delayspeed+c;}
			if(window.pageXOffset+floatX<lastX) {lastX=lastX-delayspeed-c;}
			if(window.pageYOffset+floatY>lastY) {lastY=lastY+delayspeed+c;}
			if(window.pageYOffset+floatY<lastY) {lastY=lastY-delayspeed-c;}
		}
		if(NS4){
			document.layers['floatlayer'].pageX = lastX;
			document.layers['floatlayer'].pageY = lastY;
		}
		if(NS6){
			document.getElementById('floatlayer').style.left=lastX;
			document.getElementById('floatlayer').style.top=lastY;
		}
	}else if(IE4){
		if(lastX==-1 || delayspeed==0){
			lastX=document.body.scrollLeft + floatX;
			lastY=document.body.scrollTop + floatY;
		}else{
			var dx=Math.abs(document.body.scrollLeft+floatX-lastX);
			var dy=Math.abs(document.body.scrollTop+floatY-lastY);
			var d=Math.sqrt(dx*dx+dy*dy);
			var c=Math.round(d/10);
			if(document.body.scrollLeft+floatX>lastX){lastX=lastX+delayspeed+c;}
			if(document.body.scrollLeft+floatX<lastX){lastX=lastX-delayspeed-c;}
			if(document.body.scrollTop+floatY>lastY){lastY=lastY+delayspeed+c;}
			if(document.body.scrollTop+floatY<lastY){lastY=lastY-delayspeed-c;}
		}
		document.all['floatlayer'].style.posLeft = lastX;
		document.all['floatlayer'].style.posTop = lastY;
	} 
	setTimeout('adjust()',50);
}

function define(){
	if((NS4) || (NS6)){ 
		if (halign=="left"){floatX=ifloatX};
		if (halign=="right"){floatX=window.innerWidth-ifloatX-layerwidth-20};
		if (halign=="center"){floatX=Math.round((window.innerWidth-20)/2)-Math.round(layerwidth/2)};
		if (valign=="top"){floatY=ifloatY};
		if (valign=="bottom"){floatY=window.innerHeight-ifloatY-layerheight};
		if (valign=="center"){floatY=Math.round((window.innerHeight-20)/2)-Math.round(layerheight/2)};
	}
	if(IE4){		
		if (halign=="left") {floatX=ifloatX};
		if (halign=="right") {floatX=document.body.offsetWidth-ifloatX-layerwidth-20}
		if (halign=="center") {floatX=Math.round((document.body.offsetWidth-20)/2)-Math.round(layerwidth/2)}
		if (valign=="top") {floatY=ifloatY};
		if (valign=="bottom") {floatY=document.body.offsetHeight-ifloatY-layerheight}
		if (valign=="center") {floatY=Math.round((document.body.offsetHeight-20)/2)-Math.round(layerheight/2)}
	}
}
//-->
</script>


<style type="text/css">
<!--

a:link {color: #0000ff;}
a:visited {color: #800080;}
a:active {color: #ff0000;}

body {
  margin: 0;
  height: 100%;
  width: 100%;
  background-color: #ffffff;
  background-image: url('./image/Untitled 11.bmp');
  background-repeat: repeat;
}
img {
  border-width: 0;
  vertical-align: top;
}
.dfltc {
  font-family: 'Times New Roman';
  font-size: 12px;
  font-weight: normal;
  font-style: normal;
  text-decoration: none;
  text-align: left;
  color: #000000;
}
#Oobj10 {
  position: absolute;
  font-size: 10px;
  z-index: 1;
  left: 50%;
  top: -1.20em;
  width: 71.70em;
  height: 160.30em;
  margin-left: -35.90em;
}
img#Ggeo8 {
  width: 100%;
  height: 100%;
}
#Oobj6 {
  position: absolute;
  font-size: 10px;
  z-index: 2;
  text-align: left;
  left: -0.10em;
  top: 1.90em;
  width: 9.80em;
  height: 20.10em;
}

#Igeo99 {width:185px; height:200px;}


-->
</style>
</head> 

<body>

<div id="Oobj10">
<img id="Ggeo8" src="/corte2/interno/images/escu_bco_negro.gif" alt=""></div>

<div id="Oobj6">
<div id="Gcode10" class="dfltc">
<script>
if (NS4) {document.write('<LAYER NAME="floatlayer" LEFT="'+floatX+'" TOP="'+floatY+'">');}
if ((IE4) || (NS6)) {document.write('<div id="floatlayer" style="position:absolute; left:'+floatX+'; top:'+floatY+';">');}
</script>
 
<div id="tableft">
<div id="menuS" class="lineaTop">
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li>
				<li><a href="#" onClick="">Cancelar</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
 </div>

<script>
if(NS4){document.write('</LAYER>'); } 
if((IE4) || (NS6)){document.write('</DIV>'); }
ifloatX=floatX;
ifloatY=floatY;
define();
window.onresize=define;
lastX=-1;
lastY=-1;
adjust();
</script>
</div>
</div>


</body> 
</html> 
