<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

<p>Click the button to do a case-insensitive search for "w3schools" in a string.</p>

<button onclick="myFunction()">Try it</button>

<p id="demo"></p>

<script>
/*
function myFunction() {
  var str = "Visit W3Schools";
  var patt1 = /w3schools/i;
  var result = str.match(patt1);
  document.getElementById("demo").innerHTML = result;
}
*/

function myFunction() {
  var voz = "CADUCIDAD DE INSTANCIA";
  var vz = "TERMINACION DEL PROCESO -CADUCIDAD DE INSTANCIA- ACTO UTIL - CADUCIDAD TRIMESTRAL - CADUCIDAD DE LA INSCRIPCION";
  var esta = "no";
  var V = vz.split("-");
  var i = 0;
  for(i=0; i< V.length; i++){
  	//alert(V[i]);
  	if(voz==V[i]){
	//	alert
		esta="si"; 
	}
  }
	 document.getElementById("demo").innerHTML = V + "\n" + esta;
}
</script>

</body>
</html>
