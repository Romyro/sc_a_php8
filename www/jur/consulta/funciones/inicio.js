//TRIBUNALES
var vsc = new Array(); // Suprema Corte
vsc = ["1_1","2_1"];
var vcc = new Array();
vcc = ["1_1","2_1","3_1","4_1","5_1","1_2","2_2"]; //Cámaras Civiles , todas las circunscripciones
var vcr = new Array();
vcr = ["1_1","2_1","3_1","4_1","5_1","6_1","7_1","1_2","2_2","1_3"]; //Cámaras en lo Criminal, todas las circunscripciones
var vca= new Array();
vca = ["1_1"]; //Cámaras de Apelación en lo Criminal
var vcf= new Array();
vcf = ["1_1"]; //Cámara de Apelación de Familia
var vcm= new Array();
vcm = ["1_1","1_2","1_4"]; //Tribunales Penales de Menores
var vct= new Array();
vct= ["1_1","2_1","3_1","4_1","5_1","6_1","7_1","1_2","2_2","1_3","2_3","1_4"]; //Cámara Laborales
var vco= new Array();
vco= ["1_1","2_1","3_1","4_1","5_1"];//correccionales
var vjc= new Array(); //civiles
vjc= ["1_1","2_1","3_1","4_1","5_1","6_1","7_1","8_1","9_1","10_1","11_1","12_1","13_1","14_1","15_1","16_1","17_1","18_1","19_1","20_1","21_1","22_1","23_1","24_1","1_2","2_2","3_2","4_2","1_3","2_3","3_3","1_4","2_4"];	 

var vgc = new Array(); // Gestión Asociada Civil GEJUAS
vgc = ["1_1","2_1","3_1","4_1"];

var vjq= new Array();//concursales
vjq= ["1_1","2_1","3_1","1_2"];
var vjt= new Array();//tributarios
vjt= ["0_1","1_1","2_1","3_1","4_1","5_1","6_1"];


$("#dTri").css("display","none");
$("#dComp").css("display","block");

//var tribu = "SC";
//var tribu;




function sMenu(instancia){	
	tribu = instancia;
	var nombre = "";
	var vector = new Array();
	var n = ""; 
	sql = ""; 
	
	var menu = [];
	menu = $(".flex-container").find('.active');
	
	if (menu.length > 0){
		var i = 0;
		for (i=0; i < menu.length; i++){
			var id = "#" + menu[i].id;
			$(id).removeClass("active");
		}
	}
	
	var neoid = "#" + instancia;
	$(neoid).addClass( "active" );
	
	switch(instancia){
		case "SC": nombre = "Suprema Corte de Justicia";			
			vector = vsc;
			n = "Sala";
			break;
		
		case "CC": nombre = "Cámaras en lo Civil, Comercial y Minas";
			vector = vcc;
			n = "Camara en lo Civil";
			break;
		
		case "CF": nombre = "Cámara de Apelaciones de Familia";
			vector = vcf;
			n = "Cámara de Apleaciones de Familia";
			break;
		
		case "CR": nombre = "Cámaras en lo Criminal";
			vector = vcr;
			n = "Cámara en lo Criminal";
			break;
		
		case "CA": nombre = "Cámara de Apelación en lo Criminal";
			vector = vca;
			n = "Cámara de Apelación en lo Criminal";
			break;
		
		case "CM": nombre = "Cámara Penal de Menores";
			vector = vcm;
			n = "Cámara Penal de Menores";
			break;
		
		case "CT": nombre = "Cámaras del Trabajo";
			vector = vct;
			n = "Cámara del Trabajo";
			break;
		
		default: nombre = "";
			vector = new Array();
			n = "";
			break;			
	}
	
	$("#esFuero").text(nombre);	
	armarTribunales(vector, instancia, n);
	$("#libre").focus();
	return;
}


function armarTribunales(v, instancia, n){ 

	var inst = tribu.toLowerCase();
	$("#tribunal").empty();
	
	if(inst == "sc"){
		$("#dTri").css("display","none");
		$("#dComp").css("display","block");
		
		$('#labelTri').text("Sala");
		$("#tribunal").append('<option value="SC">...</option>');
		$("#tribunal").append('<option value="sc_1_1">Sala Primera</option');		
		$("#tribunal").append('<option value="sc_2_1">Sala Segunda</option');
		
	}else{
		$("#dTri").css("display","block");
		$("#dComp").css("display","none");
		
		$("#competencia").val("");
		
		$('#labelTri').text("Tribunal");
		var long_v = v.length;
	
		if(long_v > 1){
			$("#tribunal").append('<option value="' + instancia + '">...</option>'); 
		}
		var i = 0;	
		for(i=0; i < long_v; i++){
			var tr = v[i].split("_");
			var num = tr[0]; //numero de tribunal
			var cir = tr[1]; //cicunscripción;
			var valor = inst + "_" + num + "_" + cir;
			var o = $('<option>' + num + 'º ' + n + ' - ' + cir + 'º Circunscripción' + '</option>');
			o.val(valor);
			$("#tribunal").append(o);
		} // for
	
	} // if	
	return;
	
}


function borra(id){
	sql = "";
	switch(id){
		case "tesauro":
			$('#tes').val("");
			$('#listaTe').empty();
			$("#ventanaTe").css("display","none");	
			$('#tes').focus();	
		break;
		
		case "fecha":
			document.getElementById('cota').selectedIndex = 0;
			$("#fecha").val("");
		break;
		
		case "u": 
			document.getElementById('ubica').selectedIndex = 0; 
			$("#libro").val("");
			$("#fojas").val("");
			$("#ubica").focus();
		break;
		
		case "n":
			document.getElementById('norma').selectedIndex = 0; 
			$("#numero").val("");
			$("#articulo").val("");
		break;
		
		default:
			var o = document.getElementById(id);
			if(o.tagName == "INPUT"){
				o.value = "";
				o.focus(); 
			}else{
				if(o.tagName == "SELECT"){o.selectedIndex = 0; }
				
			}
		break;
			
	} // switch
	
}


// Draggable DIV Element
function dragElement(elmnt) {
	var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
	if (document.getElementById(elmnt.id + "header")) {
    	/* if present, the header is where you move the DIV from:*/
    	document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
  	} else {
    	/* otherwise, move the DIV from anywhere inside the DIV:*/
    	elmnt.onmousedown = dragMouseDown;
  	}

  	function dragMouseDown(e) {
    	e = e || window.event;
    	e.preventDefault();
    	// get the mouse cursor position at startup:
    	pos3 = e.clientX;
    	pos4 = e.clientY;
    	document.onmouseup = closeDragElement;
    	// call a function whenever the cursor moves:
    	document.onmousemove = elementDrag;
  	}
	
	function elementDrag(e) {
    	e = e || window.event;
    	e.preventDefault();
    	// calculate the new cursor position:
    	pos1 = pos3 - e.clientX;
    	pos2 = pos4 - e.clientY;
    	pos3 = e.clientX;
    	pos4 = e.clientY;
    	// set the element's new position:
    	elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    	elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
  	}

  	function closeDragElement() {
    	/* stop moving when mouse button is released:*/
    	document.onmouseup = null;
    	document.onmousemove = null;
  	}
}
