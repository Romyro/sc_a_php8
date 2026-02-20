<?php
/*$web = $_REQUEST[web];
echo $web; exit;

$_GET[web];

if($web!=""){


	echo $_GET[web]."<br>"; 
	echo $_GET[crumb-action]."<br>"; 
	echo $_GET[docguid]."<br><br>"; 
	echo $_GET[tab]."<br><br>"; 
	echo $_GET[utm_source]."<br><br>";  
	echo $_GET[utm_medium]."<br><br>"; 
	echo $_GET[utm_term]."<br><br>"; 
	echo $_GET[utm_content]."<br><br>"; 
	echo $_GET[utm_campaign]."<br><br>"; 
	
	
	
	$web = 'http://'.$web;
	echo  'www.abeledoperrotonline2.com/maf/app/documentVM?src=externalLink&crumb-action=replace&docguid=iC3DD0C0178AF7D13EC9213526AC4B537&tab=juridicas&utm_source=emBlue%20-%20DIARIO&utm_medium=email&utm_term=&utm_content=&utm_campaign=DIARIO%20-%20Newsletter%20Diario%2030/06<br><br>';
	exit; echo $web;
	http://www2/ejemplos/boletin3.php?web=www.abeledoperrotonline2.com/maf/app/documentVM?src=externalLink&crumb-action=replace&docguid=i59D69CBE1AADA61A5251A6D79A2BDE87&tab=juridicas&utm_source=emBlue%20-%20DIARIO&utm_medium=email&utm_term=&utm_content=&utm_campaign=DIARIO%20-%20Newsletter%20Diario%209/06
}
//exit;
	*/
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>

</head>

<body>

	<iframe id="abeledo" src="http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2" width="0" height="0"></iframe>
	
	<iframe id="la_ley" src="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" width="0" height="0" style="display:none; " ></iframe>
	
	<iframe id="ifrm" src=''  width="100%" height="300px"></iframe>
	
<form id="Fabeledo" name="Fabeledo"  action="" method="post" target="_self"></form>




<!--
<a href="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank">La Ley Online</a>-->

<script language="javascript" type="text/javascript">
var web = window.location.href;
	//alert(web);
var Web = web.split("=");
var www = "";
for(i=1;i<Web.length;i++){
	www = www + Web[i];

}
url = 'http://' + www;
alert(url);
var myWindow;
//var url = 'http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1';

//function openWin() {
    myWindow = window.open(url, "la_ley", "");
//}

/*
//function changeIframeSrc(id, url) {
var id = 'ifrm';
//var url = 'http://www.abeledoperrotonline2.com/maf/app/documentVM?src=externalLink&crumb-action=replace&docguid=iC3DD0C0178AF7D13EC9213526AC4B537&tab=juridicas&utm_source=emBlue%20-%20DIARIO&utm_medium=email&utm_term=&utm_content=&utm_campaign=DIARIO%20-%20Newsletter%20Diario%2030/06';
   // if (!document.getElementById) return;
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = www;
		}
        //return false;
   // }
   // return true;
//}
*/
/*
var x = document.getElementById("LL_texto").src;
alert("x" + x);
var xx= document.getElementById("LL_texto");

window.frames['xx'].location.replace('http://www.jus.mendoza.gov.ar');
*/

/*document.getElementById('Fabeledo').action = www;
//document.getElementById('Fabeledo').submit();
var el = document.getElementById('LL_texto');
//window.frames['LL_texto'].location.replace(www)
//el.src = www;
//alert(www);
//window.frames['LL_texto'].location = www;*/
</script>
<script language="javascript" type="text/javascript">
/*
var myWindow;
var url = 'http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1';

function openWin() {
    myWindow = window.open(url, "la_ley", "");
}

function closeWin() {
    if (myWindow) {
        myWindow.close();
    }
}

function checkWin() {
    if (!myWindow) {
        document.getElementById("msg").innerHTML = "'myWindow' has never been opened!";
    } else {
        if (myWindow.closed) { 
            document.getElementById("msg").innerHTML = "'myWindow' has been closed!";
        } else {
            document.getElementById("msg").innerHTML = "'myWindow' has not been closed!";
        }
    }	
}
*/

</script>
<!--
<button onclick="openWin()">Open "myWindow"</button>
<button onclick="closeWin()">Close "myWindow"</button>
<br><br>
<button onclick="checkWin()">Has "myWindow" been closed?</button>
<br><br>
<div id="msg"></div>
-->

<?php
$c = 'BIGipServerLALEY-PROD-APP-9000';
?>


</body>
</html>
