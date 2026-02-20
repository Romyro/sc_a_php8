<?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");

$guarda=$jurisprudencia->Execute("INSERT into consultas_tmp SET fecha=current_date(),usuario='$clave',base='$base',sumario='$sumario'") or DIE($jurisprudencia->ErrorMsg());
print("
<script>alert('Sumario: $sumario GUARDADO');
history.back()</script>");
?>