// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)
const J = ["Adaro", "Day", "Garay Cueli", "Gomez", "Llorente", "Palermo", "Valerio", "Otro"];


function armarJueces(tipo,juez_n){
	
	var Ju = juez_n.split("_");
	var ju = Ju[0];
	var n = Ju[1];
	
	var padre = $("#j" + n);
	var nombre = "Juez " + n;
	
	var siguiente = "juez_" + (parseInt(n) + 1)
	var Jaux = [];
	
	for (var i = 1;  i < 8; i++ ){
		var idd = "juez_" + i
		if ( document.getElementById(idd) ){
			var nom = document.getElementById(idd).value; 
			for (var k = 0; k < J.length; k++ ){
				if ( J[k] != nom ){ Jaux.push(J[k]); }
			}
		}
	}
	//alert(Jaux);
	//var s1 = "";
//	var s2 = "";
//	var s3 = "";
//	var s4 = "";
//	var s5 = "";
//	var s6 = ""
//	var s7 = "";
//	if ( document.getElementById("juez_1") ){ s1 = document.getElementById("juez_1").value; }
//	if ( document.getElementById("juez_2") ){ s2 = document.getElementById("juez_2").value; }
//	if ( document.getElementById("juez_3") ){ s3 = document.getElementById("juez_3").value; }
//	if ( document.getElementById("juez_4") ){ s1 = document.getElementById("juez_4").value; }
//	if ( document.getElementById("juez_5") ){ s2 = document.getElementById("juez_5").value; }
//	if ( document.getElementById("juez_6") ){ s3 = document.getElementById("juez_6").value; }
//	if ( document.getElementById("juez_7") ){ s7 = document.getElementById("juez_7").value; }
	//return;
	
	
	padre.empty();
	
	switch ( n ){
		case 1: break;
	//	case 2:
		
	}
	
	
	
	var s = $('<select>', {
				id    : juez_n,
				on    : {
				change: function() {armarJueces(tipo,siguiente);}
					
				
             }
    });
		  
		  
	if ( tipo == "A" || tipo == "S" ){
		//var s = $("<select></select>");
		//s.attr("id",juez_n);
		
		o = $("<option value=\"\">" + nombre + "</option>");
		s.append(o);
		
		for ( var i = 0; i < Jaux.length; i=i+1){
			o = $("<option value=\""+Jaux[i]+"\">" + Jaux[i] + "</option>");
			s.append(o);
		} // for
	
	}
	padre.append(s);
}


$(function() {	
	
/*
	resetear();
	
	$("#b_BuscarFS").click(function(){		
		validarDatos("0","listado");
	});
	
	$("#b_LimpiarFS").click(function(){			
		resetear();
	});
*/	
	
	$("#tipo").change(function(){ 
		/*
		$("#sSC").css("display","none");
		$("#sCC").css("display","none");
		$("#sCF").css("display","none");
		$("#sCT").css("display","none");
		*/
		var tipo = $("#tipo").val();
		// alert(fuero);
		armarJueces(tipo,"juez_1");
		
  	});	
	
	
	
/*	
	$("#expediente").on({
		
		keydown: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert(key);
			// allow backspace, tab, delete, arrows, numbers, enter and keypad numbers ONLY
			return (
			  key == 8 ||
			  key == 9 ||
			//  key == 13 ||
			  key == 46 ||
			  (key >= 37 && key <= 40) || 
			  (key >= 48 && key <= 57) ||
			  (key >= 96 && key <= 105) ||
			  key == 109 || // guion medio
			  key == 111 // barra
			);
			//$(this).css("background-color", "lightgray");
		},
		
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){
				var expe = $(this).val();
				var patron = /^(13\-[0-9]{8}\-[0-9]{1}(\/[0-9]+)*)$|^[0-9]{3,}$|^[0-9]{1,}(\/[0-9]{2})$/g;
				var prueba = patron.test(expe); 
				
				if(prueba === true){
					//$(this).css("background-color", "yellow");
					//validarDatos("listado");
				}
				
				//else{$(this).css("background-color", "red");}
			}  
		  //$(this).val($(this).val().replace(/[^0-9\/\-]/g, ''));
		 
		  
		}  
  	});
	
	
	/*
	$("#libre").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){
				leerDatos();
			}				
		}
	});

	
	$("#expediente").on({
		
		keydown: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert(key);
			// allow backspace, tab, delete, arrows, numbers, enter and keypad numbers ONLY
			return (
			  key == 8 ||
			  key == 9 ||
			//  key == 13 ||
			  key == 46 ||
			  (key >= 37 && key <= 40) || 
			  (key >= 48 && key <= 57) ||
			  (key >= 96 && key <= 105) ||
			  key == 109 || // guion medio
			  key == 111 // barra
			);
			//$(this).css("background-color", "lightgray");
		},
		
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){
				var expe = $(this).val();
				var patron = /^(13\-[0-9]{8}\-[0-9]{1}(\/[0-9]+)*)$|^[0-9]{3,}$/g;
				var prueba = patron.test(expe); 
				
				if(prueba === true){leerDatos();}
				
				//else{$(this).css("background-color", "yellow");}
			}  
		  //$(this).val($(this).val().replace(/[^0-9\/\-]/g, ''));
		 
		  
		}  
  	});
	
	$("#partes").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){leerDatos(); }				
		}
	});
	
	$("#preopinante").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){leerDatos(); }				
		}
	});
	
	$("#cota").change(function(){
   		if($("#cota" ).val() != "0"){
			$("#fecha").attr("disabled",false);
			$("#fecha").focus();
		}else{
			$("#fecha").val("");
			$("#fecha").attr("disabled",true);
		}
	});	
	
	
	$("#ubica").change(function(){
   		if($("#ubica" ).val() != "0"){
			$("#libro").attr("disabled",false);
			$("#fojas").attr("disabled",false);
			$("#libro").focus();
		}else{
			$("#libro").val("");
			$("#libro").attr("disabled",true);
			$("#fojas").val("");
			$("#fojas").attr("disabled",true);
		}
	});	
	
	
	
	$("#numero").on({
		
		keydown: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert(key); return;
			// backspace, tab, delete,  enter,  numbers and keypad numbers ONLY
			return (
			  key == 8 ||
			  key == 9 ||
			  key == 46 ||			
			  //key == 13 ||
			  (key >= 37 && key <= 40) ||
			  (key >= 48 && key <= 57) || // numeros
			  (key >= 96 && key <= 105) // numeros
			);
			//$(this).css("background-color", "lightgray");
		},
		
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if(key == 13){
			//	var expe = $(this).val();
//				var patron = /^(13\-[0-9]{8}\-[0-9]{1}(\/[0-9]+)*)$|^[0-9]{3,}$/g;
//				var prueba = patron.test(expe); 
//				
//				if(prueba === true){leerDatos();}
				
				//else{$(this).css("background-color", "yellow");}
			}  
		  //$(this).val($(this).val().replace(/[^0-9\/\-]/g, ''));
		 
		  
		}  
  	});
	
	
	
	
	$("#norma").change(function(){
		//alert($("#norma" ).val());
   		
		if($("#norma" ).val() != "0"){
			//$("#numero").attr("disabled",false);
			//$("#articulo").attr("disabled",false);
			//$("#numero").focus();
		
			var D = $("#norma" ).val().split("_");
			//alert(D[0]);
			
			if( D[0] == "LEY" || D[0] == "ACO" || D[0] == "DLE" || D[0] == "DEC" || D[0] == "DECM" || D[0] == "RES" ){
				
				$("#numero").attr("disabled",false);
				$("#articulo").attr("disabled",false);
				$("#numero").focus();
			
			} else {// D[0] == "LEY" 
			
				$("#numero").val("");
				$("#numero").attr("disabled",true);
				$("#articulo").attr("disabled",false);
				$("#articulo").focus();
			} // D[0] == "LEY" 
			
 
		}else{
			$("#numero").val("");
			$("#numero").attr("disabled",true);
			$("#articulo").val("");
			$("#articulo").attr("disabled",true);
		}
	});	
	
	
	$("#bBorra").click(function(){		
		var I = document.getElementsByTagName("input");
		for(var i=0; i < I.length; i++ ){
			
			if(I[i].type == "text" || I[i].type == "date"){
				I[i].value = "";
			};
		}
		
		var S = document.getElementsByTagName("select");
		for(var i=0; i < S.length; i++ ){
			S[i].selectedIndex = 0;
		}
		$("#elTe").empty();
		$("#ventanaTe").css("display","none");	
		$("#esSql").empty();
		$("#esRespuesta").empty();
		$("#barraLateral").css("display","none");
		$("#libre").focus();
		
	});
	
	
	$("#bBusca").click(function(){
		leerDatos();	
	});
	
	
	$("#bJuSel").click(function(){
		$("#esSeleccion").css("display","block");
	});
	
	
	$("#esRespuesta").mouseup(function() {
    	//var text = GetSelectedText();
		verificarPosibilidades();
    	//if (text != '') alert(text);
	});

	
	
	$("#qrcode").on(function(){
		jQuery('#qrcode').qrcode({
			text: "http://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/",
			width: 150,
			height: 150,
			color: "#3a3",
			//text: re[3],
			correctLevel: QRCode.CorrectLevel.H 
		});		
		
	});
	*/
	
	
});
