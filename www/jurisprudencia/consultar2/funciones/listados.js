// JavaScript Document
var vMaterias = new Array();
vMaterias = ["ADMINISTRATIVO","AMBIENTAL","CIVIL","COMERCIAL","CONSTITUCIONAL","DE LA SEGURIDAD SOCIAL","DEL TRABAJO","MINERO","PENAL","PROCESAL ADMINISTRATIVO","PROCESAL AMBIENTAL","PROCESAL CIVIL","PROCESAL COMERCIAL","PROCESAL CONSTITUCIONAL","PROCESAL LABORAL","PROCESAL MINERO","PROCESAL PENAL","PROCESAL TRIBUTARIO","TRIBUTARIO"];
//TRIBUNALES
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
var vgc= new Array(); //gejuas civiles
vgc=["1_1","2_1","3_1","4_1"];

var vjq= new Array();//concursales
vjq= ["1_1","2_1","3_1","1_2"];
var vjt= new Array();//tributarios
vjt= ["0_1","1_1","2_1","3_1","4_1","5_1","6_1"];
//NORMATIVAS
vNormas = new Array();
vNormas = ["ACO_Acordada_0",
		   "CIR_Circular_0",
		   "CAD_Código Aduanero_22415",
		   "CAL_Código Alimentario_18284",
		   "CCC_Código Civil y Comercial_26994",
		   "CCI_Código Civil_340",
		   "CCO_Código de Comercio_2637",
		   "CFA_Código de Faltas_3365",
		   "CJM_Código de Justicia Militar_14029",
		   "CMI_Código de Minería_1919",
		   "CEL_Código Electoral_19945",
		   "CFP_Código Fiscal_1284",
		   "CPE_Código Penal_11179",
		   "CPA_Código Procesal Administrativo_3918",
		   "CPC_Código Procesal Civil_2269",
		   "CPL_Código Procesal Laboral_2144",
		   "CPP_Código Procesal Penal_7007",
		   "CONM_Constitución de Mendoza_0",
		   "CON_Constitución Nacional_0",
		   "CCT_Convenio Colectivo de Trabajo_0",
		   "DLE_Decreto Ley_0",
		   "DEC_Decreto Nacional_0",
		   "DECM_Decreto Provincia de Mendoza_0",
		   "LEY_Ley_0",
		   "LAR_Ley Arancelaria_3641",
		   "LEA_Ley de Aguas_1",
		   "LCQ_Ley de Concursos y Quiebras_24522",
		   "LCT_Ley de Contrato de Trabajo_20744",
		   "LPA_Ley de Procedimiento Administrativo_3909",
		   "LSO_Ley de Sociedades Comerciales_19550",
		   "LOT_Ley Orgánica de Tribunales_552",
		   "ORD_Ordenanza_0",
		   "RES_Resolución_0"
		   ];

function listNormas(){
	var s = $("norma");
	var long = vNormas.length; 
	for(i=0;i<long;i++){
		var n = vNormas[i]; //alert(n); 
		var vn = n.split("_");
		var sigla = vn[0];// alert(sigla);
		var nombre = vn[1]; //alert(nombre);
		var arts = vn[2];	//alert(arts);
		var option = document.createElement("option"); 
		option.text = nombre;
		option.value = n;
		try{s.add(option,s.options[null]); }// for IE earlier than version 8
		catch(e){s.add(option,null); }
	}	
}
	  
function listMaterias(){
	var s = $("materia");
	var mat = vMaterias.sort(); //mat: materias ordenadas alfabeticamente
	var long_m = mat.length;
	for(i=0;i<long_m;i++){
		var m = "DERECHO " + mat[i];
		var option = document.createElement("option");    
		option.text = m;
		option.value = m;
		try{s.add(option,s.options[null]); }// for IE earlier than version 8
		catch(e){s.add(option,null); }
	}
}	


function listTribunales(f){ //alert(f); //return;
	var s = $("tribunal");
	eliminOpciones(s,f); //Borra si hay tribunales previamente cargados
	var tipo = "";
	var tri = "";
	if(f!="SC"){
		$("dTri").style.display = "block";
		switch(f){				
			case "CCI": tipo=" Cámara en lo Civil"; tri=vcc; 
				$("esFuero").innerHTML = "C&Aacute;MARAS EN LO CIVIL, COMERCIAL Y MINAS"; break;
			case "CCR": tipo=" Cámara en lo Criminal"; tri=vcr;  
				$("esFuero").innerHTML = "C&Aacute;MARAS EN LO CRIMINAL"; break;
			case "CAF": tipo=" Cámara de Apelación de Familia"; tri=vcf;
				$("esFuero").innerHTML = "C&Aacute;MARA DE APELACI&Oacute;N DE FAMILIA"; break;
			case "CAC": tipo=" Cámara de Apelaciones en lo Criminal"; tri=vca;  
				$("esFuero").innerHTML = "C&Aacute;MARA DE APELACI&Oacute;N EN LO CIMINAL"; break;
			case "TPM": tipo=" Tribunal Penal de Menores"; tri=vcm;  
				$("esFuero").innerHTML = "TRIBUNALES PENALES DE MENORES"; break;
			case "LAB": tipo=" Cámara Laboral"; tri=vct;  
				$("esFuero").innerHTML = "C&Aacute;MARAS LABORALES"; break;
			case "JCO": tipo=" Juzgado Correccional"; tri=vco; 
				$("esFuero").innerHTML = "JUZGADOS EN LO CORRECCIONAL";  break;
			case "JCI": tipo=" Juzgado en lo Civil"; tri=vjc; 
				$("esFuero").innerHTML = "JUZGADO EN LO CIVIL";  break;
			case "GCI": tipo=" GeJuAs"; tri=vgc; 
				$("esFuero").innerHTML = "TRIBUNAL DE GESTION ASOCIADA";  break;
			case "JQU": tipo=" Juzgado de Procesos Concursales"; tri=vjq;  
				$("esFuero").innerHTML = "JUZGADOS EN LO CONCURSAL"; break;			
			case "TTR": tipo=" Tribunal Tributario"; tri=vjt;  
				$("esFuero").innerHTML = "TRIBUNALES TRIBUTARIOS"; break;
			case "SIMPLE": $("esFuero").innerHTML = "B&Uacute;SQUEDA SIMPLE"; break;
		}
		
		var long_t = tri.length;
		for(i=0;i<long_t;i++){
			var t = tri[i];
			var tr = t.split("_");
			var num = tr[0]; //numero de tribunal
			
			var cir = tr[1]; //cicunscripción;		
			var option = document.createElement("option"); 
			if(f=="cm"){option.text = tipo + " - "; }
			else{
				if(num==0){option.text = "Gestion Asociada Tributaria - " ; }
				else{option.text = num + "°" + tipo + " - "; }
			}
			option.text+=  cir + "°" + " Circunscripción" ;
			option.value = t;
			try{s.add(option,s.options[null]); }// for IE earlier than version 8
			catch(e){s.add(option,null); }
		}
	}else{
		if(f=="SC"){
			$("dTri").style.display = "none"; 
			$("esFuero").innerHTML = "SUPREMA CORTE DE JUSTICIA"; 
		}
	}
}

function eliminOpciones(s,f){
	var long = s.length;
	for(i=1;i<long;i++){s.remove(s.length - 1);	}
}