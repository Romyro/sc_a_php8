<?php
error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("adodb-paginar.inc.php"); 
include("basicas.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php
$camposFal = array("fallo","fecha","expediente","actor","demandado","objeto","magistrados","instancia","circunscripcion","tipo","libro","fojas","existefallo","web","escaneado","ubicacion","recurso");
$longFal = count($camposFal);
$camposSum = array("sumario","materia","thesauro","voces","texto","fallo", "origen");
$longSum = count($camposSum);
$camposRef = array("id","norma","descripcion","numero","articulo","inciso","sumario");	
$longRef = count($camposRef);
$camposRel = array("id_relacion","fallo","sumario");
$longRel = count($camposRel);
$camposJc = array("id_fallo","fecha","numero","caratula","juez","instancia","sala","circunscripcion","tipo","libro","fojas","materia","voces","web","alta");
$longJc = count($camposJc);
?>
<?php
/*foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
	//${$clave} = $valor; //echo $clave."=".$valor;	
}// exit;
*/

$funcion="armarSql";
$tesauro="CODIGO CIVIL Y COMERCIAL DE LA NACION - CODIGO PROCESAL PENAL";
$libre="inconstitucionalidad parcial";
$fecha="01/10/2016"; 
$cota=">=";
$instancia="%";
$t="SIMPLE";
if($funcion=="armarSql"){ 
	$tabla = $t; //echo $tabla; exit;	
	$simple = false;
	$sqlFinal = "";	
	$sqlTesauro="";		
	$sqlTesauroSc = "(sc_sumarios.thesauro LIKE '%' OR sc_sumarios.voces LIKE '%') ";
	$sqlTesauroCc= str_replace("sc_","cc_",$sqlTesauroSc);
	$T=array();
	$sqlLibre="";
	$sqlLibreSc=""; 
	$sqlLibreCc="";
	$L=array();
	
	
	//echo "sqlTesauroSc ".$sqlTesauroSc; //exit;
	if(isset($tesauro)){		
		if($tesauro!=""){
			$pos="";
			$pos = strpos($tesauro, "-");			//echo $pos; exit;			
			if($pos !== false){
				$T = explode("-",$tesauro);
				$i=0; $sqlT="";
				for($i=0;$i<count($T);$i++){
					$sqlT = "(sc_sumarios.thesauro LIKE '%".trim($T[$i])."%' ";
					$sqlT.= "OR sc_sumarios.voces LIKE '%".trim($T[$i])."%') ";
					if($sqlTesauroSc==""){$sqlTesauroSc = $sqlT; }	
					else{$sqlTesauroSc.= "AND ".$sqlT; }
				}//for				
			}else{//if ($pos !== false)			
				$sqlTesauroSc = "(sc_sumarios.thesauro LIKE '%".trim($tesauro)."%' ";
				$sqlTesauroSc.= "OR sc_sumarios.voces LIKE '%".trim($tesauro)."%') ";
			}//if ($pos !== false)				
		}//if($tesauro!="")
		$sqlTesauroCc= str_replace("sc_","cc_",$sqlTesauroSc);
	}//if(isset($tesauro))
//	echo $sqlTesauroSc."<br>".$sqlTesauroCc; exit;
	
	if(isset($libre)){
		if($libre!=""){
		
		}//if($libre!="")
	
	}//if(isset($libre))
	
	
	
	//busqueda simple
	if($t=="SIMPLE"){
		$sql = "SELECT sc_fallos.fallo, sc_fallos.fecha, sc_fallos.expediente, sc_fallos.actor, sc_fallos.demandado, sc_fallos.objeto, sc_fallos.magistrados,
sc_fallos.instancia, sc_fallos.circunscripcion, sc_fallos.tipo, sc_fallos.libro, sc_fallos.fojas, sc_fallos.existefallo, sc_fallos.web, sc_fallos.escaneado,
sc_fallos.ubicacion, sc_fallos.recurso, 
sc_sumarios.sumario, sc_sumarios.materia, sc_sumarios.thesauro, sc_sumarios.voces, 
sc_sumarios.texto, sc_sumarios.fallo, sc_sumarios.origen
FROM sc_fallos AS sc_fallos 
LEFT JOIN sc_sumarios AS sc_sumarios ON (sc_fallos.fallo = sc_sumarios.fallo) 
WHERE 
(sc_sumarios.thesauro LIKE '%CODIGO PROCESAL CIVIL%'
OR sc_sumarios.voces LIKE '%CODIGO PROCESAL CIVIL%')
OR (sc_sumarios.texto LIKE '%CODIGO%' AND sc_sumarios.texto LIKE '%PROCESAL%'  AND sc_sumarios.texto LIKE '%CIVIL%'  )
UNION
SELECT cc_fallos.fallo, cc_fallos.fecha, cc_fallos.expediente, cc_fallos.actor, cc_fallos.demandado, cc_fallos.objeto, cc_fallos.magistrados, 
cc_fallos.instancia, cc_fallos.circunscripcion, cc_fallos.tipo, cc_fallos.libro, cc_fallos.fojas, cc_fallos.existefallo, cc_fallos.web, cc_fallos.escaneado, 
cc_fallos.ubicacion, cc_fallos.recurso, 
cc_sumarios.sumario, cc_sumarios.materia, cc_sumarios.thesauro, cc_sumarios.voces, 
cc_sumarios.texto, cc_sumarios.fallo, cc_sumarios.origen 
FROM cc_fallos AS cc_fallos
LEFT JOIN cc_sumarios AS cc_sumarios ON (cc_fallos.fallo = cc_sumarios.fallo)
WHERE 
	(cc_sumarios.thesauro LIKE '%CODIGO PROCESAL CIVIL%'
	OR cc_sumarios.voces LIKE '%CODIGO PROCESAL CIVIL%')
OR (cc_sumarios.texto LIKE '%CODIGO%' AND cc_sumarios.texto LIKE '%PROCESAL%'  AND cc_sumarios.texto LIKE '%CIVIL%' 
	)";



	
	}//($t=="SIMPLE")
	
	
	//fin busqueda simple
	
	
	
	
	
	
	
	//ARMAR SQL SECUNDARIO SOLO PARA CONOCER CANTIDAD TOTAL DE REGISTROS DE LA CONSULTA $sqlSec		
	$sqlSec="";
	$encontrados = "1";
	switch($tabla){		
		case "SC": $t="sc"; $taFal="sc_fallos"; $taSum="sc_sumarios"; $taRef="sc_referencias"; $taRel= "sc_relaciones"; break;
		case "JCI": $t="jc"; $taFal="jc_fallos"; break;
		case "JQU": $t="jc"; $taFal="jc_fallos"; break;
		case "TTR": $t="jc"; $taFal="jc_fallos"; break; //juzgados tributarios
		case "SIMPLE": $simple=true; // para consultas simple si no clásica
		default: $t="cc"; $taFal="cc_fallos"; $taSum="cc_sumarios"; $taRef="cc_referencias"; $taRel= "cc_relaciones"; break;	}		
		
// ***************************************************************************
// *** Tomar valores que llegan vía POST y armar condiciones de consulta *****	
// ***************************************************************************
	
// Libre	
	$sqlLibre=""; $sqlLibreSc=""; $sqlLibreCc="";
	if(isset($libre)){
		$li = explode(" ",$libre);
		$longL = count($li);		
		for($i=0;$i<$longL;$i++){
			if($simple==false){//BÚSQUEDA COMÚN, no simple.
				if($t!="jc"){//Búsqueda en sc o cc; no en jc
					//$sqlLibre.= ' AND CONCAT('.$taSum.'.materia,'.$taSum.'.thesauro,'.$taSum.'.voces,'.$taSum.'.texto) LIKE "%'.$li[$i].'%" '; }
					$sqlLibre.= ' AND ('.$taSum.'.materia LIKE "%'.$li[$i].'%" ';
					$sqlLibre.= 'OR '.$taSum.'.thesauro LIKE "%'.$li[$i].'%" ';
					$sqlLibre.= 'OR '.$taSum.'.voces LIKE "%'.$li[$i].'%" ';
					$sqlLibre.= 'OR '.$taSum.'.texto LIKE "%'.$li[$i].'%" )';
				}
					
				if($t=="jc"){//Búsqueda en jc, ni en sc ni en cc.
					$sqlLibre.= " AND CONCAT(jc_fallos.materia,jc_fallos.voces) LIKE '%".$li[$i]."%'"; }
			}
			if($simple==true){//BUSQUEDA SIMPLE, no común.
				
				$sqlLibreSc.= ' AND (sc_sumarios.materia LIKE "%'.$li[$i].'%" ';
				$sqlLibreSc.= ' OR sc_sumarios.thesauro LIKE "%'.$li[$i].'%" ';
				$sqlLibreSc.= ' OR sc_sumarios.voces LIKE "%'.$li[$i].'%" ';
				$sqlLibreSc.= ' OR sc_sumarios.texto LIKE "%'.$li[$i].'%" )';
				
				$sqlLibreCc.= ' AND (cc_sumarios.materia LIKE "%'.$li[$i].'%" ';
				$sqlLibreCc.= ' OR cc_sumarios.thesauro LIKE "%'.$li[$i].'%" ';
				$sqlLibreCc.= ' OR cc_sumarios.voces LIKE "%'.$li[$i].'%" ';
				$sqlLibreCc.= ' OR cc_sumarios.texto LIKE "%'.$li[$i].'%" )';
				
			}
		}//for
	} //echo $sqlLibre; exit;

// Tesauro	
	$sqlTesauro="";	$sqlTesauroSc=""; $sqlTesauroCc="";
	if(isset($tesauro)){//echo $tesauro; 
		$te = explode("-",$tesauro);
		$longT = count($te);		
		for($i=0;$i<$longT;$i++){
			if($simple==false){// BÚSQUEDA COMÚN.
				if($t!="jc"){ // Búsqueda en sc o cc.					
					//$sqlTesauro.= " AND ((CONCAT(".$taSum.".thesauro,".$taSum.".voces) LIKE '%".trim($te[$i])."%') OR ("; 			
					//$sqlTesauro.= "CONCAT(".$taSum.".thesauro,".$taSum.".voces) LIKE '%-".trim($te[$i])."%'))"; }
					//echo trim($te[$i]); exit;
					$sqlTesauro.= " AND (".$taSum.".thesauro LIKE '%".trim($te[$i])."%' OR ";
					$sqlTesauro.= $taSum.".voces LIKE '%".trim($te[$i])."%')"; }
					
				if($t=="jc"){// Búsqueda en jc.
					$sqlTesauro.= " AND (jc_fallos.voces LIKE '".trim($te[$i])."%' OR "; 			
					$sqlTesauro.= "jc_fallos.voces LIKE '%-".trim($te[$i])."%')";}
			}//($simple==false)				  		
			if($simple==true){//BUSQUEDA SIMPLE
				$sqlTesauroSc.= " AND ((CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE '".trim($te[$i])."%') OR ("; 
				$sqlTesauroSc.= "CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE '%-".trim($te[$i])."%'))"; 
			
				$sqlTesauroCc.= " AND ((CONCAT(cc_sumarios.thesauro,cc_sumarios.voces) LIKE '".trim($te[$i])."%') OR (";
				$sqlTesauroCc.= "CONCAT(cc_sumarios.thesauro,cc_sumarios.voces) LIKE '%-".trim($te[$i])."%'))";			
			}//($simple==true)
		}//for
	}// echo $sqlTesauro;exit;

// Materia	
	$sqlMateria ="";
	if(isset($materia)){
		if($t!="jc"){$sqlMateria.= " AND ".$taSum.".materia LIKE '%".$materia."%'"; }
		if($t=="jc"){$sqlMateria.= " AND jc_fallos.materia LIKE '%".$materia."%'"; }
	}
	//echo $sqlMateria; exit;

// Instancia	
	$sqlInstancia = ""; //echo "<br>instancia: ".$instancia; exit;
	if(isset($instancia)){		
		//para buscar en tablas sc y cc no jc
		if($t!="jc"){$sqlInstancia.= " AND ".$taFal.".instancia LIKE '".$instancia."'"; }
		//para buscar en tabla jc No sc y cc 
		if($t=="jc"){$sqlInstancia.= " WHERE ".$taFal.".instancia LIKE '".$instancia."'"; }		
		if(isset($circunscripcion)){$sqlInstancia.= " AND ".$taFal.".circunscripcion LIKE '".$circunscripcion."'"; }			
	}//echo "sqlInstancia: ".$sqlInstancia; exit;

// Expdediente
	$sqlExpediente ="";
	if(isset($expediente)){
		if($t!="jc"){
			if($tabla!="CAF"){$sqlExpediente = " AND ".$taFal.".expediente LIKE '".$expediente."'"; }
			//LAS CAMARA DE FAMILIA PONEN EN EL NUMERO EL AÑO DESPUESTO DE UNA BARRA
			if($tabla=="CAF"){$sqlExpediente = " AND ".$taFal.".expediente LIKE '".$expediente."%'"; }
		}//($t!="jc")
		if($t=="jc"){$sqlExpediente = " AND ".$taFal.".numero LIKE '".$expediente."'"; }
	}
	// echo $sqlExpediente;exit;

// Partes	
	$sqlPartes = "";
	if(isset($partes)){
		$pa = explode(" ",$partes);
		$longP = count($pa);		
		for($i=0;$i<$longP;$i++){
			//if($t!="jc"){$sqlPartes.= " AND CONCAT(".$taFal.".actor,".$taFal.".demandado,".$taFal.".objeto) LIKE '%".trim($pa[$i])."%'"; }
			if($t!="jc"){$sqlPartes.= " AND (".$taFal.".actor LIKE '%".trim($pa[$i])."%' OR ".$taFal.".demandado LIKE '%".trim($pa[$i])."%' OR ".$taFal.".objeto LIKE '%".trim($pa[$i])."%') "; }							
			if($t=="jc"){$sqlPartes.= " AND ".$taFal.".caratula LIKE '%".trim($pa[$i])."%'"; }
		}//for
	}// echo $sqlPartes; exit;

// Preopinante	
	$sqlPreopinante="";
	if(isset($preopinante)){
		$pr = explode(" ",$preopinante);		
		if($t!="jc"){$sqlPreopinante = " AND ".$taFal.".magistrados LIKE '".trim($pr[0])."%'"; }
		if($t=="jc"){$sqlPreopinante = " AND jc_fallos.juez LIKE '%".trim($pr[0])."%'"; }
	
	}// echo $sqlPreopinante; exit;

// Fecha	
	$sqlFecha=""; $sqlFechaSc=""; $sqlFechaCc="";
	if(isset($cota)){		
		if(isset($fecha)){
			$fe = explode("/",$fecha);
			$fecha = $fe[2].$fe[1].$fe[0];
			if($simple==false){// BÚSQUEDA COMÚN
				$sqlFecha = " AND ".$taFal.".fecha ".$cota." '".$fecha."'"; }
			if($simple==true){//BUSQUEDA SIMPLE
				$sqlFechaSc = " AND sc_fallos.fecha ".$cota." '".$fecha."'";
				$sqlFechaCc = " AND cc_fallos.fecha ".$cota." '".$fecha."'"; 
			}
		}
	}//echo $sqlFecha; exit;

// Ubicación	
	$sqlUbicacion="";
	if(isset($ubica)){//libro, fojas 	
		if(isset($libro)){$sqlUbicacion.= " AND ".$taFal.".libro LIKE '".$ubica.$libro."'"; }
		if(isset($fojas)){$sqlUbicacion.= " AND ".$taFal.".fojas LIKE '".$fojas."'";}
			
	}// echo "sqlUbicacion: ".$sqlUbicacion; exit;	

// Normativa	
	$sqlNorma="";
	if(isset($norma)){//referencias normativas		
		$sqlNorma.= " AND ".$taRef.".norma LIKE '".$norma."' ";
		if(isset($numley)){
			if($numley>0){
				$sqlNorma = " AND (".$taRef.".norma LIKE '".$norma."' OR ".$taRef.".numero LIKE '".$numley."') ";
			}//($numley>0)
			if($numley==0){
				if(isset($numero)){
					if($numero!=""){$sqlNorma.= " AND ".$taRef.".numero LIKE '".$numero."' "; }
				}//(isset($numero))
			}//($numley==0)
			if(isset($articulo)){
				if($articulo>0){$sqlNorma.= " AND ".$taRef.".articulo LIKE '".$articulo."' "; }
			}//(isset($articulo))
		}//(isset($numley)
	}//(isset($norma))
	
	
	$sqlFallo = $sqlInstancia.$sqlExpediente.$sqlPartes.$sqlPreopinante.$sqlFecha.$sqlUbicacion;	
	$sqlSumario = $sqlMateria.$sqlTesauro.$sqlLibre;
	$sqlReferencia = $sqlNorma; 
		
// ***************************************************************************
// *** Encabezado de consulta                                              ***
// ***************************************************************************			
	if($simple==true){//BÚSQUEDA SIMPLE
		//ARMAR $sqlSec sql secundario para saber la cantidad de registro que arroja la búsqueda		
		$sqlSc = ""; $sqlCc = "";		
		for($i=0;$i<$longSum;$i++){//campos tabla sumarios
			$cSc = "sc_sumarios.".$camposSum[$i];			
			$cCc = "cc_sumarios.".$camposSum[$i];
			if($i==$longSum-1){
				$sqlSc.= $cSc." "; $sqlCc.= $cCc." ";
			}else{				
				$sqlSc.= $cSc.", "; $sqlCc.= $cCc.", ";
			}
		}
		
		$cSumSc = $sqlSc; //campos tabla sumarios para reiniciar $sqlSc
		$cSumCc = $sqlCc; //campos tabla sumarios para reiniciar $sqlSc
		$sqlSc = "SELECT "; $sqlCc = "SELECT ";
		$sqlSec1 = "SELECT sc_sumarios.sumario ";
		$sqlSec2 = "SELECT cc_sumarios.sumario ";
		
		for($i=0;$i<$longFal;$i++){
			$cSc = "sc_fallos.".$camposFal[$i];			
			$cCc = "cc_fallos.".$camposFal[$i];
			if($i==$longFal-1){ 
				$sqlSc.= $cSc.", ". $cSumSc. " FROM sc_fallos, sc_sumarios, sc_relaciones ";
				$sqlSec1.= " FROM sc_fallos, sc_sumarios, sc_relaciones ";
				$sqlSc.= "WHERE sc_fallos.fallo = sc_relaciones.fallo "; 
				$sqlSec1.= "WHERE sc_fallos.fallo = sc_relaciones.fallo "; 
				$sqlSc.= "AND sc_relaciones.sumario = sc_sumarios.sumario ";
				$sqlSec1.= "AND sc_relaciones.sumario = sc_sumarios.sumario ";
				$sqlCc.= $cCc.", ". $cSumCc. " FROM cc_fallos, cc_sumarios, cc_relaciones ";
				$sqlSec2.= " FROM cc_fallos, cc_sumarios, cc_relaciones ";
				$sqlCc.= "WHERE cc_fallos.fallo = cc_relaciones.fallo ";
				$sqlSec2.= "WHERE cc_fallos.fallo = cc_relaciones.fallo ";
				$sqlCc.= "AND cc_relaciones.sumario = cc_sumarios.sumario ";
				$sqlSec2.= "AND cc_relaciones.sumario = cc_sumarios.sumario ";
			}else{
				$sqlSc.= $cSc.", "; $sqlCc.= $cCc.", "; }//echo $sqlSc." UNION ". $sqlCc; exit;			
		}//echo $sqlSc; exit;			
		$sqlSc.= $sqlLibreSc;		
		$sqlSc.= $sqlTesauroSc;
		$sqlSc.= $sqlFechaSc;	
		$sqlSec1.= $sqlLibreSc;		
		$sqlSec1.= $sqlTesauroSc;
		$sqlSec1.= $sqlFechaSc;	
		$sqlCc.= $sqlLibreCc;
		$sqlCc.= $sqlTesauroCc;
		$sqlCc.= $sqlFechaCc;	
		$sqlSec2.= $sqlLibreCc;
		$sqlSec2.= $sqlTesauroCc;
		$sqlSec2.= $sqlFechaCc;	
		$sqlFinal = "(".$sqlSc.") UNION (". $sqlCc.")";		
		//$sqlSec = "(".$sqlSec1.") UNION (". $sqlSec2.")"; //echo $sqlSec; exit;
		$rs1 = &$db->Execute($sqlSec1);		
		$encontrados1 = $rs1->RecordCount();
		$rs2 = &$db->Execute($sqlSec2);		
		$encontrados2 = $rs2->RecordCount();
		$encontrados = $encontrados1 + $encontrados2;
	}//($simple==true)
	
	if($simple==false){//BÚSQUEDA COMÚN NO SIMPLE
		$cFal=""; $cSum=""; $cRef=""; $cRel="";//$cFal = campos Fallos, $cSum = campos Sumarios; etc.
		
		if($t=="sc" OR $t=="cc"){			
			//Agregar Campo sala en consulta de sc
			if($t=="sc"){$cFal.= "sc_fallos.sala,"; }
			//Leer vector $camposFal que son los campos de tabla $taFal=sc_fallos o $taFal=cc_fallos
			for($i=0;$i<$longFal;$i++){$c = $taFal.".".$camposFal[$i]; //$c=campos.
				if($i==$longFal-1){$cFal.= $c;}
				else{$cFal.= $c.", "; }
			}//for			
			//Leer vector $camposSum que son los campos de tabla $taSum=sc_sumarios o $taSum=cc_sumarios
			for($i=0;$i<$longSum;$i++){$c = $taSum.".".$camposSum[$i];
				if($i==$longSum-1){$cSum.= $c;}
				else{$cSum.= $c.", "; }
			}//for
			//Leer vector $camposRef. Son campos de tabla $taRef=sc_referencias o $taRef=cc_referencias
			for($i=0;$i<$longRef;$i++){$c = $taRef.".".$camposRef[$i];
				if($i==$longRef-1){$cRef.= $c;}
				else{$cRef.= $c.", "; }
			}//for
			//Leer vector $camposRel. Son campos de tabla $taRel=sc_relaciones o $taRel=cc_relaciones
			for($i=0;$i<$longRel;$i++){$c = $taRel.".".$camposRel[$i];
				if($i==$longRel-1){$cRel.= $c;}
				else{$cRel.= $c.", "; }
			}//for 
						
			//OPTIMIZAR CONSULTAS SEGÚN PARAMETROS					
			
			$sqlFinal = "SELECT ".$cFal.", ".$cSum." "; //echo $sqlFinal; exit;
					
			$sqlSec = "SELECT ".$t."_sumarios.sumario "; //echo $sqlSec; exit;
			if($sqlReferencia!=""){$sqlFinal.=", ".$cRef." "; } 
		
			if($sqlSumario!="" AND $sqlReferencia=="" AND $sqlFallo==""){
				$sqlFinal.= "FROM ".$taFal." AS ".$taFal." ";
				$sqlSec.= "FROM ".$taFal." AS ".$taFal." ";
				$sqlFinal.= "INNER JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "INNER JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";				
				//Eliminar el primer AND de $sqlSumario
				$len1 = strlen($sqlSumario);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlSumario_noAnd = substr($sqlSumario,$len3); $sqlSumario_noAnd = trim($sqlSumario_noAnd);
				$sqlFinal.= "WHERE ".$sqlSumario_noAnd;	
				$sqlSec.= "WHERE ".$sqlSumario_noAnd;	
				//$sqlFinal.= $sqlSumario;
				//$sqlFinal.= " ORDER BY fecha DESC, sumario ASC ";
				$sqlFinal.= " ORDER BY fecha DESC, ".$taSum.".sumario ASC ";	
			}//($sqlSumario!="")
		
			if($sqlFallo!="" AND $sqlReferencia=="" AND $sqlSumario==""){		
				$sqlFinal.= "FROM ".$taSum." AS ".$taSum." ";
				$sqlSec.= "FROM ".$taSum." AS ".$taSum." ";
				$sqlFinal.= "INNER JOIN ".$taFal." AS ".$taFal." ON (".$taSum.".fallo = ".$taFal.".fallo) ";
				$sqlSec.="INNER JOIN ".$taFal." AS ".$taFal." ON (".$taSum.".fallo = ".$taFal.".fallo) ";
				//Eliminar el primer AND de $sqlFallo
				$len1 = strlen($sqlFallo);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlFallo_noAnd = substr($sqlFallo,$len3); $sqlFallo_noAnd = trim($sqlFallo_noAnd);
				$sqlFinal.= " WHERE ".$sqlFallo_noAnd;		
				$sqlSec.= " WHERE ".$sqlFallo_noAnd;		
				//$sqlFinal.= " ORDER BY fecha DESC, sumario ASC ";
				$sqlFinal.= " ORDER BY fecha DESC, ".$taSum.".sumario ASC ";	
			}//($sqlFallo!="")
			
			if($sqlReferencia!="" AND $sqlFallo=="" AND $sqlSumario==""){		
				$sqlFinal.= "FROM ";
				$sqlSec.= "FROM ";
				$sqlFinal.= $taFal." AS ".$taFal." ";
				$sqlSec.= $taFal." AS ".$taFal." ";
				$sqlFinal.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlFinal.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				$sqlSec.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				//Eliminar el primer AND de $sqlReferencia
				$len1 = strlen($sqlReferencia);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlReferencia_noAnd = substr($sqlReferencia,$len3); $sqlReferencia_noAnd = trim($sqlReferencia_noAnd);
				$sqlFinal.= "WHERE ".$sqlReferencia_noAnd;		
				$sqlSec.= "WHERE ".$sqlReferencia_noAnd;		
				//$sqlFinal.= $sqlReferencia;
				//$sqlFinal.= " ORDER BY fecha DESC, sumario ASC ";
				$sqlFinal.= " ORDER BY fecha DESC, ".$taSum.".sumario ASC ";	
			}//($sqlReferencia!="")
			
			if($sqlSumario!="" AND $sqlFallo!="" AND $sqlReferencia==""){
				$sqlFinal.= "FROM ".$taFal." AS ".$taFal." ";
				$sqlSec.= "FROM ".$taFal." AS ".$taFal." ";
				$sqlFinal.= "INNER JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "INNER JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				//Eliminar el primer AND de $sqlSumario
				$len1 = strlen($sqlSumario);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlSumario_noAnd = substr($sqlSumario,$len3); $sqlSumario_noAnd = trim($sqlSumario_noAnd);
				$sqlFinal.= "WHERE ".$sqlSumario_noAnd.$sqlFallo;	
				$sqlSec.= "WHERE ".$sqlSumario_noAnd.$sqlFallo;	
				$sqlFinal.= " ORDER BY fecha DESC, ".$taSum.".sumario ASC ";	
			}
		
			if($sqlSumario!="" AND $sqlFallo=="" AND $sqlReferencia!=""){
				$sqlFinal.= "FROM ";
				$sqlSec.= "FROM ";
				$sqlFinal.= $taFal." AS ".$taFal." ";
				$sqlSec.= $taFal." AS ".$taFal." ";
				$sqlFinal.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlFinal.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				$sqlSec.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				//Eliminar el primer AND de $sqlReferencia
				$len1 = strlen($sqlReferencia);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlReferencia_noAnd = substr($sqlReferencia,$len3); $sqlReferencia_noAnd = trim($sqlReferencia_noAnd);
				$sqlFinal.= "WHERE ".$sqlReferencia_noAnd.$sqlSumario;		
				$sqlSec.= "WHERE ".$sqlReferencia_noAnd.$sqlSumario;	
				$sqlFinal.= " ORDER BY fecha DESC ";		
			}
			
			if($sqlSumario=="" AND $sqlFallo!="" AND $sqlReferencia!=""){
				$sqlFinal.= "FROM ";
				$sqlSec.= "FROM ";
				$sqlFinal.= $taFal." AS ".$taFal." ";
				$sqlSec.= $taFal." AS ".$taFal." ";
				$sqlFinal.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlFinal.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				$sqlSec.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				//Eliminar el primer AND de $sqlReferencia
				$len1 = strlen($sqlReferencia);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlReferencia_noAnd = substr($sqlReferencia,$len3); $sqlReferencia_noAnd = trim($sqlReferencia_noAnd);
				$sqlFinal.= "WHERE ".$sqlReferencia_noAnd.$sqlFallo;	
				$sqlSec.= "WHERE ".$sqlReferencia_noAnd.$sqlFallo;			
				$sqlFinal.= " ORDER BY fecha DESC ";					
			}
			
			if($sqlSumario!="" AND $sqlFallo!="" AND $sqlReferencia!=""){
				$sqlFinal.= "FROM ";
				$sqlSec.= "FROM ";
				$sqlFinal.= $taFal." AS ".$taFal." ";
				$sqlSec.= $taFal." AS ".$taFal." ";
				$sqlFinal.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlSec.= "LEFT JOIN ".$taSum." AS ".$taSum." ON (".$taFal.".fallo = ".$taSum.".fallo) ";
				$sqlFinal.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				$sqlSec.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
				//Eliminar el primer AND de $sqlReferencia
				$len1 = strlen($sqlReferencia);
				$len2 = strlen("AND "); 		
				$len3 = ($len1-$len2)*-1;
				$sqlReferencia_noAnd = substr($sqlReferencia,$len3); $sqlReferencia_noAnd = trim($sqlReferencia_noAnd);
				$sqlFinal.= "WHERE ".$sqlReferencia_noAnd.$sqlFallo.$sqlSumario;		
				$sqlSec.= "WHERE ".$sqlReferencia_noAnd.$sqlFallo.$sqlSumario;	
				$sqlFinal.= " ORDER BY fecha DESC ";	
			}		
			$total=1; //PARCHE //echo $total."@@".$sqlFinal;								
	
		}//($t=="sc" OR $t=="cc")		
//		echo "Final:<br>".$sqlFinal."<br><br>Sec:<br>".$sqlSec; exit;		
		
		
		if($t=="jc"){
			for($i=0;$i<$longJc;$i++){$c = $taFal.".".$camposJc[$i];
				if($i==$longJc-1){$cFal.= $c;}
				else{$cFal.= $c.", "; }
			}//for //echo "SELECT ".$sqlFal; exit;
			$sqlFinal = "SELECT ".$cFal." FROM jc_fallos ";
			$sqlSec = "SELECT id_fallo FROM jc_fallos ";
			$sqlFinal.= $sqlInstancia;
			$sqlSec.= $sqlInstancia;
			$sqlFinal.= $sqlTesauro;			
			$sqlSec.= $sqlTesauro;	
			$sqlFinal.= $sqlLibre;
			$sqlSec.= $sqlLibre;
			$sqlFinal.= $sqlMateria;			
			$sqlSec.= $sqlMateria;	
			$sqlFinal.= $sqlExpediente;			
			$sqlSec.= $sqlExpediente;	
			$sqlFinal.= $sqlPartes;			
			$sqlSec.= $sqlPartes;	
			$sqlFinal.= $sqlPreopinante;			
			$sqlSec.= $sqlPreopinante;	
			$sqlFinal.= $sqlFecha;	
			$sqlFinal.= " ORDER BY fecha DESC ";		
			$sqlSec.= $sqlFecha;	
			$sqlSec = $sqlFinal;
		}//echo $sqlSec; exit;
	
		$rs2 = &$db->Execute($sqlSec);		
		$encontrados = $rs2->RecordCount();
		
	}//($simple==false)
	//echo utf8_encode($sqlSec); //exit;
	
		
	echo normalizar($sqlFinal)."@@".normalizar($encontrados); 
/*
	$sqlFinal = "SELECT ".$camposFal.", ".$camposSum.", ".$camposRef." ";
	$sqlFinal.= "FROM ".$taFal." AS ".$taFal. " ";
	$sqlFinal.= "INNER JOIN ".$taRel." AS ".$taRel." ON (".$taFal.".fallo = ".$taRel.".fallo) ";
	$sqlFinal.= "INNER JOIN ".$taSum." AS ".$taSum." ON (".$taRel.".sumario = ".$taSum.".sumario) ";
	$sqlFinal.= "LEFT JOIN ".$taRef." AS ".$taRef." ON (".$taSum.".sumario = ".$taRef.".sumario) ";
	$sqlFinal.= $sqlFallo.$sqlSumario; 
	$sqlFinal.= " ORDER BY fecha DESC ";
*/		
}

if($funcion=="falloTexto"){
	include_once('fallocompleto.inc.php');
 	$txt = new ADODB_webs(&$db,$fallo,$ta);	
	$txt->ADODB_esTexto(&$db,$fallo,$ta);
}

if($funcion=="buscar"){

	if(0){
	$rs = &$db->Execute($sql);
	include_once('toexport.inc.php');
	print "<pre>";
	print rs2csv($rs); # return a string	
	print '<hr />';
	$rs->MoveFirst(); # note, some databases do not support MoveFirst
		print rs2tab($rs); # return a string	
		print '<hr />';
		$rs->MoveFirst();
		rs2tabout($rs); # send to stdout directly
		print "</pre>";
	}
	
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql); 
	$sql = str_replace("&minus;","-", $sql);//echo $sql;  //exit;
	$pager = new ADODB_Pager($db,$sql,$next_p,$t,$encontrados);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	//$pager->cache = 600;
	$pager->Render($mostrar);

}




?>
