<?php
/**
	................ VARIABLE DE INGRESO .........................
			$SID : sesion activa;
	..............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			echo "<center><b>Imposible Mostrar la Página Solicitada...</b></center>";
			exit;
			}
	$coneccion = "juris_carga";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
   $thes=$jurisprudencia->Execute("SELECT thesauro,count(*) as tot  FROM sc_sumarios group by thesauro order by thesauro") or DIE($jurisprudencia->ErrorMsg());
   $thes_numRows=0;
   $thes__totalRows=$thes->RecordCount();
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function buscavoz() {
var voces = form1.principal.value;
var setup = "statusbar=0,toolbar=0,scrollbar=0,width=780,height=570,top=0,left=0";
var archivo = "buscasumarios.php?SID=" + SID + "&voz=" + voces;
var modify=window.open(archivo,"VerRegistro",setup);
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);


function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}
//-->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="titulos" style="position:absolute; left:214px; top:8px; width:389px; height:19px; z-index:1; background-color: #D9E6F2; layer-background-color: #D9E6F2; border: 1px none #000000"> 
  <p align="center"><b><font face="Arial, Helvetica, sans-serif" size="3">Sistema 
    de Rastreo de Informaci&oacute;n.</font></b></p>
</div>
<div id="thesauro" style="position:absolute; left:113px; top:54px; width:618px; height:130px; z-index:2; background-color: #CCD1C9; layer-background-color: #CCD1C9; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td width="98%"> 
        <div align="center"><font color="#FFFFFF">Selecci&oacute;n de Registros 
          a partir del Thesauro: &quot;Pulse sobre la voz que desee consultar&quot;</font></div>
      </td>
      <td width="2%" align="center" valign="middle"> 
        <input type="submit" name="Submit2" value="x" onClick="MM_showHideLayers('thesauro','','hide')" style="font-size:10px">
      </td>
    </tr>
  </table>
  <br>
  <form name="form1" method="post" action="">
    <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td> 
          <div align="center">
            <select name="principal" size="15" onclick="buscavoz()">
              <?php
  if ($thes__totalRows > 0){
    $thes__index=0;
    $thes->MoveFirst();
    WHILE ($thes__index < $thes__totalRows){
?>
              <OPTION VALUE="<?php echo $thes->Fields("thesauro")?>"> 
              <?php echo $thes->Fields("thesauro") ." (" .$thes->Fields('tot') .")";?>
              </OPTION>
              <?php
      $thes->MoveNext();
      $thes__index++;
    }
    $thes__index=0;  
    $thes->MoveFirst();
  }
?>
            </select>
          </div>
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="botonera" style="position:absolute; left:8px; top:90px; width:104px; height:292px; z-index:3"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td>
        <input type="submit" name="Submit" value="Thesauro" style="font-size:10px" onClick="MM_showHideLayers('thesauro','','show')">
      </td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
  
</div>
</body>
</html>
<?php
  $thes->Close();
?>

