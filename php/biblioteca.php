<?


function encript($numero)
{
$numero=($numero)*311;
return $numero;
}

function decript($numero)
{
$numero=($numero/311);
return $numero;
}

/** FUNCION CAMPOS: recibe la conección a la base de datos y el nombre de la tabla
y analiza todos los nombres de los campos, los devuelve en un array $campo **/

function campos($coneccion,$tabla) {
$camp='';
$buscar="SELECT * FROM $tabla";
$result=mysql_query($buscar,$coneccion);
$resultados=mysql_num_rows($result);
$sale=mysql_fetch_array($result);
$contador = count($sale);
$fin=$contador/2;
for ($i=0;$i<$fin;$i++) {
	$camp.=mysql_field_name($result,$i);
	if ($i+1<$fin) {$camp.="/";}
	}
$campo=explode("/",$camp);
return $campo;
} // ...FIN FUNCION CAMPOS .........

// FUNCTION PARRAFO(SUPERIOR,INFERIOR);
function parrafo($superior,$inferior) {
	return "<p style=margin-top:" .$superior ."; margin-bottom:" .$inferior .">";
} //.....FIN FUNCION PARRAFO...........

// FUNCION COLOR(COLOR)
function color($color) {
$uno=1;
if (substr($color,0,1)=="#") {$colores=$color; $uno=0;}
if ($color=="rojo") {$colores="#FF0000"; $uno=0;}
if ($color=="rojo_claro") {$colores="#FF6666";$uno=0;}
if ($color=="azul") {$colores="#0000FF";$uno=0;}
if ($color=="azul_claro") {$colores="#7979FF";$uno=0;}
if ($color=="amarillo") {$colores="#FFFF00";$uno=0;}
if ($color=="amarillo_claro") {$colores="#FFFFCA";$uno=0;}
if ($color=="verde") {$colores="#499494";$uno=0;}
if ($color=="verde_claro") {$colores="#CDCDB4";$uno=0;}
if ($color=="blanco") {$colores="#FFFFFF";$uno=0;}
if ($color=="negro") {$colores="#000000";$uno=0;}
if ($color=="marron_medio") {$colores="#996633";$uno=0;}
if ($color=="marron_claro") {$colores="#663300";$uno=0;}
if ($color=="marron_oscuro") {$colores="#634221";$uno=0;}
if ($color=="naranja_claro") {$colores="#FFCC99";$uno=0;}
if ($color=="naranja_medio") {$colores="#FFCC00";$uno=0;}
if ($color=="naranja_oscuro") {$colores="#FF9900";$uno=0;}
$l  ="rojo [rojo,claro] - azul - amarillo [amarillo,claro] - verde[claro] - blanco - ";
$l .="negro - marron [claro,medio,oscuro] - naranja [claro,medio,oscuro]";
if ($uno==0) {$str=$colores;} else {$str="Error en color. Colores disponibles:" .$l;}
return $str;
} // fin funcion color




// ...............FUNCION ITABLA($borde,$ancho,$espacios,$ubicacion) .................
// devuelve string con los codigos de inicio de tabla
function itabla($borde,$ancho,$espacios,$fondo,$ubica) {
if ($ubica==1 or $ubica==0) $ubica='';
if ($ubica==2) $ubica="<div align=center>";
if ($ubica==3) $ubica="<div align=right>";
if ($fondo) $co=color($fondo);
if (strlen($co)>7) {$str=$co;}
else {$str= $ubica ."<table border=" .$borde ." width=" .$ancho ."% cellspacing=" .$espacios ." bgcolor=" .$co .">";}
return $str;
}
// .......................FIN DE INICIO TABLA .....................



/** FUNCTION SEARCH, generación de búsquedas:
$coneccion	:	conección con la base de datos;
$tabla	:	tabla sobre la que se busca;
$buscar	:	string que contiene los términos de búsqueda;
$campos	:	string que contiene los campos ha visualizar;
$salida	:	0=salida lineal horizontal; 1=salida en tabla;
**/

function search($coneccion,$tabla,$buscar,$campos,$salida) {
while (strpos($buscar,"+")) $buscar=substr_replace($buscar," ",strpos($buscar,"+"),1);
while (strpos($buscar,"  ")) $buscar = ereg_replace("  "," ",$buscar);
$busca = ereg_replace(" and ","/",$buscar);
$busca = ereg_replace("and","/",$busca);
$busca = ereg_replace(" + ","/",$busca);
$busca = ereg_replace(" ","/",$busca);
$str = split("[/]",$busca);
return $str;
} // fin funcion search


// FUNCION LETRAS(TIPO,TAMAÑO,COLOR);
function letras($tipo,$tamano,$col) {
$co=color($col);
if (strlen($co)>7) {$str=$co;}
else {$str= "<font face=" .$tipo ." size=" .$tamano ." color=" .$co .">";}
return $str;
} //fin función letra

// ........................ FUNCTION BUSCADOR .......................
/** Recibe un string lo separa por ORD y por AND genera buscador mysql
$l = cadena a procesar
$campo = campo sobre el que se genera la busqueda
**/
function buscador($l,$base,$campo) {
$s = strtolower($s);
$s = trim($l);					// quita espacios en blanco
$s = ereg_replace("and"," ",$s);		// reemplaza AND por espacio

while (strpos($s,"+")) {
	$a=substr($s,0,strpos($s,"+"));
	$b=substr($s,strpos($s,"+")+1,strlen($s));
	$s=$a .' ' .$b;}

while (strpos($s,"*")) {
	$a=substr($s,0,strpos($s,"*"));
	$b=substr($s,strpos($s,"*")+1,strlen($s));
	$s=$a .' ' .$b;}

while (strpos($s,'  ')) {
	$a=substr($s,0,strpos($s,'  '));
	$b=substr($s,strpos($s,'  ')+1,strlen($s));
	$s=$a .$b;}

$ara = explode("or",$s);			// arma array $ara a partir del OR

for ($i=0;$i<count($ara);$i++) {
	if ($final) {$final .=" or " .$campo ." like";}
	$h = trim($ara[$i]);
	$hh =ereg_replace(" ","%') and " .$campo ." like('%",$h);
	$hh ="('%" . $hh . "%')";
	$final .=$hh;
} // fin del for
$final ="select * from " .$base ." where " .$campo ." like" .$final;
return $final;
} // fin buscador












?>
