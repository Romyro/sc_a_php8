function verificaSeleccion(){
	var c = document.getElementById("lateral").getElementsByClassName("sel"); // cantidad unidades seleccionadas
	$('#canSel').text(c.length);
	if(c.length == 0){
		$("#lateral").css("display","none");
		$("#botonSel").css("display","none");
	}else{$("#botonSel").css("display","block"); }	
}


function openNav() {
	$("#lateral").css("display","table-cell");
	scrollToAnchor('idSel');
}

function closeNav() {
	$("#lateral").css("display","none");
}
	


function scrollToAnchor(aid){
    var aTag = $("a[name='"+ aid +"']");
    $('html,body').animate({scrollTop: aTag.offset().top},'slow');
}


// Copiar al Portapapeles

function copy_data() {
	// https://qawithexperts.com/article/javascript/creating-copy-to-clipboard-using-javascript-or-jquery/364
	
	$("#temporal").empty();
	
	var L = document.getElementById("lateral");
	var S = L.getElementsByClassName("sel");
	
	//alert(S.length); //return;
	
	var i = 0;
	
	for(i=0; i < S.length; i++){
		
		var ids = ""; // id div class .sel 
		var ust = ""; // unidad seleccionada título
		var usa = ""; // unidad seleccionada autor
		var usi = ""; // unidad seleccionada inventario
		var usu = ""; // unidad seleccionada ubicacion
		
		var u = $("<p></p>");
		$("#temporal").append(u);
				
		var aux =  "#" + S[i].id + " > div.row > div > p.ust"
		var ust =  $(aux).text(); 
		if(ust != ""){
			u.append($("<br>"));
			u.append(ust);
			u.append($("<br>")); 
		}		
		
		var aux = "#" + S[i].id + " > p > span.usa";
		var usa = $(aux).text();
		if(usa != ""){
			usa = "Autor: " + usa;
			u.append(usa); 
			u.append($("<br>")); 
		}		
		
		
		var aux = "#" + S[i].id + " > p > span.usi";
		var usi = "Inv. " + $(aux).text();
		u.append(usi); 
						
		var aux = "#" + S[i].id + " > p > span.usu";
		var usu = "&nbsp; - &nbsp;Ubi. " + $(aux).text();
		u.append(usu); 
		u.append($("<br>")); 		
		
		var P = S[i].getElementsByClassName("pag");
		var j=0;
		for(j=0; j < P.length; j++){
			var usp = "";
			var ustt = "";
			
			var aux = "#" + P[j].id + " > div > div > p > span.usp";
			var usp = "Pág.: " + $(aux).text() + "...";
			u.append(usp); 
			var aux = "#" + P[j].id + " > div > div > p > span.ustt";
			var ustt = $(aux).text();
			u.append(ustt); 
			u.append($("<br>"));
		} // for j
		
		//u.append($("<hr>&nbsp;<br>"));
		$("#temporal").append($("<hr>"));
	}// for i
	
	
	///////////////////////////////////////////
/*	var li = $("#Seleccion_Li").html();
	var sa = $("#Seleccion_Sa").html();
	$("#temporal").append(li)
	$("#temporal").append(sa)
	*/
	
	var containerid = temporal 
	
  	var range = document.createRange();
  	range.selectNode(containerid); //changed here
  	window.getSelection().removeAllRanges(); 
  	window.getSelection().addRange(range); 
 	document.execCommand("copy");
  	window.getSelection().removeAllRanges();
	$("#temporal").empty();
  	alert("Selección copiada al Portapapeles");
}





function armarTabla(O,clase){

	var tabla = $('<table><thead><tr class="encabezado"><th>Inv.</th><th>Unidad</th><th>Ubi.</th></tr></thead></table>');
	tabla.attr("class",clase);
	var tablaB = $("<tbody></tbody>");
	tabla.append(tablaB);
	
	for(var i = 0; i < O.length; i++){
		var tr = $("<tr></tr>");
		tablaB.append(tr);			
		var td1 = $("<td></td>");
		tr.append(td1);
		var td2 = $("<td></td>");
		tr.append(td2);
		var td3 = $("<td></td>");
		tr.append(td3);

		var id1 =  "#" + O[i].id + " > p > span.usi";
		var inv = $(id1).text();
		td1.append(inv);			
		
		var id2 = "#" + O[i].id + " > div.row > div > p.ust";
		var tit = $(id2).text();
		td2.append(tit);

		var ida = "#" + O[i].id + " > p > span.usa";
		if($(ida)){
			aut = $(ida).text(); 
			if(aut!=""){
				td2.append("<br>Autor: ");
				td2.append(aut);
			}
		}				
		
		var id3 = "#" + O[i].id + " > p > span.usu";
		var ubi = $(id3).text();
		td3.append(ubi);		
	} // for
	
	return tabla;
}


function aPddf(){
	
	var L = document.getElementById('Seleccion_Li').getElementsByClassName("sel");
	var S = document.getElementById('Seleccion_Sa').getElementsByClassName("sel");	
	var li = 0; // libros
	var sa = 0; // sala
	
	if(L.length > 0 || S.length > 0){
		
		$("#temporal").empty();
		
		if(L.length > 0){
			var clase = "tablaLibros";	
			li = L.length;
			$("#temporal").append(armarTabla(L,clase));			
		} // if
		
		if(S.length > 0){
			var clase = "tablaSala";	
			var sa = S.length;	
			$("#temporal").append(armarTabla(S,clase));
		} // if
		
		armarPdf(li,sa);
		$("#temporal").empty();
	} // if
	
}


function armarPdf(li,sa){
	
	var total = li + sa;	
	var seleccionados = "Seleccionados: " + total
	
	var doc = new jsPDF('p', 'pt', 'a4')	
	doc.text('Biblioteca "Martín Zapata"\r', 20 , 40)
	doc.setFontSize(12);
	doc.text(seleccionados, 20, 60)
	
	doc.setDrawColor(100,0,0); 
	doc.setLineWidth(0.5)
	doc.line(20, 70, 500, 70)
	
	var finalY = 90
	// Libros
	if(li > 0){		
		doc.text('Mesa de Entradas: ' + li, 40, finalY)		
		doc.autoTable({
			startY: finalY + 10,
			html: '.tablaLibros',		
        	theme: 'striped',
		})
		finalY = doc.lastAutoTable.finalY + 30
	} // li
	
	// Sala
	if(sa > 0){	
		doc.text('Sala de Lectura: ' + sa, 40, finalY)		
		doc.autoTable({
			startY: finalY + 10,
			html: '.tablaSala',		
        	theme: 'striped',
		})
	} // li
		
	var d = Date.now();
	doc.save(d);
}


function eliminarSel(){
	
	var Ch = $("input:checkbox");
	
	for(var i=0; i < Ch.length; i++){
		var cheq = Ch[i];
		$(cheq).prop("checked", false);
	}
	
	$("#canSel").text("0");
	$("#Seleccion_Li").empty();
	$("#Seleccion_Sa").empty();	
	verificaSeleccion();

}