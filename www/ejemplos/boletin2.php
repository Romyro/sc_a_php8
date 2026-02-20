<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
http://www.w3schools.com/jsref/prop_win_closed.asp


<a href="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank">La Ley Online</a>

<script language="javascript" type="text/javascript">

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

</script>

<button onclick="openWin()">Open "myWindow"</button>
<button onclick="closeWin()">Close "myWindow"</button>
<br><br>
<button onclick="checkWin()">Has "myWindow" been closed?</button>
<br><br>
<div id="msg"></div>


<?php
$c = 'BIGipServerLALEY-PROD-APP-9000';
?>


</body>
</html>
