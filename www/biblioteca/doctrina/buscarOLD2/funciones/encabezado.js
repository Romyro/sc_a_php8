// JavaScript Document
function fecha(){
	var hoy = new Date();
	var dd = hoy.getDate(); 
	document.getElementById('dia').innerHTML = dd;
	var mm = parseInt(hoy.getMonth()) + 1 ; //alert(mm)
	var aa = hoy.getFullYear(); 
	var hh = hoy.getHours(); ;
	var meses = new Array ("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
 	document.getElementById('mes').innerHTML =  meses[hoy.getMonth()] + "/" + aa;
}