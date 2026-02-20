
function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}



function myFunction() {
	
	var  i = 0; 
	var coincide = 0;
    	
	var inputTarea = document.getElementById("esTarea"); 
	var	filterTarea = inputTarea.value.toUpperCase();	
	var tdTarea = "";
	var txtValueT = "";
	var mostrarT = ""
	
	var inputDescr = document.getElementById("esDescr");
	var	filterDescr = inputDescr.value.toUpperCase();
	var tdDescr = "";
	var txtValueD = "";
	var mostrarD = "";
	
	var inputWeb = document.getElementById("esWeb"); 
	var filterWeb = inputWeb.value.toUpperCase();
	var tdWeb = "";
	var txtValueW = "";
	var mostrarW = "";

  

	var table = document.getElementById("myTable");
	var tr = table.getElementsByTagName("tr");  
  
	for (i = 0; i < tr.length; i++) {
		if ( tr[i].getElementsByTagName("td")[0] ) { 
			tdTarea = tr[i].getElementsByTagName("td")[0]; 
			txtValueT = tdTarea.textContent || tdTarea.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[1] ) { 
			tdDescr = tr[i].getElementsByTagName("td")[1]; 
			txtValueD = tdDescr.textContent || tdDescr.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[2] ) {
			tdWeb = tr[i].getElementsByTagName("td")[2];
			txtValueW = tdWeb.textContent || tdWeb.innerText;
		}
		
		if ( inputTarea != "" && txtValueT != "") {
			if ( txtValueT.toUpperCase().indexOf(filterTarea) > -1 ) { mostrarT = ""; }
			else { mostrarT = "none"; }
		}
		
		if ( inputDescr != "" && txtValueD != "") {
			if ( txtValueD.toUpperCase().indexOf(filterDescr) > -1 ) { mostrarD = ""; }
			else { mostrarD = "none"; }
		}
		
		if ( inputWeb != "" && txtValueW != "" ) {
			if ( txtValueW.toUpperCase().indexOf(filterWeb) > -1 ) { mostrarW = ""; }
			else { mostrarW = "none"; }
		}
	//}
	
	/**/
	
	
		if ( mostrarT !== "none" && mostrarD != "none" && mostrarW != "none") {
			 tr[i].style.display = ""; 
			 coincide++;
			
		} else { tr[i].style.display = "none"; }
	
  }
  
  if (  (coincide - 1) > 0 ) { document.getElementById('coincidencias').innerHTML = coincide - 1; }
  else { document.getElementById('coincidencias').innerHTML = ""; }
}
