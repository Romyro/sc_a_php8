<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2">
<title>Untitled Document</title>


<script type="text/javascript" src="funciones/prototype.js"></script>
<script type="text/javascript" src="funciones/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="funciones/lightbox.js"></script>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />

</head>

<body>
<div id="fotos">
 
</div>
</body>
</html>

<script>
mostrarF();
function mostrarF(){
	var fo = "";
	for(i=1;i<98;i++){
		f= '<a href="fotos/0' + i + '.JPG" ';
		f+='rel="lightbox[roadtrip]"> ';
		f+='<img src="fotos/0' + i + '.JPG" ';
		f+='width="60" height="40"></a>';
		fo+=f;		
	}
	document.getElementById('fotos').innerHTML = fo;
}
</script>
<!--<a href="fotos/DSC00010.png" rel="lightbox[roadtrip]"><img src="fotos/DSC00010.png" width="60" height="40"></a>
<a href="fotos/DSC00011.png" rel="lightbox[roadtrip]"><img src="fotos/DSC00011.png" width="60" height="40"></a>
<a href="fotos/DSC00012.png" rel="lightbox[roadtrip]"><img src="fotos/DSC00012.png" width="60" height="40"></a>-->