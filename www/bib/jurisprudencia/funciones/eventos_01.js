// JavaScript Document
$(document).ready(function(){
	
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
		//leerDatos();	
		armarSql();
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
	
	
	
});
