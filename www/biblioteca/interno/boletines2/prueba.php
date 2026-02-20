<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<!doctype html>
<html>
<head>
   
    <?php
    

    $rowperpage = 20;
    $row = 0;

    // Previous Button
    if(isset($_POST['but_prev'])){
        $row = $_POST['row'];
        $row -= $rowperpage;
        if( $row < 0 ){
            $row = 0;
        }
    }

    // Next Button
    if(isset($_POST['but_next'])){
        $row = $_POST['row'];
        $allcount = $_POST['allcount'];

        $val = $row + $rowperpage;
        if( $val < $allcount ){
            $row = $val;
        }
    }

    // generating orderby and sort url for table header
    function sortorder($fieldname){
        $sorturl = "?order_by=".$fieldname."&sort=";
        $sorttype = "asc";
        if(isset($_GET['order_by']) && $_GET['order_by'] == $fieldname){
            if(isset($_GET['sort']) && $_GET['sort'] == "asc"){
                $sorttype = "asc";
            }
        }
        $sorturl .= $sorttype;
        return $sorturl;
    }
    ?>
	
<style>

#content{
    border:1px solid darkgrey;
    border-radius:3px;
    padding:5px;
    width: 75%;
    margin: 0 auto;
}

/* Table */
#emp_table {
    border:3px solid lavender;
    border-radius:3px;
}

/* Table header */

.tr_header th a{
    color: white;
    text-decoration: none;
}

.tr_header{
    background-color:dodgerblue;
}

.tr_header th{
    color:white;
    padding:10px 0px;
    letter-spacing: 1px;
}

/* Table rows and columns */
#emp_table td{
    padding:10px;
}
#emp_table tr:nth-child(even){
    background-color:lavender;
    color:black;
}

/* */
#div_pagination{
    width:100%;
    margin-top:5px;
    text-align:center;
}

.button{
    border-radius:3px;
    border:0px;
    background-color:mediumpurple;
    color:white;
    padding:10px 20px;
    letter-spacing: 1px;
}

</style>
</head>
<body>
<div id="content">
    <table width="100%" id="emp_table" border="0">
        <tr class="tr_header">
            <th>S.no</th>			
            <th ><a href="<?php echo sortorder('tipo'); ?>" class="sort">Tipo</a></th>
			<th ><a href="<?php echo sortorder('fecha'); ?>" class="sort">Fecha</a></th>
			<th ><a href="<?php echo sortorder('caratula'); ?>" class="sort">Caratula</a></th>
            <th ><a href="<?php echo sortorder('voces'); ?>" class="sort">Voces</a></th>
            <th ><a href="<?php echo sortorder('enlace'); ?>" class="sort">Enlace</a></th>
            <th ><a href="<?php echo sortorder('trib'); ?>" class="sort">Tribunal</a></th>
            <!--<th ><a href="<?php //echo sortorder('emp_name'); ?>" class="sort">Name</a></th>
            <th ><a href="<?php //echo sortorder('salary'); ?>" class="sort">Salary</a></th>
            <th ><a href="<?php //echo sortorder('gender'); ?>" class="sort">Gender</a></th>
            <th ><a href="<?php //echo sortorder('city'); ?>" class="sort">City</a></th>
            <th ><a href="<?php //echo sortorder('email'); ?>" class="sort">Email</a></th>-->
        </tr>
        <?php
        // count total number of rows
        $sql = "SELECT COUNT(*) AS cntrows FROM bol_Mza WHERE tipo LIKE 'F' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount();	
		$allcount = $res->fields['cntrows'];
      /*  $result = mysqli_query($con,$sql);
        $fetchresult = mysqli_fetch_array($result);
        $allcount = $fetchresult['cntrows'];*/

        // selecting rows


        $orderby = " ORDER BY id_mza desc ";
        if(isset($_GET['order_by']) && isset($_GET['sort'])){
            $orderby = ' order by '.$_GET['order_by'].' '.$_GET['sort'];
        }

        // fetch rows
        $sql = "SELECT * FROM bol_Mza WHERE tipo LIKE 'F'  ".$orderby." limit $row,".$rowperpage;
        $res =  $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	//mysqli_query($con,$sql);
        $sno = $row + 1;
        while(!$res->EOF){
            $tipo = $res->fields['tipo'];
            $caratula = $res->fields['caratula'];
            $voces = $res->fields['voces'];
            $enlace =$res->fields['enlace'];
            $trib = $res->fields['trib'];
            ?>
            <tr>
                <td align='center'><?php echo $sno; ?></td>
                <td align='center'><?php echo $tipo; ?></td>
                <td align='center'><?php echo $caratula; ?></td>
                <td align='center'><?php echo $voces; ?></td>
                <td align='center'><?php echo $enlace; ?></td>
                <td align='center'><?php echo $trib; ?></td>
            </tr>
            <?php
            $sno ++;
			$res->MoveNext();
        }
        ?>
    </table>
    <form method="post" action="">
        <div id="div_pagination">
            <input type="hidden" name="row" value="<?php echo $row; ?>">
            <input type="hidden" name="allcount" value="<?php echo $allcount; ?>">
            <input type="submit" class="button" name="but_prev" value="Previous">
            <input type="submit" class="button" name="but_next" value="Next">
        </div>
    </form>
</div>
</body>
</html>
