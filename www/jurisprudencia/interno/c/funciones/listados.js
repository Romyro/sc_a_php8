// JavaScript Document
function fTribunal(inst){
	$('esFallo').innerHTML = "";
	$('esFallo').style.display = "none";
	visible(SonDatos,'0');
	$('sonDatos').style.display = "block";
	$('sonSumarios').innerHTML = '';
	visible(Inicial,'1');
	limpiaSonDatosS();
	$('sonDatosS').style.display = "none";
	if($('expediente')){$('expediente').disabled = false; }
	var sI = '<select id="sTribunal" name="sTribunal" onchange="saltaAceptar()"><option value="0">Seleccionar</option>';
	var sF = '</select>'	
	var op = '';
	
	if(inst=="SC"){
		document.getElementById('tabla').innerHTML = "sc";
		document.getElementById('nInstancia').innerHTML = "Sala:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de Corte";
		op = '<option value="SC1@@1@@sc">Suprema Corte de Justicia Sala 1 - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="SC2@@1@@sc">Suprema Corte de Justicia Sala 2 - Primera Circunscripci&oacute;n</option>';
		var sTipo = '<select id="sTipo" name="sTipo">';
		sTipo += '<option value="0" selected="selected">Seleccionar</option>';
		sTipo+= '<option value="S">Sentencia</option>';
		sTipo+= '<option value="A">Auto</option>';
		sTipo+= '<option value="P">Plenario</option>';
		sTipo+= '<option value="CP">Corte en Pleno</option>';
		sTipo+= '</select>';
		
	}else{		
		if(inst!="JCI" && inst!="JQU"){document.getElementById('tabla').innerHTML = "cc";}
		else{document.getElementById('tabla').innerHTML = "jc";}
		var sTipo = '<select id="sTipo" name="Tipo">';
		sTipo += '<option value="0" selected="selected">Seleccionar</option>';
		sTipo+= '<option value="S">Sentencia</option>';
		sTipo+= '<option value="A">Auto</option>';
		sTipo+= '</select>';
	}
	
	if(inst=="CCI"){		
		document.getElementById('nInstancia').innerHTML = "Tribunal:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de C&aacute;maras en lo Civil";
		op = '<option value="CC1@@1@@cc">Primera C&aacute;mara Civil - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CC2@@1@@cc">Segunda C&aacute;mara Civil - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CC3@@1@@cc">Tercera C&aacute;mara Civil - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CC4@@1@@cc">Cuarta C&aacute;mara Civil - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CC5@@1@@cc">Quinta C&aacute;mara Civil - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CC1@@2@@cc">Primera Camara Civil - Segunda Circunscripci&oacute;n</option>';
		op+= '<option value="CC2@@2@@cc">Segunda Camara Civil - Segunda Circunscripci&oacute;n</option>';		
	}
		
	if(inst=="LAB"){
		document.getElementById('nInstancia').innerHTML = "Tribunal:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de C&aacute;maras en lo Laboral";
		op = '<option value="CT1@@1@@cc">Primera C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT2@@1@@cc">Segunda C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT3@@1@@cc">Tercera C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT4@@1@@cc">Cuarta C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT5@@1@@cc">Quinta C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT6@@1@@cc">Sexta C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT7@@1@@cc">S&eacute;ptima C&aacute;mara Laboral - Primera Circunscripci&oacute;n</option>';
		op+= '<option value="CT1@@2@@cc">Primera Camara del Trabajo - Segunda Circunscripci&oacute;n</option>';
		op+= '<option value="CT2@@2@@jc">Segunda Camara del Trabajo - Segunda Circunscripci&oacute;n</option>';
		op+= '<option value="CT1@@3@@cc">Primera Camara del Trabajo - Tercera Circunscripci&oacute;n</option>';
		op+= '<option value="CT2@@3@@cc">Segunda Camara del Trabajo - Tercera Circunscripci&oacute;n</option>';
		op+= '<option value="CT1@@4@@cc">Primera Camara del Trabajo - Cuarta Circunscripci&oacute;n</option>';
	}
	
	if(inst=="CCR"){
		document.getElementById('nInstancia').innerHTML = "Tribunal:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de C&aacute;maras en lo Criminal";
		op = '<option value="CR1@@1@@cc">Primera Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR2@@1@@cc">Segunda Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR3@@1@@cc">Tercera Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR4@@1@@cc">Cuarta Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR5@@1@@cc">Quinta Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR6@@1@@cc">Sexta Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR7@@1@@cc">Séptima Cámara del Crimen - Primera Circunscripción</option>';
		op+= '<option value="CR1@@2@@cc">Primera Cámara del Crimen - Segunda Circunscripción</option>';
		op+= '<option value="CR2@@2@@cc">Segunda Cámara del Crimen - Segunda Circunscripción</option>';
		op+= '<option value="CR3@@3@@cc">Primera Cámara del Crimen - Tercera Circunscripción</option>';		
	}
	
	if(inst=="CAC"){
		document.getElementById('nInstancia').innerHTML = "Tribunal:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de C&aacute;maras de Apelaciones en lo Criminal";
		op = '<option value="CA1@@1@@cc">Cámara de Apelaciones en lo Criminal - Primera Circunscripción</option>';
	}
	
	if(inst=="TPM"){
		document.getElementById('nInstancia').innerHTML = "Tribunal:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de Tribunales Penales de Menores";
		op = '<option value="CM1@@1@@cc">Tribunal Penal de Menores - Primera Circunscripción</option>';
		op+= '<option value="CM1@@2@@cc">Tribunal Penal de Menores - Segunda Circunscripción</option>';
		op+= '<option value="CM1@@4@@cc">Tribunal Penal de Menores - Cuarta Circunscripción</option>';
	}
	
	if(inst=="JCO"){
		document.getElementById('nInstancia').innerHTML = "Juzgado:"
		document.getElementById('arriba').innerHTML = "&nbsp;&nbsp;Jurisprudencia de Juzgados en lo Correccional";
		op = '<option value="CO1@@1@@cc">Primer Juzgado Correccional - Primera Circunscripción</option>';
		op+= '<option value="CO2@@1@@cc">Segundo Juzgado Correccional - Primera Circunscripción</option>';
		op+= '<option value="CO3@@1@@cc">Tercer Juzgado Correccional - Primera Circunscripción</option>';
		op+= '<option value="CO4@@1@@cc">Cuarto Juzgado Correccional - Primera Circunscripción</option>';
		op+= '<option value="CO5@@1@@cc">Quinto Juzgado Correccional - Primera Circunscripción</option>';
	}
	var sT = sI + op + sF;
	document.getElementById('dTribunal').innerHTML = sT;
	document.getElementById('dsTipo').innerHTML = sTipo;
    sonDatosBotones('aceptar',inst);
	//if($('sTribunal')){$('sTribunal').disabled = "false"; }
	$('lanzador').focus();
}

function fNormas(){
	var m = '<select id="sNorma" name="sNorma" onchange="cbiaNorma()"">';
	m+= '<option value="0">Seleccionar...</option>';
	m+= '<option value="ACO@@Acordada@@0">Acordada</option>';
	m+= '<option value="CIR@@Circular@@0">Circular</option>';
	m+= '<option value="CAD@@Código Aduanero@@22415">Código Aduanero - Ley Nº 22415</option>';
	m+= '<option value="CAL@@Código Alimentario@@18284">Código Alimentario - Ley Nº 18284</option>';
	m+= '<option value="CCI@@Código Civil@@340">Código Civil - Ley Nº 340</option>';
	m+= '<option value="CCO@@Código de Comercio@@2637">Código de Comercio - Ley Nº 2637</option>';
	m+= '<option value="CFA@@Código de Faltas@@3365">Código de Faltas - Ley Nº 3365</option>';
	m+= '<option value="CJM@@Código de Justicia Militar@@14029">Código de Justicia Militar - Ley Nº 14029</option>';
	m+= '<option value="CMI@@Código de Minería@@1919">Código de Minería - Ley Nº 1919</option>';
	m+= '<option value="CEL@@Código Electoral@@19945">Código Electoral - Ley Nº 19945</option>';
	m+= '<option value="CFP@@Código Fiscal@@1284">Código Fiscal - Ley Nº 1284</option>';
	m+= '<option value="CPE@@Código Penal@@11179">Código Penal - Ley Nº 11179</option>';
	m+= '<option value="CPA@@Código Procesal Administrativo@@3918">Código Procesal Administrativo - Ley Nº 3918</option>';
	m+= '<option value="CPC@@Código Procesal Civil@@2269">Código Procesal Civil - Ley Nº 2269</option>';
	m+= '<option value="CPL@@Código Procesal Laboral@@2144">Código Procesal Laboral - Ley Nº 2144</option>';
	m+= '<option value="CPP@@Código Procesal Penal@@7007">Código Procesal Penal - Ley Nº 7007</option>';
	m+= '<option value="CONM@@Constitución de Mendoza@@0">Constitución de Mendoza</option>';
	m+= '<option value="CON@@Constitución Nacional@@0">Constitución Nacional</option>';
	m+= '<option value="CCT@@Convenio Colectivo de Trabajo@@0">Convenio Colectivo de Trabajo</option>';
	m+= '<option value="DLE@@Decreto Ley@@0">Decreto Ley</option>';
	m+= '<option value="DEC@@Decreto Nacional@@0">Decreto Nacional</option>';
	m+= '<option value="DECM@@Decreto Provincia de Mendoza@@0">Decreto Provincia de Mendoza</option>';
	m+= '<option value="LEY@@Ley@@0">Ley</option>';
	m+= '<option value="LAR@@Ley Arancelaria@@3641">Ley Arancelaria - Ley Nº 3641</option>';
	m+= '<option value="LEA@@Ley de Aguas@@1">Ley de Aguas - Ley Nº 1</option>';
	m+= '<option value="LCQ@@Ley de Concursos y Quiebras@@24522">Ley de Concursos y Quiebras - Ley Nº 24522</option>';
	m+= '<option value="LCT@@Ley de Contrato de Trabajo@@20744">Ley de Contrato de Trabajo - Ley Nº 20744</option>';
	m+= '<option value="LPA@@Ley de Procedimiento Administrativo@@3909">Ley de Procedimiento Administrativo - Ley Nº 3909</option>';
	m+= '<option value="LSO@@Ley de Sociedades Comerciales@@19550">Ley de Sociedades Comerciales - Ley Nº 19550</option>';
	m+= '<option value="LOT@@Ley Orgánica de Tribunales@@552">Ley Orgánica de Tribunales - Ley Nº 552</option>';
	m+= '<option value="ORD@@Ordenanza@@0">Ordenanza</option><option value="RES@@Resolución@@0">Resolución</option>';
	m+= '</select>';
	$('listNormas').innerHTML = m;
	return;
}

function cbiaNorma(){
	$('numero').value="";
	$('numero').disabled = true;
	$('articulo').value="";
	var normat = $('sNorma').value;	//alert(normat);
	if(normat!="0"){
		var nor = normat.split("@@");
		var norma = nor[0];
		var descripcion = nor[1];
		var num = nor[2];		
		if(num=="0"){
			if(norma!="CON" && norma!="CONM"){
				$('numero').disabled = false;
				$('numero').focus();				
			}else{
				$('numero').value = "";
				$('articulo').focus();	
			}
		}else{
			$('numero').value = num;
			$('articulo').focus();
		}			
	}//(normat!="0")
}


function materias(){	
	var mat = '<select onchange="cbiaMat()" id="materia" name="materia">';	
	mat+= '<option value="0">Seleccionar...</option>';
	mat+= '<option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>';	
	mat+= '<option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>';
	mat+= '<option value="DERECHO CIVIL">DERECHO CIVIL</option>';
	mat+= '<option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>';
	mat+= '<option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>';
	mat+= '<option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>';
	mat+= '<option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>';
	mat+= '<option value="DERECHO MINERO">DERECHO MINERO</option>';
	mat+= '<option value="DERECHO PENAL">DERECHO PENAL</option>';
	mat+= '<option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>';
	mat+= '<option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>';
	mat+= '<option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>';
	mat+= '<option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>';
	mat+= '<option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>';
	mat+= '<option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option>';
	mat+= '<option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>';
	mat+= '<option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>';
	mat+= '<option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>';
	mat+= '<option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>';
	mat+= '<option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>';
	mat+= '</select>';	
	$('dMateria').innerHTML = mat; 
	return;
}

function cbiaMat(){$('tes').focus(); }