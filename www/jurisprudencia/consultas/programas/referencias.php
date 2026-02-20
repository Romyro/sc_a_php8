<?php
	$coneccion = "juris_carga";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
   $Referencias=$jurisprudencia->Execute("SELECT * FROM sc_r_fallos") or DIE($jurisprudencia->ErrorMsg());
   $Referencias_numRows=0;
   $Referencias__totalRows=$Referencias->RecordCount();
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $Referencias_numRows = $Referencias_numRows + $Repeat1__numRows;
?><?php
function convierte($regis,$lin) {


}

?><?php 
	//$rr=$jurisprudencia->Execute("INSERT sc_ofallos_copia SET id_fallo='$id',relaciona = '$ref' ") or DIE($jurisprudencia->ErrorMsg());
	//$rr=$jurisprudencia->Execute("DELETE sc_ofallos WHERE id_fallo='$id' ") or DIE($jurisprudencia->ErrorMsg());
	//$pos = strpos($ref,"Idem");
	//$nu = substr($ref,4,strlen($ref));
	//$reem = str_replace("L.A. ","LA",$ref);

while (($Repeat1__numRows-- != 0) && (!$Referencias->EOF)) { 
	$libro = "";
	$fojas = "";
	$id			= $Referencias->Fields("id");
	$id_fallo	= $Referencias->Fields("id_fallo");
	$libro 		= $Referencias->Fields("libro");
	$fojas		= $Referencias->Fields("fojas");
	$fojas		= trim($fojas);
	
	$reem = str_replace("L","",$libro);
	$rr=$jurisprudencia->Execute("UPDATE sc_r_fallos SET libro='$reem' WHERE id='$id' ") or DIE($jurisprudencia->ErrorMsg());
			

  $Repeat1__index++;
  $Referencias->MoveNext();
  }
?>
<html>
<head>
<title>Procesa Referencias</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000">
</body>
</html>
<?php
  $Referencias->Close();
?>