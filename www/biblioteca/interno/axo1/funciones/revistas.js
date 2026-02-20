
//var Editores = ["Abeledo","ElDerecho","Errepar","LaLey","Infojus","Rubinzal"];
var Abeledo = ["REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL"];
var ElDerecho = ["TRABAJO Y SEGURIDAD SOCIAL"];
var Errepar = ["COLECCION TEMAS DE DERECHO LABORAL","COMPENDIO JURIDICO","COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL","CONSULTOR TRIBUTARIO","DOCTRINA LABORAL Y PREVISIONAL","LIQUIDACION DE SUELDOS", "COMPENDIO JURIDICO TEMAS DE DERECHO PROCESAL"];
//var LaLey = ["REVISTA DERECHO DEL TRABAJO","CONVENIOS COLECTIVOS DE TRABAJO"];
var LaLey = ["IMPUESTOS. TRIBUTARIO. LABORAL. SEGURIDAD SOCIAL","REVISTA DEL CODIGO CIVIL Y COMERCIAL","REVISTA DERECHO DEL TRABAJO"];
var Infojus = ["INFOJUS - DERECHO DEL TRABAJO"];
var Rubinzal = ["REVISTA DE DERECHO LABORAL","REVISTA DE DERECHO LABORAL - ACTUALIDAD"];
var Dike = ["LA REVISTA DEL FORO DE CUYO"];
var Fallos =["JURISPRUDENCIA DE MENDOZA"];

var T = ["REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL","TRABAJO Y SEGURIDAD SOCIAL", "COLECCION TEMAS DE DERECHO LABORAL","","COMPENDIO JURIDICO","COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL","CONSULTOR TRIBUTARIO", "DOCTRINA LABORAL Y PREVISIONAL", "LIQUIDACION DE SUELDOS", "IMPUESTOS. TRIBUTARIO. LABORAL. SEGURIDAD SOCIAL", "REVISTA DEL CODIGO CIVIL Y COMERCIAL" , "REVISTA DERECHO DEL TRABAJO","INFOJUS - DERECHO DEL TRABAJO", "REVISTA DE DERECHO LABORAL","LA REVISTA DEL FORO DE CUYO","JURISPRUDENCIA DE MENDOZA","COMPENDIO JURIDICO TEMAS DE DERECHO PROCESAL"];

var Vigentes = ["COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL","COMPENDIO JURIDICO TEMAS DE DERECHO PROCESAL","DOCTRINA LABORAL Y PREVISIONAL","JURISPRUDENCIA DE MENDOZA", "LA REVISTA DEL FORO DE CUYO", "LIQUIDACION DE SUELDOS","REVISTA DE DERECHO LABORAL","REVISTA DE DERECHO LABORAL - ACTUALIDAD","REVISTA DERECHO DEL TRABAJO", "REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL","TRABAJO Y SEGURIDAD SOCIAL"];

var Disconti = ["COLECCION TEMAS DE DERECHO LABORAL","COMPENDIO JURIDICO","CONSULTOR TRIBUTARIO","IMPUESTOS. TRIBUTARIO. LABORAL. SEGURIDAD SOCIAL","INFOJUS - DERECHO DEL TRABAJO", "REVISTA DEL CODIGO CIVIL Y COMERCIAL"]

function buscaR(editor){ //alert(editor);
	borraHijos($('sonColecciones'));
	$('titRev').innerHTML = "";
	var V = [];
	var idR="";
	var editorial="";
	switch(editor){
		case "9": V = Abeledo.concat(ElDerecho,Errepar,LaLey,Infojus,Rubinzal,Dike,Fallos);	break;
		case "0": V = Vigentes; break;
		case "1": V = Abeledo; break;
		case "2": V = ElDerecho; break;
		case "3": V = Errepar; break;
		case "4": V = Infojus; break;
		case "5": V = LaLey; break;
		case "6": V = Rubinzal; break;		
		case "7": V = Dike; break;
		case "8": V = Fallos; break;
		case "10": V = Disconti; break;
	}//switch
	V.sort(); 
	for(i=0;i<V.length;i++){
		var li = document.createElement("LI");
		var t = V[i];
		switch(t){
			case "REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL": idR=1; editorial="Abeledo Perrot"; break;
			case "TRABAJO Y SEGURIDAD SOCIAL": idR=2; editorial="El Derecho"; break;
			case "COLECCION TEMAS DE DERECHO LABORAL": idR=3; editorial="ERREPAR"; 
				li.className = 'disconti'; break;
			case "COMPENDIO JURIDICO": idR=5; editorial="ERREPAR";  
				li.className = 'disconti'; break;
			case "COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL": idR=6; editorial="ERREPAR"; break;
			case "COMPENDIO JURIDICO TEMAS DE DERECHO PROCESAL": idR=21; editorial="ERREPAR"; break;
			case "CONSULTOR TRIBUTARIO": idR=7; editorial="ERREPAR";  
				li.className = 'disconti'; break;
			case "DOCTRINA LABORAL Y PREVISIONAL": idR=8; editorial="ERREPAR"; break;
			case "LIQUIDACION DE SUELDOS": idR=9; editorial="ERREPAR"; break;
			case "REVISTA DERECHO DEL TRABAJO": idR=10; editorial="La Ley"; break;
			case "REVISTA DEL CODIGO CIVIL Y COMERCIAL": idR=18; editorial="La Ley"; 
				li.className = 'disconti'; break;
			case "IMPUESTOS. TRIBUTARIO. LABORAL. SEGURIDAD SOCIAL": idR=19; editorial="La Ley";  
				li.className = 'disconti'; break;
			case "INFOJUS - DERECHO DEL TRABAJO": idR=11;
				editorial = "Ministerio de Justicia y Derechos Humanos"; 
				li.className = 'disconti'; break;
			//case "INFOJUS - DERECHO LABORAL": idR=12; break;
			//case "INFOJUS - REVISTA DERECHO DEL TRABAJO": idR=13; break;
			case "REVISTA DE DERECHO LABORAL": idR=14; editorial="Rubinzal - Culzoni"; break;
			case "REVISTA DE DERECHO LABORAL - ACTUALIDAD": idR=22; editorial="Rubinzal - Culzoni"; break;			
			case "CONVENIOS COLECTIVOS DE TRABAJO": idR=15; editorial="La Ley"; break;
			case "LA REVISTA DEL FORO DE CUYO": idR=16; editorial="Ediciones Dike"; break;
			case "JURISPRUDENCIA DE MENDOZA": idR=17; editorial="Fallos Judiciales"; break;
		}
		var funcion = 'onClick="cardex('+ idR + ',\'' + t + '\',\'' + editorial + '\')" ';
		var enlace = '<a ' + funcion;
		if(li.className=='disconti'){enlace+= 'title="Discontinuada"'; }
		enlace+= '>' + t ;
		if(li.className=='disconti'){enlace+= '<br><label>Discontinuada</label>'; }
		enlace+= '</a>';
		
		
		li.innerHTML = enlace;
		$('sonColecciones').appendChild(li);				
	}//for
}

function veColeccion(idR,t,editorial){	
	//var funcion = 'onClick="cardex('+ idR + ',\'' + t + '\',\'' + editorial + '\')" ';
	//var enlace = '<a ' + funcion + '>Ver cardex</a>';
	//$('titRev').innerHTML = t + ' - ' + editorial + '  <br><span id="cbia"> ' + enlace + '</span>';
	var parametros = "funcion=veColeccion";
	parametros+= "&idR=" + idR;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText; 
			resp = resp.trim();  
			$('menuD').style.display = "block";
			$('esListado').innerHTML = resp;
			$('flotaIzq').style.display = "none";
			$('flotaDer').style.display = "none";
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
}
				

function cardex(idR,t,editorial){ //lert(editorial); return;	
	borraHijos($('esListado'));
	$('flotaIzq').style.display = "block";
	$('flotaDer').style.display = "block";
	var funcion = 'onClick="veColeccion('+ idR + ',\'' + t + '\',\'' + editorial + '\')" ';
	var enlace = '<a ' + funcion + '>Ver listado</a>';
	$('titRev').innerHTML = t + ' - ' + editorial + '  <br>' + enlace;
	var parametros = "funcion=cardex";
	parametros+= "&idR=" + idR;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText; 
			resp = resp.trim();   
			$('menuD').style.display = "none";
			var re = resp.split("##");
			$('esRev').innerHTML = re[0];
			var r = re[1].split("@@");	
			
			for(i=0;i<r.length;i++){
				var e = r[i].split("|");
				var id = e[0]; //alert(id); return;
				var tomo = e[1]; //alert(tomo); return;
				$(id).innerHTML = tomo;
			}//for
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
}
function verI(inv){
	alert(inv); return;
}

/*
function crearTablas(idR){
	borraHijos($('esRev'));
	var d = new Date();
	var afin = d.getFullYear(); //alert(afin);	
	var aini = 2010;
	if(idR==14){var aini = 2000; }
	var columnas = afin - aini + 2; //alert(columnas);
	var Aaa = [aini];
	var aaa = aini;
	for (i=0;i<columnas-2;i++){aaa++; Aaa.push(aaa); }			
	var table = document.createElement("TABLE");
	table.className = "full";
	var tbody = document.createElement("TBODY");
	if(idR==1){var filas = 3; } 
	if(idR==2){var filas = 2; } 
	//if(idR==3 || idR==14){var filas = 5; } 
	if(idR==3){var filas=5; } 
	if(idR==14){var filas=4; }
	if(idR==5 || idR==6 || idR==7 || idR==8 || idR==9){var filas = Meses.length + 1; }
	if(idR==10){var filas = Meses.length + 2; }
	for(i=0;i<filas;i++){
		var tr = document.createElement("TR");
		for(j=0;j<columnas;j++){
			if(i==0){//Encabezado
				var th = document.createElement('TH');
				th.scope="col";
				if(j==0){th.innerHTML = " ";}
				else{
					th.innerHTML = aini;
					aini++;
				}
				tr.appendChild(th);		
			}else{//(i==0)// alert(i + " " +j); return;				
				if(j==0){
					var th = document.createElement('TH');
					th.scope="row";
					th.className = "sub"; 
					if(idR==5 || idR==6 || idR==7 || idR==8 || idR==9 || idR==15){
						th.innerHTML = Meses[i-1];	} 
					if(idR==1 || idR==2){th.innerHTML = "Tomo";} 
					//if(idR==3 || idR==14){th.innerHTML = "Trimestre " +  i.toString();} 
					if(idR==3){th.innerHTML = "Trimestre " +  i.toString();} 
					if(idR==14){th.innerHTML = " " +  i.toString();} 							
					if(idR==10){if(i<(Meses.length + 1)){	th.innerHTML = Meses[i-1]; }}					
					tr.appendChild(th);	
				}else{//(j==0)				
					var td = document.createElement('TD');
					var subi	
					if(i<10){subi = "0" + i.toString(); }
					else{subi = i.toString() }									
					var ids = Aaa[j-1] + subi; 
					td.id = ids;			
					tr.appendChild(td);	
				}//(j==0)					
			}//(i==0)			
		}//(j==0;j<columnas;j++)	
		tbody.appendChild(tr);	
	}//(i=0;i<filas;i++)	
	
	table.appendChild(tbody);
	$('esRev').appendChild(table);
	return;
}
*/