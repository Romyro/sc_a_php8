<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?>
<?php
$coneccion = "juris_consulta";
?>
<?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../adodb/adodb.inc.php");
  require("./../../../Connections/jurisprudencia.php");
?>
<?php
   $corte=$jurisprudencia->Execute("SELECT count(*) as total_sumarios  FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $corte_numRows=0;
   $corte__totalRows=$corte->RecordCount();
?>
<html>
<head>
<title>buscador jurisprudencia</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
<!--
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

function MM_timelinePlay(tmLnName, myID) { //v1.2
  //Copyright 1997 Macromedia, Inc. All rights reserved.
  var i,j,tmLn,props,keyFrm,sprite,numKeyFr,firstKeyFr,propNum,theObj,firstTime=false;
  if (document.MM_Time == null) MM_initTimelines(); //if *very* 1st time
  tmLn = document.MM_Time[tmLnName];
  if (myID == null) { myID = ++tmLn.ID; firstTime=true;}//if new call, incr ID
  if (myID == tmLn.ID) { //if Im newest
    setTimeout('MM_timelinePlay("'+tmLnName+'",'+myID+')',tmLn.delay);
    fNew = ++tmLn.curFrame;
    for (i=0; i<tmLn.length; i++) {
      sprite = tmLn[i];
      if (sprite.charAt(0) == 's') {
        if (sprite.obj) {
          numKeyFr = sprite.keyFrames.length; firstKeyFr = sprite.keyFrames[0];
          if (fNew >= firstKeyFr && fNew <= sprite.keyFrames[numKeyFr-1]) {//in range
            keyFrm=1;
            for (j=0; j<sprite.values.length; j++) {
              props = sprite.values[j]; 
              if (numKeyFr != props.length) {
                if (props.prop2 == null) sprite.obj[props.prop] = props[fNew-firstKeyFr];
                else        sprite.obj[props.prop2][props.prop] = props[fNew-firstKeyFr];
              } else {
                while (keyFrm<numKeyFr && fNew>=sprite.keyFrames[keyFrm]) keyFrm++;
                if (firstTime || fNew==sprite.keyFrames[keyFrm-1]) {
                  if (props.prop2 == null) sprite.obj[props.prop] = props[keyFrm-1];
                  else        sprite.obj[props.prop2][props.prop] = props[keyFrm-1];
        } } } } }
      } else if (sprite.charAt(0)=='b' && fNew == sprite.frame) eval(sprite.value);
      if (fNew > tmLn.lastFrame) tmLn.ID = 0;
  } }
}

function MM_timelineStop(tmLnName) { 

  if (document.MM_Time == null) MM_initTimelines(); //if *very* 1st time
  if (tmLnName == null)  //stop all
    for (var i=0; i<document.MM_Time.length; i++) document.MM_Time[i].ID = null;
  else document.MM_Time[tmLnName].ID = null; //stop one
}

function MM_timelineIra(tmLnName, fNew, numGotos) {
  var i,j,tmLn,props,keyFrm,sprite,numKeyFr,firstKeyFr,lastKeyFr,propNum,theObj;
  if (document.MM_Time == null) MM_initTimelines(); //if *very* 1st time
  tmLn = document.MM_Time[tmLnName];
  if (numGotos != null)
    if (tmLn.gotoCount == null) tmLn.gotoCount = 1;
    else if (tmLn.gotoCount++ >= numGotos) {tmLn.gotoCount=0; return}
  jmpFwd = (fNew > tmLn.curFrame);
  for (i = 0; i < tmLn.length; i++) {
    sprite = (jmpFwd)? tmLn[i] : tmLn[(tmLn.length-1)-i]; //count bkwds if jumping back
    if (sprite.charAt(0) == "s") {
      numKeyFr = sprite.keyFrames.length;
      firstKeyFr = sprite.keyFrames[0];
      lastKeyFr = sprite.keyFrames[numKeyFr - 1];
      if ((jmpFwd && fNew<firstKeyFr) || (!jmpFwd && lastKeyFr<fNew)) continue; //skip if untouchd
      for (keyFrm=1; keyFrm<numKeyFr && fNew>=sprite.keyFrames[keyFrm]; keyFrm++);
      for (j=0; j<sprite.values.length; j++) {
        props = sprite.values[j];
        if (numKeyFr == props.length) propNum = keyFrm-1 //keyframes only
        else propNum = Math.min(Math.max(0,fNew-firstKeyFr),props.length-1); //or keep in legal range
        if (sprite.obj != null) {
          if (props.prop2 == null) sprite.obj[props.prop] = props[propNum];
          else        sprite.obj[props.prop2][props.prop] = props[propNum];
      } }
    } else if (sprite.charAt(0)=='b' && fNew == sprite.frame) eval(sprite.value);
  }
  tmLn.curFrame = fNew;
  if (tmLn.ID == 0) eval('MM_timelinePlay(tmLnName)');
}

function MM_initTimelines() { //v4.0
    //MM_initTimelines() Copyright 1997 Macromedia, Inc. All rights reserved.
    var ns = navigator.appName == "Netscape";
    var ns4 = (ns && parseInt(navigator.appVersion) == 4);
    var ns5 = (ns && parseInt(navigator.appVersion) > 4);
    document.MM_Time = new Array(3);
    document.MM_Time[0] = new Array(3);
    document.MM_Time["Timeline1"] = document.MM_Time[0];
    document.MM_Time[0].MM_Name = "Timeline1";
    document.MM_Time[0].fps = 15;
    document.MM_Time[0][0] = new String("sprite");
    document.MM_Time[0][0].slot = 1;
    if (ns4)
        document.MM_Time[0][0].obj = document["uno"];
    else if (ns5)
        document.MM_Time[0][0].obj = document.getElementById("uno");
    else
        document.MM_Time[0][0].obj = document.all ? document.all["uno"] : null;
    document.MM_Time[0][0].keyFrames = new Array(1, 10);
    document.MM_Time[0][0].values = new Array(4);
    if (ns5)
        document.MM_Time[0][0].values[0] = new Array("205px", "190px", "175px", "160px", "145px", "130px", "115px", "100px", "85px", "70px");
    else
        document.MM_Time[0][0].values[0] = new Array(205,190,175,160,145,130,115,100,85,70);
    document.MM_Time[0][0].values[0].prop = "left";
    if (ns5)
        document.MM_Time[0][0].values[1] = new Array("100px", "106px", "113px", "119px", "126px", "132px", "139px", "145px", "152px", "158px");
    else
        document.MM_Time[0][0].values[1] = new Array(100,106,113,119,126,132,139,145,152,158);
    document.MM_Time[0][0].values[1].prop = "top";
    if (!ns4) {
        document.MM_Time[0][0].values[0].prop2 = "style";
        document.MM_Time[0][0].values[1].prop2 = "style";
    }
    if (ns5)
        document.MM_Time[0][0].values[2] = new Array("0px", "36px", "72px", "108px", "144px", "180px", "216px", "252px", "288px", "324px");
    else
        document.MM_Time[0][0].values[2] = new Array(0,36,72,108,144,180,216,252,288,324);
    document.MM_Time[0][0].values[2].prop = "width";
    if (!ns4)
        document.MM_Time[0][0].values[2].prop2 = "style";
    if (ns5)
        document.MM_Time[0][0].values[3] = new Array("0px", "22px", "45px", "67px", "90px", "112px", "135px", "157px", "180px", "203px");
    else
        document.MM_Time[0][0].values[3] = new Array(0,22,45,67,90,112,135,157,180,203);
    document.MM_Time[0][0].values[3].prop = "height";
    if (!ns4)
        document.MM_Time[0][0].values[3].prop2 = "style";
    document.MM_Time[0][1] = new String("behavior");
    document.MM_Time[0][1].frame = 1;
    document.MM_Time[0][1].value = "MM_showHideLayers('mentres','','hide','mendos','','hide')";
    document.MM_Time[0][2] = new String("behavior");
    document.MM_Time[0][2].frame = 10;
    document.MM_Time[0][2].value = "MM_timelineStop('Timeline1');MM_showHideLayers('menuno','','show')";
    document.MM_Time[0].lastFrame = 10;
    document.MM_Time[1] = new Array(3);
    document.MM_Time["Timeline2"] = document.MM_Time[1];
    document.MM_Time[1].MM_Name = "Timeline2";
    document.MM_Time[1].fps = 15;
    document.MM_Time[1][0] = new String("sprite");
    document.MM_Time[1][0].slot = 1;
    if (ns4)
        document.MM_Time[1][0].obj = document["dos"];
    else if (ns5)
        document.MM_Time[1][0].obj = document.getElementById("dos");
    else
        document.MM_Time[1][0].obj = document.all ? document.all["dos"] : null;
    document.MM_Time[1][0].keyFrames = new Array(1, 10);
    document.MM_Time[1][0].values = new Array(5);
    if (ns5)
        document.MM_Time[1][0].values[0] = new Array("175px", "163px", "152px", "140px", "128px", "117px", "105px", "93px", "82px", "70px");
    else
        document.MM_Time[1][0].values[0] = new Array(175,163,152,140,128,117,105,93,82,70);
    document.MM_Time[1][0].values[0].prop = "left";
    if (ns5)
        document.MM_Time[1][0].values[1] = new Array("100px", "106px", "113px", "119px", "126px", "132px", "139px", "145px", "152px", "158px");
    else
        document.MM_Time[1][0].values[1] = new Array(100,106,113,119,126,132,139,145,152,158);
    document.MM_Time[1][0].values[1].prop = "top";
    if (!ns4) {
        document.MM_Time[1][0].values[0].prop2 = "style";
        document.MM_Time[1][0].values[1].prop2 = "style";
    }
    if (ns5)
        document.MM_Time[1][0].values[2] = new Array("0px", "36px", "72px", "108px", "144px", "180px", "216px", "252px", "288px", "325px");
    else
        document.MM_Time[1][0].values[2] = new Array(0,36,72,108,144,180,216,252,288,325);
    document.MM_Time[1][0].values[2].prop = "width";
    if (!ns4)
        document.MM_Time[1][0].values[2].prop2 = "style";
    if (ns5)
        document.MM_Time[1][0].values[3] = new Array("0px", "22px", "45px", "67px", "90px", "112px", "135px", "157px", "180px", "203px");
    else
        document.MM_Time[1][0].values[3] = new Array(0,22,45,67,90,112,135,157,180,203);
    document.MM_Time[1][0].values[3].prop = "height";
    if (!ns4)
        document.MM_Time[1][0].values[3].prop2 = "style";
    document.MM_Time[1][0].values[4] = new Array("15","15");
    document.MM_Time[1][0].values[4].prop = "zIndex";
    if (!ns4)
        document.MM_Time[1][0].values[4].prop2 = "style";
    document.MM_Time[1][1] = new String("behavior");
    document.MM_Time[1][1].frame = 10;
    document.MM_Time[1][1].value = "MM_timelineStop('Timeline2');MM_showHideLayers('mendos','','show')";
    document.MM_Time[1][2] = new String("behavior");
    document.MM_Time[1][2].frame = 1;
    document.MM_Time[1][2].value = "MM_showHideLayers('mentres','','hide','menuno','','hide')";
    document.MM_Time[1].lastFrame = 10;
    document.MM_Time[2] = new Array(3);
    document.MM_Time["Timeline3"] = document.MM_Time[2];
    document.MM_Time[2].MM_Name = "Timeline3";
    document.MM_Time[2].fps = 15;
    document.MM_Time[2][0] = new String("sprite");
    document.MM_Time[2][0].slot = 1;
    if (ns4)
        document.MM_Time[2][0].obj = document["tres"];
    else if (ns5)
        document.MM_Time[2][0].obj = document.getElementById("tres");
    else
        document.MM_Time[2][0].obj = document.all ? document.all["tres"] : null;
    document.MM_Time[2][0].keyFrames = new Array(1, 10);
    document.MM_Time[2][0].values = new Array(4);
    if (ns5)
        document.MM_Time[2][0].values[0] = new Array("235px", "217px", "198px", "180px", "162px", "143px", "125px", "107px", "88px", "70px");
    else
        document.MM_Time[2][0].values[0] = new Array(235,217,198,180,162,143,125,107,88,70);
    document.MM_Time[2][0].values[0].prop = "left";
    if (ns5)
        document.MM_Time[2][0].values[1] = new Array("100px", "106px", "113px", "119px", "126px", "132px", "139px", "145px", "152px", "158px");
    else
        document.MM_Time[2][0].values[1] = new Array(100,106,113,119,126,132,139,145,152,158);
    document.MM_Time[2][0].values[1].prop = "top";
    if (!ns4) {
        document.MM_Time[2][0].values[0].prop2 = "style";
        document.MM_Time[2][0].values[1].prop2 = "style";
    }
    if (ns5)
        document.MM_Time[2][0].values[2] = new Array("0px", "36px", "72px", "108px", "144px", "180px", "216px", "252px", "288px", "324px");
    else
        document.MM_Time[2][0].values[2] = new Array(0,36,72,108,144,180,216,252,288,324);
    document.MM_Time[2][0].values[2].prop = "width";
    if (!ns4)
        document.MM_Time[2][0].values[2].prop2 = "style";
    if (ns5)
        document.MM_Time[2][0].values[3] = new Array("0px", "22px", "45px", "67px", "90px", "112px", "135px", "157px", "180px", "203px");
    else
        document.MM_Time[2][0].values[3] = new Array(0,22,45,67,90,112,135,157,180,203);
    document.MM_Time[2][0].values[3].prop = "height";
    if (!ns4)
        document.MM_Time[2][0].values[3].prop2 = "style";
    document.MM_Time[2][1] = new String("behavior");
    document.MM_Time[2][1].frame = 10;
    document.MM_Time[2][1].value = "MM_timelineStop('Timeline3');MM_showHideLayers('mentres','','show')";
    document.MM_Time[2][2] = new String("behavior");
    document.MM_Time[2][2].frame = 1;
    document.MM_Time[2][2].value = "MM_showHideLayers('mendos','','hide','menuno','','hide')";
    document.MM_Time[2].lastFrame = 10;
    for (i=0; i<document.MM_Time.length; i++) {
        document.MM_Time[i].ID = null;
        document.MM_Time[i].curFrame = 0;
        document.MM_Time[i].delay = 1000/document.MM_Time[i].fps;
    }
}
//-->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000" onLoad="MM_showHideLayers('estadisticas','','show')">
<div id="mentres" style="position:absolute; left:83px; top:174px; width:302px; height:170px; z-index:17; visibility: hidden"> 
  <p align="center"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Acordadas 
    - Autos Administrativos Resoluciones de Presidencia</font></b></p>
    
  <p align="justify"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><b><u>B&uacute;squeda 
    por Voces:</u></b>Nos permite rastrear Acordadas, Autos Administrativos y/o 
    Resoluciones de Presidencia a partir de la voz indicada.<br>
    <b><u>B&uacute;squeda por N&uacute;mero:</u></b> Localiza informaci&oacute;n 
    a partir del n&uacute;mero de acordada, Auto o Resoluci&oacute;n.<br>
    <u><b>B&uacute;squeda Avanzada:</b></u> Tipee las voces que necesita y filtrando 
    la informaci&oacute;n por tipo de fallo, por fecha, etc.</font></p>
</div>
<div id="mendos" style="position:absolute; left:92px; top:164px; width:284px; height:174px; z-index:18; visibility: hidden"> 
  <div align="center">
    <p><b><font size="2" face="Verdana, Arial, Helvetica, sans-serif">
	Jurisprudencia <br>C&aacute;maras: Civiles, Penales, Laborales</font></b> </p>
    <p align="justify"><b><font size="1"><u><font face="Verdana, Arial, Helvetica, sans-serif">Lista 
      de Voces Jur&iacute;dicas:</font></u> </font></b><font size="1" face="Verdana, Arial, Helvetica, sans-serif">Listado 
      de todas las voces que se han utilizado en los registros de Jurisprudencia 
      de las distintas C&aacute;mara. A partir de ellas podr&aacute; generar b&uacute;squedas 
      espec&iacute;ficas.<br>
      <b><u>B&uacute;squeda Libre:</u></b> Tipee Ud. las voces que necesita localizar<br>
      <u><b>B&uacute;squeda Avanzada:</b></u> Tipee las voces que necesita y filtrando 
      la informaci&oacute;n por una C&aacute;mara en particular o por fecha. Podr&aacute; 
      ,buscar por n&uacute;mero de expediente, car&aacute;tula, etc.</font> </p>
  </div>
</div>
<div id="publicidad" style="position:absolute; left:29px; top:10px; width:374px; height:64px; z-index:6"> 
  <div align="center"> 
    <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Sistema 
      de Consultas Documental</b><br>
      Jurisprudencia de la Suprema Corte de Justicia<br>
      Jurisprudencia de C&aacute;maras Civiles, Laborales y Penales<br>
      Digesto Administrativo de la Suprema Corte de Justicia</font></p>
  </div>
</div>
<div id="estadisticas" style="position:absolute; left:41px; top:167px; width:383px; height:127px; z-index:12; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#C1B7A2">
    <tr>
      <td>
        <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><i><b>Estad&iacute;sticas 
          sistema de Jurisprudencia</b></i></font></div>
      </td>
    </tr>
  </table><br>
  <table width="92%" border="1" cellspacing="0" cellpadding="0" align="center" height="67">
    <tr>
      <td valign="middle" height="67"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0" height="31">
          <tr> 
            <td align="right" width="63%" height="8"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              Suprema Corte:</font></b></td>
            <td width="37%" height="8"> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              <?php echo $corte->Fields("total_sumarios")?>
              </font></td>
          </tr>
          <tr> 
            <td align="right" width="63%"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              C&aacute;maras:</font></b></td>
            <td width="37%"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"> 
              * En Construcci&oacute;n</font></td>
          </tr>
          <tr> 
            <td align="right" width="63%"> <font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Digesto 
              Administrativo:</b></font></td>
            <td width="37%"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">* 
              En Construcci&oacute;n</font></td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<div id="uno" style="position:absolute; left:205px; top:100px; width:0px; height:0px; z-index:13; background-color: #E1E0D5; layer-background-color: #E1E0D5; border: 1px none #000000"> 
</div>

<div id="dos" style="position:absolute; left:175px; top:100px; width:0px; height:0px; z-index:15; background-color: #D2CBC1; layer-background-color: #D2CBC1; border: 1px none #000000"></div>
<div id="tres" style="position:absolute; left:235px; top:100px; width:0px; height:0px; z-index:14; background-color: #CBD7DA; layer-background-color: #CBD7DA; border: 1px none #000000"></div>
<div id="menuno" style="position:absolute; left:80px; top:169px; width:303px; height:155px; z-index:19; visibility: hidden"> 
  <p align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>
  Jurisprudencia<br>Suprema Corte de Justicia</b></font></p>
  <p align="justify"><font face="Arial, Helvetica, sans-serif" size="2"><font face="Verdana, Arial, Helvetica, sans-serif" size="1"><b><u><font size="2"><a href="buscar/voces.php">Lista 
    de Voces Jur&iacute;dicas:</a></font></u></b> Listado de todas las voces que 
    se han utilizado en los registros de Jurisprudencia de la Sup. Corte. A partir 
    de ellas podr&aacute; generar b&uacute;squedas espec&iacute;ficas.<br>
    <b><u><font size="2">B&uacute;squeda Libre:</font></u></b> Tipee Ud. las voces 
    que necesita localizar<br>
    <u><b><font size="2">B&uacute;squeda Avanzada:</font></b></u> Tipee las voces 
    que necesita y filtrando la informaci&oacute;n por una Sala en particular 
    o por fecha. Podr&aacute; ,buscar por n&uacute;mero de expediente, car&aacute;tula, 
    etc.</font></font></p>
</div>
</body>
</html>
<?php
  $corte->Close();
?>
