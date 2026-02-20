<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html>
<head>
<title>Sort a HTML Table Alphabetically</title>
<style>
table {
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

th, td {
    text-align: left;
    padding: 16px;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
</head>
<body>

<p>Click the button to sort the table alphabetically, by fecha:</p>
<p><button onclick='sortTable2("a","f")'>Sort Asc</button> <button onclick='sortTable2("d","f")'>Sort Desc</button></p>
<p><button onclick='sortTable2("a","e")'>Sort Asc</button> <button onclick='sortTable2("d","e")'>Sort Desc</button></p>
<table id="myTable">
  <tr>
  	<th>Fecha</th>
    <th>Name</th>
    <th>Country</th>
  </tr>
  <tr>
  	<td>10/01/2017</td>
    <td>Berglunds snabbkop</td>
    <td>Sweden</td>
  </tr>
  <tr>
  	<td>10/02/2017</td>
    <td>North/South</td>
    <td>UK</td>
  </tr>
  <tr>
 	<td>09/01/2017</td>
    <td>Alfreds Futterkiste</td>
    <td>Germany</td>
  </tr>
  <tr>
  	<td>10/03/2016</td>
    <td>Koniglich Essen</td>
    <td>Germany</td>
  </tr>
  <tr>
  	<td>17/03/2015</td>
    <td>Magazzini Alimentari Riuniti</td>
    <td>Italy</td>
  </tr>
  <tr>
  	<td>22/12/1950</td>
    <td>Paris specialites</td>
    <td>France</td>
  </tr>
  <tr>
  	<td>05/08/1930</td>
    <td>Island Trading</td>
    <td>UK</td>
  </tr>
  <tr>
    <td>01/01/2018</td>
    <td>Laughing Bacchus Winecellars</td>
    <td>Canada</td>
  </tr>
</table>

<script>
function sortTable() {
  var table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.getElementsByTagName("TR");
    /*Loop through all table rows (except the
    first, which contains table headers):*/
	//
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[0]; //alert(x);
      y = rows[i + 1].getElementsByTagName("TD")[0]; //alert(y);
      //check if the two rows should switch place:
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        //if so, mark as a switch and break the loop:
        shouldSwitch= true;
        break;
      }
    }
	
	
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}

function sortTable2(s,c) {//alert(s); alert(c);
  var table, rows, switching, i, x, y, shouldSwitch;
  var f1, f2, ini;  
  
  if(c=="f"){
	  f1 = new Date();
	  f2 = new Date();
	  ini = 0;
  }//c=="f"
  
   if(c=="e"){//expediente, caratula	
	  ini = 1;
   }//c=="e"
  table = document.getElementById("myTable");
  switching = true;
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.getElementsByTagName("TR");
    for (i = 1; i < (rows.length - 1); i++) {
      shouldSwitch = false;
      x = rows[i].getElementsByTagName("TD")[ini]; //alert(x.innerHTML.toLowerCase());
      y = rows[i + 1].getElementsByTagName("TD")[ini]; //alert(y);
      
  	  if(c=="f"){ // FECHA 
		  var F1 = x.innerHTML.split("/");
		  var F2 = y.innerHTML.split("/");
		  
		  f1.setFullYear(F1[2]);	  
		  f1.setMonth(F1[1]-1);
		  f1.setDate(F1[0]);
		  
		  f2.setFullYear(F2[2]);	  
		  f2.setMonth(F2[1]-1);
		  f2.setDate(F2[0]);		 
	 } //(c=="f")
	 
	 if(c=="e"){
	 	f1= x.innerHTML.toLowerCase(); //alert(f1); return;
		f2= y.innerHTML.toLowerCase();	
	 }//(c=="e")

	
	 if(c=="f" || c=="e"){
	 	//  
		if(s=="a"){
			 if (f1 > f2) {
				shouldSwitch= true;
				break;		  
		 	 }
		}
	
		if(s=="d"){
			 if (f2 > f1) {
				//if so, mark as a switch and break the loop:
				shouldSwitch= true;
				break;		  
		 	 }
		}  
    }//(c=="f") 
	
	}//FOR
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
	
  }//while (switching)
}
</script>

</body>
</html>

