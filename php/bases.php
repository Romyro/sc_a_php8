<?php
$servidor="";
$servidormec="";
$servidor_local="linjus2";
//$servidor_master="wwwint";
$servidor_master="linjus2";
$servidor_postgres="linjus4";

$circun='00'; $es_mec='ninguno';
$dirip=substr($_SERVER['REMOTE_ADDR'],0,5);
if ($dirip=="10.5.") { $circun='02'; $es_mec='mecsr'; $servidormec='San Rafael'; }
if ($dirip=="10.20") { $circun='01'; $es_mec='mec'; $servidormec='Mendoza'; }
if ($dirip=="10.37") { $circun='01'; $es_mec='mec'; $servidormec='Mendoza'; }
if ($dirip=="10.4.") { $circun='01'; $es_mec='mec'; $servidormec='Mendoza'; }
if ($dirip=="10.8.") { $circun='01'; $es_mec='mec'; $servidormec='Mendoza'; }
if ($dirip=="10.16") { $circun='01'; $es_mec='mec'; $servidormec='Mendoza'; }
//if ($_SERVER['REMOTE_ADDR']=="10.16.0.93") { $circun='02'; $es_mec='mecsr2'; $servidormec='MECSR2'; }
if (substr($_SERVER['SERVER_NAME'],0,6)=='meccsr') { $circun='02'; $es_mec='mecsr'; $servidormec='San Rafael'; }

//$servidorprofe="linjus4";

//if ($_SERVER['SERVER_NAME']=='profe') { $servidorprofe='linjus4'; }
//if (substr($_SERVER['SERVER_NAME'],0,9)=='profe.jus') { $servidorprofe='linjus4'; }
if (substr($_SERVER['SERVER_NAME'],0,9)=='profe_des') { $servidorprofe='10.20.251.33'; } else $servidorprofe='10.20.251.42:6666';
function basex($conec,$param)
{

global $servidor;
global $servidor_local;
global $servidor_master;
global $servidor_postgres;
global $circun;
global $es_mec;
global $servidorprofe;
//$es_mec='mecsr';
// ...................................................................

if ($conec=="mec_carga") { // Mesa de Entrada Central- carga
        if ($param=="hostname") return "linjus4:6666";	
        if ($param=="database") return "pj";
        if ($param=="username") 
  	  { if ($circun!='02') return "mec_carga"; else return "mec_carga"; }
        if ($param=="password")
  	  { if ($circun!='02') return "cargate765"; else return "cargate765"; }
	}

if ($conec=="mec_consulta") { // Mesa de Entrada Central- consultas
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "pj";
        if ($param=="username") 
  	  { if ($circun!='02') return "mec_consulta"; else return "mec_consulta"; }
        if ($param=="password")
  	  { if ($circun!='02') return "consult461"; else return "consult461"; }
	}

if ($conec=="mecsr_carga1") { // Mesa de Entrada Central- carga
        $circun='02'; $es_mec='mecsr2'; $servidormec='San Rafael';  
        if ($param=="hostname") return "linjus4:6666";	
        if ($param=="database") return "pj";
        if ($param=="username") return "mecsr_carga"; 
        if ($param=="password") return "cargatesr811"; 
	}

if ($conec=="mecsr_consulta1") { // Mesa de Entrada Central- consultas
        $circun='02'; $es_mec='mecsr2'; $servidormec='San Rafael';  
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "pj";
        if ($param=="username") return "mecsr_consulta"; 
        if ($param=="password") return "consultsr118"; 
	}

// ..... Administración Base de Salas, Distribución de Ministros .....

if ($conec=="corte_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "supcorte";
	if ($param=="username") return "corte_carga";
	if ($param=="password") return "cortecar111x";}
if ($conec=="corte_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "supcorte";
	if ($param=="username") return "corte_consulta";
	if ($param=="password") return "cortecon777x";}


// ...................................................................
if ($conec=="lista1_carga" or $conec=="lista_carga" ) { // Mesa de Entrada Central- carga
        if ($param=="hostname") return "10.20.251.170";
        if ($param=="database") return "pj";
        if ($param=="username") return "lista_carga";
        if ($param=="password") return "listereta271";}

if ($conec=="lista1_consulta" or $conec=="lista_consulta" ) {
        if ($param=="hostname") return "10.20.251.170";
        if ($param=="database") return "pj";
        if ($param=="username") return "lista_consulta";
        if ($param=="password") return "listaconx960";}
	
if ($conec=="lista1_user" or $conec=="lista_user" ) {
	if ($param=="hostname") return "10.20.251.170";
	if ($param=="database") return "pj";
	if ($param=="username") return "lista_user";
	if ($param=="password") return "listateta11";}

				
if ($conec=="profe_carga") { // 
	if ($param=="hostname") return "$servidorprofe";
	if ($param=="database") return "profesionales";
	if ($param=="username") return "profe_carga";
	if ($param=="password") return "profetion881";}

if ($conec=="profe_consulta") { // 
	if ($param=="hostname") return "$servidorprofe";
	if ($param=="database") return "profesionales";
	if ($param=="username") return "profe_consulta";
	if ($param=="password") return "profetion392";}

if ($conec=="encuestas") { // Mesa de Entrada Central- profesionales
        if ($param=="hostname") return $servidor_postgres.":6666";
        if ($param=="database") return "pj";
        if ($param=="username") return "encuestas";
        if ($param=="password") return "encuestate928";}

if ($conec=="parametros_consulta") { // Mesa de Entrada Central- profesionales
        if ($param=="hostname") return "10.20.251.170:6666";
        if ($param=="database") return "pj";
        if ($param=="username") return "parametros_consulta";
        if ($param=="password") return "param381";}
				

if ($conec=="mec_ficha") { // Mesa de Entrada Central- ficha web
	if ($param=="hostname") return "linjus4:6666";
	if ($param=="database") return "mec";
	if ($param=="username") return "web_consulta";
	if ($param=="password") return "consult461";}
	
if ($conec=="dinformatica_car") { // Dirección de Informática - carga
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "informatica";
	if ($param=="username") return "dinformatica_car";
	if ($param=="password") return "dinformatica100";}
if ($conec=="dinformatica_con") {  // Dirección de Informática - consultas
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "informatica";
	if ($param=="username") return "dinformatica_con";
	if ($param=="password") return "dinformatica101";}

if ($conec=="ausuarios_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "informatica";
	if ($param=="username") return "ausuarios_carga";
	if ($param=="password") return "ausuarios100";}

if ($conec=="ausuarios_consul") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "informatica";
	if ($param=="username") return "ausuarios_consul";
	if ($param=="password") return "ausuarios101";}

if ($conec=="juris_descarga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "jurisprudencia";
	if ($param=="username") return "juris_descarga";
	if ($param=="password") return "descarga100";}
	
if ($conec=="juris_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "jurisprudencia";
	if ($param=="username") return "juris_carga";
	if ($param=="password") return "juricargar632";}

if ($conec=="juris_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "jurisprudencia";
	if ($param=="username") return "juris_consulta";
	if ($param=="password") return "juristate732";}

if ($conec=="juris_user") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "jurisprudencia";
	if ($param=="username") return "juris_user";
	if ($param=="password") return "juristongo489";}


if ($conec=="humanos_consulta") {
	if ($param=="hostname") return $servidor_postgres.":6666";
	if ($param=="database") return "rhumanos";
	if ($param=="username") return "humanos_consulta";
	if ($param=="password") return "humanosconsulta205";}
	
if ($conec=="humanos_carga") {
	if ($param=="hostname") return $servidor_postgres.":6666";
	if ($param=="database") return "rhumanos";
	if ($param=="username") return "humanos_carga";
	if ($param=="password") return "humanoscargar632";}

if ($conec=="scj2_carga") { 
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "scsala2";
	if ($param=="username") return "scj2_carga";
	if ($param=="password") return "juricargar632";}
	
if ($conec=="scj2_consulta") { 
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "scsala2";
	if ($param=="username") return "scj2_consulta";
	if ($param=="password") return "juristate732";}

if ($conec=="perit_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "peritos";
	if ($param=="username") return "perit_carga";
	if ($param=="password") return "peritaso391";}

if ($conec=="perit_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "peritos";
	if ($param=="username") return "perit_consulta";
	if ($param=="password") return "peritico338";}

if ($conec=="rda_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "rda";
	if ($param=="username") return "rda_carga";
	if ($param=="password") return "rdaadrcargon301";}

if ($conec=="rda_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "rda";
	if ($param=="username") return "rda_consulta";
	if ($param=="password") return "rdaconsultan775";}

if ($conec=="rda_user") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "rda";
	if ($param=="username") return "rda_carga";
	if ($param=="password") return "rdaxlsextern303";}

if ($conec=="guia_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "guia";
	if ($param=="username") return "guia_carga";
	if ($param=="password") return "cargoguion319";}

if ($conec=="guia_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "guia";
	if ($param=="username") return "guia_consulta";
	if ($param=="password") return "consultoguia917";}

if ($conec=="rju_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "ProSecretaria";
	if ($param=="username") return "rju_carga";
	if ($param=="password") return "rjucargon413";}

if ($conec=="rju_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "ProSecretaria";
	if ($param=="username") return "rju_consulta";
	if ($param=="password") return "rjuconsulton992";}

if ($conec=="spa_carga") { // *** Carga para Sistema Proyectos de Acordada ***
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "spa";
	if ($param=="username") return "spa_carga";
	if ($param=="password") return "spa28761";}

if ($conec=="spa_consulta") { // *** Consultas para Sistema Proyectos de Acordada ***
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "spa";
	if ($param=="username") return "spa_consulta";
	if ($param=="password") return "spa61728";}

if ($conec=="bibli_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "biblioteca";
	if ($param=="username") return "bibli_carga";
	if ($param=="password") return "bibloncar779";}

if ($conec=="bibli_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "biblioteca";
	if ($param=="username") return "bibli_consulta";
	if ($param=="password") return "bibleta301";}

if ($conec=="deci_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "organismos";
	if ($param=="username") return "deci_consulta";
	if ($param=="password") return "decilogan329";}

if ($conec=="detenidos_consul") { // *** Consulta de Detenidos
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "documental";
	if ($param=="username") return "detenidos_consul";
	if ($param=="password") return "detenidos001";}


if ($conec=="docum_carga") {
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "documental";
	if ($param=="username") return "docum_carga";
	if ($param=="password") return "doquita429";}

if ($conec=="docum_consulta") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "documental";
	if ($param=="username") return "docum_consulta";
	if ($param=="password") return "dogui631";}

if ($conec=="lici_carga") { // ***** Licitaciones de Direc. 
	if ($param=="hostname") return $servidor_master;
	if ($param=="database") return "documental";
	if ($param=="username") return "lici_carga";
	if ($param=="password") return "licitayque100";}

if ($conec=="lici_consulta") { // ***** Licitaciones de Direc.
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "documental";
	if ($param=="username") return "lici_consulta";
	if ($param=="password") return "licitatalvez200";}

if ($conec=="listas") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "listas";
	if ($param=="username") return "liston";
	if ($param=="password") return "liston555";}
	
if ($conec=="periton") {
	if ($param=="hostname") return $servidor_local;
	if ($param=="database") return "peritos";
	if ($param=="username") return "periton";
	if ($param=="password") return "periton555";}

if ($conec=="secuestros_carga") {
        if ($param=="hostname") return $servidor_master;
        if ($param=="database") return "secuestros";
        if ($param=="username") return "secuestros_carga";
        if ($param=="password") return "secucarga887";}

if ($conec=="secuestros_consulta") {
        if ($param=="hostname") return $servidor_local;
        if ($param=="database") return "secuestros";
        if ($param=="username") return "secuestros_cons";
        if ($param=="password") return "secucons932";}

if ($conec=="regper") {
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "sanciones";
        if ($param=="username") return "sanciones";
        if ($param=="password") return "sancito";}

if ($conec=="cpp2") {
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "cpp2";
        if ($param=="username") return "cpp2_consulta";
        if ($param=="password") return "cpp2consul44";}

if ($conec=="fianzas_carga") {
        if ($param=="hostname") return "linjus4:6666";
	if ($param=="database") return "fianzas";
        if ($param=="username") return "fianzas_carga";
	if ($param=="password") return "pgfianzascarga";}

if ($conec=="mef_sorteos") {
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "mef";
        if ($param=="username") return "mef";
        if ($param=="password") return "mefisto";}
					
if ($conec=="mefsr_sorteos") {
        if ($param=="hostname") return "linjus4:6666";
        if ($param=="database") return "mefsr";
        if ($param=="username") return "mefsr";
        if ($param=="password") return "mefisto";}

return "desconocido";
}


function abrir($cnx) {
	$conecct=mysql_connect(basex($cnx,"hostname"),basex($cnx,"username"),basex($cnx,"password"));
	if ($conecct) {$sel=mysql_select_db(basex($cnx,"database"));}
return $conecct;
}

?>
