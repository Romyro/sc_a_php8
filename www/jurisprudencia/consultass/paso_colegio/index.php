<?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../adodb/adodb.inc.php");
  require("./../Connections/listas.php");
?><?php
$str = " WHERE fecha='2002/03/04' ";
?><?php
   $busca_textos=$listas->Execute("SELECT * FROM textos $str") or DIE($listas->ErrorMsg());
   $busca_textos_numRows=0;
   $busca_textos__totalRows=$busca_textos->RecordCount();
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $busca_textos_numRows = $busca_textos_numRows + $Repeat1__numRows;
?><?php
// ................ ESCRIBE ARCHIVOS .................
while (($Repeat1__numRows-- != 0) && (!$busca_textos->EOF)) 
{
	$dir =$busca_textos->Fields("tribunal");
if ($dir !='012904') {
	$nom =$busca_textos->Fields("nro_expte") ."_" .$busca_textos->Fields("foja") .".htm";
	$text =$busca_textos->Fields("texto");
	$file = fopen ("/home/colegio/" .$dir ."/" .$nom, "w");

echo $dir ."/" .$nom ."<br>";
	if (!$file) {
    	echo "<p>Unable to open remote file for writing.\n";
	    exit;
	}
	
	/* Write the data here. */
	fputs ($file, $text);
	fclose ($file);
}
  $Repeat1__index++;
  $busca_textos->MoveNext();
  }
?>
<html>
<head>
<title>Untitled Document</title>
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
  $busca_textos->Close();
?>

