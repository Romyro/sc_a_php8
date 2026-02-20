// Sumarios

function datosS(){
	var valido = false;
	var parametro = ""; 
	
// materia	
	var materia = $("#materia").val();
	if ( materia == "" ) {
		alert("\nSeleccionar Materia\n");
		$("#materia").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
	
// voces
	var voces = leerVoces();
	if ( voces == "" ) {
		valido = false;
		alert("\nIngresar alguna voz.\n");
		$("#voz").focus();
		return [valido,parametro];
		
	} else {	
		// sacar espacios en blanco entre guiones y despuÃ©s vectorizar
		var Vo = voces.replace(/ - /g, "-").split("-");			
		// Verificar que ninguna voz coincida con la materia
		for ( var i = 0; i < Vo.length; i++ ) {								
			if ( Vo[i].trim() == materia.trim() ) {
				valido = false;
				var msg_1 = "\nError: la voz " + Vo[i].trim() + "\ncoincide con la Materia Seleccionada.\n";
				alert(msg_1); 
				return [valido,parametro];
			} else { 
				valido = true; 
			} 			
		} // for
	}
	
// texto	
	var texto = $("#texto").val();
	/* POR PEDIDO DE LAS RELATORAS ESTE CAMPO NO ES OBLIGATORIO
	if ( texto == "" ) {
		valido = false;
		alert("\nIngresar Texto del Sumario.\n");
		$("#texto").focus();
		return [valido,parametro];
	} else { 
		valido = true;	
	}	
	*/
	
// voto/s		
	var preopinante = "";
	var disidente = "";
	var ampliatorio = "";
	var otrovoto = "";	
	var minoria = "" ;
	var adhiereV = "";
	var adhiereD = "";
	var adhiereA = "";
	var adhiereO = "";	
	var tipoVoto = $("#tipoVotoS").val();
	
	var votante = "";
	var adherente = "";	
	
	if ( tipoVoto != "" ) {
		
		votante = $("#sVotante").val();
				
		if ( votante == "" ){
			valido = false;
			alert("\nSeleccionar Juez.\n");
			$("#sVotante").focus();
			return [valido,parametro];	
					 
		} else {
			valido = true;
			adherente = obtenerAdhiere("sAdherente");
			
			switch(tipoVoto){
				case "preopinante": 
					preopinante = votante; 
					adhiereV = adherente;
				break;				
				case "disidente": 
					disidente = votante; 
					adhiereD = adherente;
				break;
				case "ampliatorio": 
					ampliatorio = votante; 
					adhiereA = adherente;
				break;
				case "otrovoto": 
					otrovoto = votante; 
					adhiereO = adherente;
				break;
			} // switch
			
		} // votante == ""
		
		
	
	} //tipoVoto != ""
	
	//////////////////////////////////////////////////

	//alert("valido: " + valido);
	
	parametro+= "&materia=" + encodeURIComponent(materia);	
	parametro+= "&voces=" + encodeURIComponent(voces);
	parametro+= "&texto=" + encodeURIComponent(texto);		
	parametro+= "&tipoVotoS=" + encodeURIComponent(tipoVoto);	
	parametro+= "&voto=" + encodeURIComponent(preopinante); 
	parametro+= "&adhiereV=" + encodeURIComponent(adhiereV);
	parametro+= "&disidente=" + encodeURIComponent(disidente);
	parametro+= "&adhiereD=" + encodeURIComponent(adhiereD);
	parametro+= "&ampliatorio=" + encodeURIComponent(ampliatorio);
	parametro+= "&adhiereA=" + encodeURIComponent(adhiereA);
	parametro+= "&otrovoto=" + encodeURIComponent(otrovoto);
	parametro+= "&adhiereO=" + encodeURIComponent(adhiereO);
	
	return [valido,parametro];
}




function leerVoces() {

	var lasVoces = document.getElementById('lasVoces');
	var divs = lasVoces.getElementsByTagName('div');
	
	// Almacenar los IDs en un array
	var ids = Array.from(divs).map(function(div) {
		return div.id;
	});
	
	// Unir los IDs con " - " y mostrar en formato texto
	var textoIds = ids.join(" - ");
	
	return textoIds;
}




