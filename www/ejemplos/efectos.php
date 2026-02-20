<html>
<!--http://bluecrims.wordpress.com/javascript-show-hide-div-with-dhtml-fade-effect/-->
<head>
<style TYPE="text/css">
#coverlogin{
width: 320px;
height: 0.1em; 
overflow:hidden;
visibility: hidden;
}
#loginbox{
width: 300px;
height: auto;
border: 1px solid #62C1A3;
background-color: #9ADAC9;
color:white;
}
</style>
 
<script type="text/javascript">
var hh=0;
var inter;
function ShowBox()
{
     document.getElementById("behindText").style.display='none';
     if(hh==80){
         clearInterval(inter);
         return;
     }
     obj = document.getElementById("coverlogin");
     obj.style.visibility = 'visible';
     hh+=2;
     obj.style.height = hh + 'px';
     setTimeout('document.getElementById("closeMe").style.display=""',300);
}
  
function HideBox()
{
     obj = document.getElementById("coverlogin");
     if(hh==2){
         obj.style.visibility = 'hidden';
         obj.style.height = '0.1em';
         clearInterval(inter);
         return;
     }
 
     hh-=2;
     obj.style.height = hh + 'px';
     setTimeout('document.getElementById("closeMe").style.display="none"',300);
     setTimeout('document.getElementById("behindText").style.display=""',600);
}
</script>
</head>
 
 
<body>
 
<div style="background-color:#FF9999;width:300px;">&nbsp;
    <a href="#" ONCLICK="inter=setInterval('ShowBox()',3);return false;">Click to Show the box</a>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <span align="right" id="closeMe" style="display:none">
        <a href="#" ONCLICK="inter=setInterval('HideBox()',3);return false;">Close ME</a>
    </span>
</div>
 
 
<div ID="coverlogin">
    <div ID="loginbox"><BR/>Now you can see what's inside the box!<BR/>
        <p align="center"><a href="#" ONCLICK="inter=setInterval('HideBox()',3);return false;">Close ME</a></p>
    </div>
</div>
 
 
<div id="behindText">
    Text Behind Box.
</div>
<div id="demo"></div>
<script language="javascript" type="text/javascript">

var cont = window.controllers
alert(cont);
var conLen = cont.length;
var text = "<ul>";
var i = 0;
for (i = 0; i < conLen; i++) {
    text += "<li>" + cont[i] + "</li>";
}
text+= "</ul>";
document.getElementById("demo").innerHTML = text;
</script>
 
</body>
</html>