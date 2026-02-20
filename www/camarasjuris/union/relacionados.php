<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>RELACIONADOS</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<p>Relacionar los fallos subidos a cc_fallos con los sumarios correspondientes en cc_sumarios; después de usar subir3.php</p>

<?PHP
//relacionar($db);

function relacionar($db){
	$cs=0; //cantidad de sumarios por fallo;
	$ts=0; //cantidad total de sumarios en todos los fallos
	$rg=0; //relacionados dados de alta
	$sql = "SELECT cc_fallos.id, cc_fallos.fallo ";
	$sql.= "FROM cc_fallos, cc_sumarios ";
	$sql.= "WHERE cc_fallos.fallo = cc_sumarios.fallo ";
	$sql.= "AND cc_fallos.id > 17215 ";
	$sql.= "AND cc_fallos.relacionados IS NULL ";
	$sql.= "GROUP BY cc_fallos.id ";
	$sql.= "ORDER BY cc_fallos.id ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); echo "Fallos encontrados ".$can."<br>"; //exit;
	if($can>0){
		while(!$res->EOF){
			$id = "";
			$id = $res->fields['id'];	
			$fallo = ""; 
			$fallo = $res->fields['fallo'];
			
		//* CONSULTAR SUMARIOS RELACIONADOS AL FALLO
			$q = "SELECT cc_sumarios.sumario FROM cc_sumarios ";
			$q.= "WHERE cc_sumarios.fallo LIKE '".$fallo."' ";
			$r = $db->Execute($q) or die("Error in query: $q. " . $db->ErrorMsg());
			$c = $r->RecordCount(); //echo $c; exit;
			if($c>0){
				$cs = 0; $relacionados = "";
				while(!$r->EOF){
					$cs++; 
					$ts++;
					$sumario = "";
					$sumario = $r->fields['sumario'];
					if($sumario!=""){
						if($relacionados==""){$relacionados=$sumario; }
						else{$relacionados.="-".$sumario; }						
					}else{echo "ERROR, ERROR, ERROR"; exit; }
					
					$r->MoveNext();
				}
				echo "<br>id: ".$id. " Fallo: ".$fallo." Relacionados: ".$cs."<br>".$relacionados."<br>";
				$q1 = "UPDATE cc_fallos SET cc_fallos.relacionados = '".$relacionados."' ";
				$q1.= "WHERE cc_fallos.id LIKE '".$id."' "; echo $q1."<br>"; //exit;			
				$r1 = $db->Execute($q1) or die("Error in query: $q1. " . $db->ErrorMsg());
				$a1 = $db->Affected_Rows();
				if($a1==1){$rg++; echo "SI<br>"; }
				else{echo "NO<br>"; }
			}//($c>0)
			
		//* FIN CONSULTAR SUMARIOS RELACIONADOS AL FALLO
			$res->MoveNext();
		}//while(!$res->EOF)			
	}//($can>0)
	echo "<hr>Total de sumarios procesados: ".$ts."<br>"; 
	echo "<br>Total de relacionados actualizados: ".$rg."<br> <br>";
}

?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

