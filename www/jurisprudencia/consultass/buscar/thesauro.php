<?php
$coneccion = "juris_consulta";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
	if (!$indice)  {$indice = 'A';}
	$str = " WHERE thesauro like('$indice%') ORDER BY thesauro,voces";
?><?php
   $solothes=$jurisprudencia->Execute("SELECT thesauro,count(*) as tot   FROM sc_sumarios where thesauro like('$indice%') group by thesauro order by thesauro") or DIE($jurisprudencia->ErrorMsg());
   $solothes_numRows=0;
   $solothes__totalRows=$solothes->RecordCount();
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
<!--
var ind = "<?php echo $indice;?>"
function buscar() {
location.href="voces.php?principal=" + form1.principal.value + "&indice=" + ind;
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

function MM_findObj(n, d) { //v4.0
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && document.getElementById) x=document.getElementById(n); return x;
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
<div id="indice" style="position:absolute; left:39px; top:6px; width:674px; height:31px; z-index:2"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><b>Indice - Suprema Corte de Justicia</b></td>
    </tr>
    <tr> 
      <td align="center"><a href="thesauro.php?indice=a">A</a> - <a href="thesauro.php?indice=b">B</a> 
        - <a href="thesauro.php?indice=c">C</a> - <a href="thesauro.php?indice=d">D</a> 
        - <a href="thesauro.php?indice=e">E</a> - <a href="thesauro.php?indice=f">F</a> 
        - <a href="thesauro.php?indice=g">G</a> - <a href="thesauro.php?indice=h">H</a> 
        - <a href="thesauro.php?indice=i">I</a> - <a href="thesauro.php?indice=j">J</a> 
        - <a href="thesauro.php?indice=k">K</a>- <a href="thesauro.php?indice=l">L</a> 
        - <a href="thesauro.php?indice=m">M</a> - <a href="thesauro.php?indice=n">N</a> 
        - <a href="thesauro.php?indice=o">O</a> - <a href="thesauro.php?indice=p">P</a> 
        - <a href="thesauro.php?indice=q">Q</a> - <a href="thesauro.php?indice=r">R</a> 
        - <a href="thesauro.php?indice=s">S</a> - <a href="thesauro.php?indice=t">T</a> 
        - <a href="thesauro.php?indice=u">U</a> - <a href="thesauro.php?indice=v">V</a> 
        - <a href="thesauro.php?indice=w">W</a> - <a href="thesauro.php?indice=x">X</a> 
        - <a href="thesauro.php?indice=y">Y</a> - <a href="thesauro.php?indice=z">Z</a></td>
    </tr>
  </table>
</div>
<div id="thesauro" style="position:absolute; left:55px; top:68px; width:568px; height:420px; z-index:4; background-color: #DCD2CD; layer-background-color: #DCD2CD; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#000099">
    <tr> 
      <td height="2"><font color="#FFFFFF">Voces Principales - Thesauro - </font><font color="#FFFFFF">Indice 
        Solicitado: 
        <?
echo $indice;
?>
        </font> </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td height="229"> 
        <p align="center">Seleccione una Voz para ver las Sub-voces asociadas</p>
        <form name="form1" method="post" action="">
          <div align="center"> 
            <select name="principal" size="20" onClick="buscar()">
              <?php
  if ($solothes__totalRows > 0){
    $solothes__index=0;
    $solothes->MoveFirst();
    WHILE ($solothes__index < $solothes__totalRows){
?>
              <option value="<?php echo $solothes->Fields("thesauro")?>"> 
              <?php echo strtolower($solothes->Fields("thesauro")) ." (" .$solothes->Fields("tot") .")";?>
              </option>
              <?php
      $solothes->MoveNext();
      $solothes__index++;
    }
    $solothes__index=0;  
    $solothes->MoveFirst();
  }
?>
            </select>
          </div>
        </form>
      </td>
    </tr>
  </table>
</div>
<div id="menu" style="position:absolute; left:643px; top:88px; width:107px; height:231px; z-index:5"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" height="94">
    <tr> 
      <td align="center"> 
        <input type="button" name="Button" value="Cerrar" onclick="javascript:window.close()" style="font-size:9px">
      </td>
    </tr>
    <tr> 
      <td align="center">&nbsp; </td>
    </tr>
    <tr> 
      <td align="center">&nbsp;</td>
    </tr>
  </table>
</div>
<?php
if (!$principal) {
	print("<script>
			thesauro.style.visibility='visible';
			muestravoz.style.visibility='hidden';
			contenedor.styel.visibility='hidden';			
			</script>");
			}
else {
	print("<script>
			thesauro.style.visibility='hidden';
			muestravoz.style.visibility='visible';
			contenedor.style.visibility='visible';			
			</script>");
			}

?>
</body>
</html>
<?php
  $solothes->Close();
?>
