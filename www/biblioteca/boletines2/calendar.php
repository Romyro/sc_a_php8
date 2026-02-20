<?php error_reporting(E_ALL); ?>
<?php
/*
// Describir los formatos.
$formatos_strftime = array(
    'A' => 'Una representación textual completa del día',
    'B' => 'Nombre del mes completo, basado en el localismo',
    'C' => 'Representación de dos dígitos del siglo (año dividido entre 100, truncado a un entero)',
    'D' => 'Lo mismo que "%m/%d/%y"',
    'E' => '',
    'F' => 'Lo mismo que "%Y-%m-%d"',
    'G' => 'La versión completa de cuatro dígitos de %g',
    'H' => 'Representación de dos dígitos de la hora en formato de 24 horas',
    'I' => 'Representación de dos dígitos de la hora en formato de 12 horas',
    'J' => '',
    'K' => '',
    'L' => '',
    'M' => 'Representación de dos dígitos de los minutos',
    'N' => '',
    'O' => '',
    'P' => '"am" o "pm" en minúsculas basados en la hora dada',
    'Q' => '',
    'R' => 'Lo mismo que "%H:%M"',
    'S' => 'Representación de dos dígitos de los segundos',
    'T' => 'Lo mismo que "%H:%M:%S"',
    'U' => 'Número de semana del año dado, comenzando con el primer domingo como la primera semana',
    'V' => 'Número de semana del año dado del ISO-8601:1988, comenzando con la primera semana del año con al menos 4 días de semana, con el lunes como principio de la semana',
    'W' => 'Una representación numérica de la semana del año, comenzando con el primer domingo como la primera semana',
    'X' => 'Representación preferida de la hora basda en el localismo, sin la fecha',
    'Y' => 'Representación de cuatro dígitos del año',
    'Z' => 'La opción de índice/abreviatura de la zona horaria NO dada por %z (depende del sistema operativo)',
    'a' => 'Una representación textual abreviada del día',
    'b' => 'Nombre del mes abreviado, basado en el localismo',
    'c' => 'Marca preferida de la fecha y hora basadas en el localismo',
    'd' => 'El día del mes con dos dígitos (con ceros iniciales)',
    'e' => 'El día del mes, con un espacio precediendo a los dígitos simples',
    'f' => '',
    'g' => 'Representación de dos dígitos del año por el estándar ISO-8601:1988 (véase %V)',
    'h' => 'Nombre del mes abreviado, basado en el localismo (un alias de %b)',
    'i' => '',
    'j' => 'Día del año, tres dígitos con ceros iniciales',
    'k' => 'La hora en formato de 24 horas, con un espacio precediendo a los dígitos simples',
    'l' => 'La hora en formato de 12 horas, con un espacio precediendo a los dígitos simples',
    'm' => 'Representación de dos dígitos del mes',
    'n' => 'Un carácter de nueva línea ("\n")',
    'o' => '',
    'p' => '"AM" o "PM" en MAYÚSCULAS basados en la hora dada',
    'q' => '',
    'r' => 'Lo mismo que "%I:%M:%S %p"',
    's' => 'Marca temporal del instante de la Época Unix',
    't' => 'Un carácter de tabulación ("\t")',
    'u' => 'Representación numérica del día de la semana del ISO-8601',
    'v' => '',
    'w' => 'Representación numérica del día de la semana',
    'x' => 'Representación preferida de la fecha basda en la configuración local, sin la hora',
    'y' => 'Representación de dos dígitos del año',
    'z' => 'El índice de la zona horaria UTC o la abreviatura (depende del sistema operativo)',
    '%' => 'Un carácter de porcentaje literal ("%")',
);

// Resultados.
$valores_strftime = array();

// Evaluar los formatos, mientras suprime cualquier error.
foreach($formatos_strftime as $formato => $descripción){
    if (False !== ($valor = @strftime("%{$formato}"))){
        $valores_strftime[$formato] = $valor;
    }
}

// Encontrar el valor más largo.
$longitudValorMáx = 2 + max(array_map('strlen', $valores_strftime));

// Notificar los formatos conocidos.
foreach($valores_strftime as $formato => $valor){
    echo "<br> <br>Formato conocido    : '{$formato}' = ", str_pad("'{$valor}'", $longitudValorMáx), " ( {$formatos_strftime[$formato]} )\n";
}

// Notificar los formatos desconocidos.
foreach(array_diff_key($formatos_strftime, $valores_strftime) as $formato => $descripción){
    echo "<br> <br>Formato desconocido : '{$formato}'   ", str_pad(' ', $longitudValorMáx), ($descripción ? " ( {$descripción} )" : ''), "\n";
} */
?>
<?php
//Se define el timezone que sea necesario
//date_default_timezone_set('America/Argentina/Buenos_Aires');
function fechaCastellano ($fecha) {
  $fecha = substr($fecha, 0, 10); //echo $fecha; exit;
  $numeroDia = date('d', strtotime($fecha));
  $dia = date('l', strtotime($fecha));
  $mes = date('F', strtotime($fecha));
  $anio = date('Y', strtotime($fecha));
  $dias_ES = array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
  $dias_EN = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday");
  $nombredia = str_replace($dias_EN, $dias_ES, $dia);
$meses_ES = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
  $meses_EN = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
  $nombreMes = str_replace($meses_EN, $meses_ES, $mes);
  return $nombredia." ".$numeroDia." de ".$nombreMes." de ".$anio;
}

//La fecha que queremos pasar a castellano
//$miFecha = "11-12-2019"; //dia-mes-año
//echo $miFecha."<br>";
//echo fechaCastellano($miFecha);
//exit;

$hoy = getdate();
print_r($hoy);
$nombredia = $hoy['weekday'];
echo $hoy['mday'].'-'.$hoy['mon'].'-'.$hoy['year'];


echo " ". $nombredia; exit;

$hoy = date('U');
$miFecha = $hoy['mday'].'-'.$hoy['mon'].'-'.$hoy['year']; //echo $hoy[0]; exit;
//$miFecha = '26-11-2019';
echo fechaCastellano($miFecha);

$dd = $hoy['mday'];
$mm = $hoy['mon'];
$aa = $hoy['year'];
$dini = $hoy['wday'];


function getUltimoDiaMes($elAnio,$elMes) {
  return date("d",(mktime(0,0,0,$elMes+1,1,$elAnio)-1));
  
  // mktime ([ int $hour = date("H") [, int $minute = date("i") [, int $second = date("s") [, int $month = date("n") [, int $day = date("j") [, int $year = date("Y") [, int $is_dst = -1 ]]]]]]] ) : int
}
 
function primer($mes,$aaa){
	//return date("w",(mktime(0,0,0,$mes,1,$aaa));
}
//Ejemplo de uso
$ultimoDia = getUltimoDiaMes($aa,$mm);
echo "<br>";
echo getUltimoDiaMes($aa,$mm)."<br/>"; //exit
echo "<br>".$dini; exit;
//echo "<br>".primer($mm,$aa);
?>

<!DOCTYPE html>
<html>
<head>
<style>
* {box-sizing: border-box;}
ul {list-style-type: none;}
body {font-family: Verdana, sans-serif;}

.month {
  padding: 70px 25px;
  width: 100%;
  background: #1abc9c;
  text-align: center;
}

.month ul {
  margin: 0;
  padding: 0;
}

.month ul li {
  color: white;
  font-size: 20px;
  text-transform: uppercase;
  letter-spacing: 3px;
}

.month .prev {
  float: left;
  padding-top: 10px;
}

.month .next {
  float: right;
  padding-top: 10px;
}

.weekdays {
  margin: 0;
  padding: 10px 0;
  background-color: #ddd;
}

.weekdays li {
  display: inline-block;
  width: 13.6%;
  color: #666;
  text-align: center;
}

.days {
  padding: 10px 0;
  background: #eee;
  margin: 0;
}

.days li {
  list-style-type: none;
  display: inline-block;
  width: 13.6%;
  text-align: center;
  margin-bottom: 5px;
  font-size:12px;
  color: #777;
}

.days li .active {
  padding: 5px;
  background: #1abc9c;
  color: white !important
}

/* Add media queries for smaller screens */
@media screen and (max-width:720px) {
  .weekdays li, .days li {width: 13.1%;}
}

@media screen and (max-width: 420px) {
  .weekdays li, .days li {width: 12.5%;}
  .days li .active {padding: 2px;}
}

@media screen and (max-width: 290px) {
  .weekdays li, .days li {width: 12.2%;}
}
</style>
</head>
<body>

<h1>CSS Calendar</h1>

<div class="month">      
  <ul>
    <li class="prev">&#10094;</li>
    <li class="next">&#10095;</li>
    <li><?php echo $hoy[month]."<br>".$hoy[year]; ?>    </li>
  </ul>
</div>

<ul class="weekdays">
  <li>Dom</li>
  <li>Lun</li>
  <li>Mar</li>
  <li>Mié</li>
  <li>Jue</li>
  <li>Vie</li>
  <li>Sáb</li>
</ul>
<ul class="days" id="losD">
<?php 
if($hoy[month]=="4" OR $hoy[month]=="7" OR $hoy[month]=="9" OR $hoy[month]=="11"){$c=30; }
else{
	if($hoy[month]=="2"){$c=28; }
	else{$c=31;}
}

for($j=0; $j<7; $j++){

}	



for ($i=1; $i<($c+1); $i++){
	//echo '<li id="d'.$i.'">'.$i.'</li>';
}
?>
</ul>
  <!--
  <li>1</li>
  <li>2</li>
  <li>3</li>
  <li>4</li>
  <li>5</li>
  <li>6</li>
  <li>7</li>
  <li>8</li>
  <li>9</li>
  <li><span class="active">10</span></li>
  <li>11</li>
  <li>12</li>
  <li>13</li>
  <li>14</li>
  <li>15</li>
  <li>16</li>
  <li>17</li>
  <li>18</li>
  <li>19</li>
  <li>20</li>
  <li>21</li>
  <li>22</li>
  <li>23</li>
  <li>24</li>
  <li>25</li>
  <li>26</li>
  <li>27</li>
  <li>28</li>
  <li>29</li>
  <li>30</li>
  <li>31</li>
</ul>-->

</body>
</html>
