<?php
//Días hábiles
$fecha = date('d/m/Y');
$ndiashabilesasumar=5;
$vence = AddWorkDays($fecha, $ndiashabilesasumar);
echo $vence;
//las dos funciones trabajan juntas
function AddDays($fecha, $ndiasasumar){
    list($dia, $mes, $año) = split("/", $fecha);
    $nueva = mktime(0, 0, 0, $mes, $dia, $año) + $ndiasasumar * 24 * 60 * 60;
    $nuevafecha = date("d/m/Y", $nueva);
    return($nuevafecha);
}

function AddWorkDays($fecha, $ndiashabilesasumar){
    $i=0;
    $inhabiles = array('24/12/'.date("Y").'','31/12/'.date("Y"));
    while ($i < $ndiashabilesasumar) {
        $fecha = AddDays($fecha, 1);
        list($dia, $mes, $año) = split("/", $fecha);
        if(date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 6 && date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 7){
            if(!in_array($fecha,$inhabiles)){$i += 1;}
        }
    }
    return $fecha;
}


/*
function addWorkDays ($date, $num_days) {
    function getNumberOfDay($day) {
        switch ($day) {
            case "Monday":      return 2;
            case "Tuesday":     return 3;
            case "Wednesday":   return 4;
            case "Thursday":    return 5;
            case "Friday":      return 6;
            case "Saturday":    return 7;
        }
        return 1;
    }

        list($day,$month,$year) = preg_split("/\./", $date);
        $date_timestamp = mktime(0,0,0,$month,$day,$year);
        $day_of_week = getNumberOfDay(date("l",$date_timestamp));

    if ($num_days > (6-$day_of_week)) {
        if (($num_days - (6-$day_of_week))%5 == 0) {
            $i = (6-$day_of_week) + 7*(floor(($num_days-(6-$day_of_week))/5)) + ($num_days-(6-$day_of_week))%5;
            $final_date = $date_timestamp + 60*60*24*$i;
        } else {
            $i = 60*60*24*((6-$day_of_week) + 7*(floor(($num_days-(6-$day_of_week))/5))+($num_days-(6-$day_of_week))%5+2);
            $final_date = $date_timestamp + $i;
        }
    }
    if ($num_days <= (6-$day_of_week)) {
        $final_date = $date_timestamp+$num_days*60*60*24;
    }
    if ($day_of_week == 7) {
        if (($num_days%5) == 0) {
            $k = 7*(floor(($num_days)/5))-1;
            $final_date = $date_timestamp+60*60*24*$k;
        }
        if ($num_days%5 <> 0) {
            $k = 7*(floor(($num_days)/5))+1+$num_days%5;
            $final_date = $date_timestamp+60*60*24*$k;
        }
    }

    if ($day_of_week == 1) {
        if ($num_days%5 == 0) {
            $k = 7*(floor(($num_days)/5))-2;
            $final_date = $date_timestamp+60*60*24*$k;
        }
        if ($num_days%5 <> 0) {
            $k = 7*(floor(($num_days)/5))+$num_days%5;
            $final_date = $date_timestamp+60*60*24*$k;
        }
    }
    return date("d.m.Y", $final_date);
}
$date = "05.07.2012";
$num_days = 1;
echo addWorkDays($date,$num_days);
*/
?>