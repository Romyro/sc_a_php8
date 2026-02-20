// JavaScript Document
function menu(){	
	var menu = "";
	menu+= '<ul>';
	menu+= '<li><a href="#" onclick="fTribunal(\'SC\'); return false;">Suprema Corte</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'CCI\'); return false;">C&aacute;m. Civiles</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'LAB\'); return false;">C&aacute;m. Laborales</a></li>';	
	menu+= '<li><a href="#" onclick="fTribunal(\'CCR\'); return false;">C&aacute;m. del Criminal</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'CAC\'); return false;">C&aacute;m. de Apela. Criminal</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'TPM\'); return false;">Trib. Penales de Menores</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'JCO\'); return false;">Juz. en lo Correccional</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'JCI\'); return false;">Jdos. en lo Civil</a></li>';
	menu+= '<li><a href="#" onclick="fTribunal(\'JQU\'); return false;">Jdos. de Concursos</a></li>';
	menu+= '</ul>';
	
	document.getElementById('menu').innerHTML = menu;					
}

