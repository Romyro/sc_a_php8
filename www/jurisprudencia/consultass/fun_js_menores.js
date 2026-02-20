// JavaScript Document
//---------------------------------------------------------------------------------------------------
//Función: //---------------------------------------------------------------------------------------------------
function ReemplazarEspacios_libre(form)
{
  cadena = form.libre.value;
  indice_dosespacio = cadena.indexOf("  ");
  //alert("indice_dosespacios: " + indice_dosespacio);  
  while(indice_dosespacio >= 0)
  {	 var nueva_cadena;
     cadena = cadena.replace("  ", " ");
     //alert("cadena dentro del while: " + cadena);
	 indice_dosespacio = cadena.indexOf("  ");
   }//end while(indice_dosepacio >= 0)
  
  indice_inicio = cadena.indexOf(" ");
  if(indice_inicio == 0){cadena = cadena.replace(" ", "")};
  longitud = cadena.length;
  indice_final = cadena.lastIndexOf(" ");
  cadena_temporal = "";
  if(cadena.charAt(longitud - 1) == " ")
  {
   i = 0; 
   while(i < longitud-1)
   { 
     cadena_temporal = cadena_temporal + cadena.charAt(i);
     i = i+1;
   }//end while(indice_final == longitud - 1)
   cadena = cadena_temporal;
  }//end if(cadena.charAt(longitud - 1) == " ")
//alert("cadena_temporal: " + cadena_temporal);
//alert("cadena: " + cadena);
//alert("indice_inicio: " + indice_inicio);
//alert("longitud: " + longitud);
//alert("indice_final: " + indice_final);
form.libre.value = cadena;
return;
}   


/*function ReemplazarEspacios_preopinante(form)
{
  cadena = form.preopinante.value;
  indice_dosespacio = cadena.indexOf("  ");
  //alert("indice_dosespacios: " + indice_dosespacio);  
  while(indice_dosespacio >= 0)
  {	 var nueva_cadena;
     cadena = cadena.replace("  ", " ");
     //alert("cadena dentro del while: " + cadena);
	 indice_dosespacio = cadena.indexOf("  ");
   }//end while(indice_dosepacio >= 0)
  
  indice_inicio = cadena.indexOf(" ");
  if(indice_inicio == 0){cadena = cadena.replace(" ", "")};
  longitud = cadena.length;
  indice_final = cadena.lastIndexOf(" ");
  cadena_temporal = "";
  if(cadena.charAt(longitud - 1) == " ")
  {
   i = 0; 
   while(i < longitud-1)
   { 
     cadena_temporal = cadena_temporal + cadena.charAt(i);
     i = i+1;
   }//end while(indice_final == longitud - 1)
   cadena = cadena_temporal;
  }//end if(cadena.charAt(longitud - 1) == " ")
//alert("cadena_temporal: " + cadena_temporal);
//alert("cadena: " + cadena);
//alert("indice_inicio: " + indice_inicio);
//alert("longitud: " + longitud);
//alert("indice_final: " + indice_final);
form.preopinante.value = cadena;
return;
} 
*/

function BorrarTodo(form)
{
	form.libre.value = "";
	form.libre.focus();
	form.tesauro.value = "";
	form.numero.value = "";
	form.circ.options[0].selected = true;
	form.tribunal.options[0].selected = true;
	form.h_circunscripcion.value = "";
	form.h_tribunal.value = "";
	form.caratula.value = "";
	form.preopinante.value = "";
	form.h_CotaTemporal.value = "";
	form.h_fecha01.value = "";
	form.h_fecha02.value = "";
	form.select_fecha.options[0].selected = true;
	form.fecha01.value = "dd/mm/aaaa";
	form.fecha01.disabled = true;
	form.fecha02.value = "dd/mm/aaaa";
	form.fecha02.disabled = true;
	form.libro.options[0].selected = true; 
	form.libronumero.value = ""; 
	form.fojas.value = "";
	form.normas.options[0].selected = true;
	form.h_normas.value = "";
	form.h_nombrenorma.value = "";
	form.h_ley_numero.value = "";
	form.h_articulo.value= "";
	form.ley_numero.value = "";
	form.ley_numero.disabled = true;
	form.articulo.value = "";
	form.articulo.disabled = true;	
}//end function BorrarTodo(form)


function BorrarTribunal(form)//formulario de Cámaras
{
	form.circ.options[0].selected = true;
	form.tribunal.options[0].selected = true;
	form.h_circunscripcion.value = "";
	form.h_tribunal.value = "";
	return;
}//end function


function BorrarAcotacionTemporal(form)
{
	form.select_fecha.options[0].selected = true;
	form.fecha01.value = "dd/mm/aaaa";
	form.fecha01.disabled = true;
	form.fecha02.value = "dd/mm/aaaa";
	form.fecha02.disabled = true;
	form.h_CotaTemporal.value = "";
	form.h_fecha01.value = "";
	form.h_fecha02.value = "";
}//end function

function BorrarNormativa(form)
{
	form.normas.options[0].selected = true;
	form.ley_numero.value = "";
	form.ley_numero.disabled = true;
	form.articulo.value = "";
	form.articulo.disabled = true;	
	form.h_normas.value = "";
	form.h_nombrenorma.value = ""; 
	form.h_ley_numero.value = "";
    form.h_articulo.value = "";
}//end function

function BorrarTesauro(form)
{
	form.tesauro.value = "";
	form.h_elegido.value = "";	
}//end function


function CargarDatos(form)//despues de haber cargado las palabras de thesauro
{
  if(form.h_elegido.value != "")
  {//alert("Entro");
  	form.tesauro.value = form.h_elegido.value;
	form.h_elegido.value = "";
  
    t = window.document.form.h_CotaTemporal.value; //t de tiempo
 	if(t==1 || t==3 || t==4)
	{
	  form.select_fecha.options[t].selected = true;
	  form.fecha01.disabled = false;		
	  form.fecha01.value = form.h_fecha01.value;
	  form.fecha02.value = "dd/mm/aaaa";
	  form.fecha02.disabled = true;	  
	  form.lanzador.disabled = false;
	}//endif(t==1 || t==3 || t==4)
	
	if(t==2)
	{
	  form.select_fecha.options[t].selected = true;
	  form.fecha01.disabled = false;		
	  form.fecha01.value = form.h_fecha01.value;	  
	  form.fecha02.disabled = false;
	  form.fecha02.value = form.h_fecha02.value;	
	  form.lanzador.disabled = false;
	  form.lanzador2.disabled = false;
	}//endif(t==2)
	
	if(t==0 || t=="")
	{
      //form.select_fecha.options[t].selected = true;
	  form.fecha01.disabled = true;		
	  form.fecha01.value = "dd/mm/aaaa";	  
	  form.fecha02.disabled = true;
	  form.fecha02.value = "dd/mm/aaaa";
	  form.lanzador.disabled = true;
	  form.lanzador2.disabled = true;	 		
	}//endif(t==0 || t=="")
	
	//DATOS DE UBICACION: LIBRO Y FOJAS
	if(form.h_libro.value == "LA")
	{
	  window.document.form.libro[1].selected = true;
	  window.document.form.libronumero.value = window.document.form.h_libronumero.value;
	  window.document.form.fojas.value = window.document.form.h_fojas.value;
	}//endif(form.h_libro.value == "LA")
	
	if(form.h_libro.value == "LS")
	{
	  window.document.form.libro[2].selected = true;
	  window.document.form.libronumero.value = window.document.form.h_libronumero.value;
	  window.document.form.fojas.value = window.document.form.h_fojas.value;
	}	
	
	if(form.h_libro.value == "00" || form.h_libro.value == "")
	{
	  window.document.form.libronumero.value = "";
	  window.document.form.libronumero.disabled = true;
	  window.document.form.fojas.disabled = "";
	  window.document.form.fojas.disabled = true;
	}
	
	//DATOS DE TRIBUNAL: CIRCUNSCRIPCION Y TRIBUNAL
	if(form.h_circunscripcion.value !="" && form.h_circunscripcion.value != 0)
    { var c;
      var tri;
      c = form.h_circunscripcion.value;
      tri = form.h_tribunal.value;
	  //alert(tri);
	  form.circ[c].selected = true;

    circuns = document.form.circ[document.form.circ.selectedIndex].value;
    materias = document.form.materia.value;
    //miro a ver si la circunscripcion está definida
    if (circuns != 0) 
    {
      //si estaba definido, entonces coloco las opciones de las camaras correspondientes.
	  //selecciono el array de camaras adecuado
	  mis_tribunales = eval("tribunal_" + materias + "_" + circuns);
	  //calculo el numero de tribunales
	  num_tribunales = mis_tribunales.length;
	  //marco el número de tribunales en el select
	  document.form.tribunal.length = num_tribunales;
	  //para cada tribunal del array, lo introduzco en el select
	  document.form.tribunal.disabled = false;
	  for(i=0;i<num_tribunales;i++)
	  {
        document.form.tribunal.options[i].value=mis_tribunales[i];
        document.form.tribunal.options[i].text=mis_tribunales[i];
	  }	
    }
    else
    {
      //si no había tribunal seleccionado, elimino los tribunales del select
	  document.form.tribunal.length = 1;
	  //coloco la palabra seleccionar en la única opción que he dejado
	  document.form.tribunal.options[0].value = "0";
      document.form.tribunal.options[0].text = "Seleccionar";
    }
     document.form.tribunal.options[tri].selected = true;     	
    }//endif(form.h_circunscripcion.value !="" && form.h_circunscripcion.value != 0)
	
	//DATOS DE REFERENCIAS NORMATIVAS: NORMATIVA, NUMERO Y ARTICULO
	i = form.h_normas.value;
	form.normas[i].selected = true;	
  }//endif(form.h_elegido.value != "")
  
}//end function



function Datos_Camaras(window)    //..........Datos que carga al iniciar el formulario
{ //alert("Entró");
  window.document.form.libre.focus();
  if(form.h_circunscripcion.value !="" && form.h_circunscripcion.value != 0)
  { var c;
    var tri;
    c = form.h_circunscripcion.value;
    tri = form.h_tribunal.value;
	if(tri ==""){tri = 0;}
	//alert("circunscripción: " + c);
	
	form.circ[c].selected = true;

    circuns = document.form.circ[document.form.circ.selectedIndex].value;
    materias = document.form.materia.value;
    //miro a ver si la circunscripcion está definida
    if (circuns != 0) 
    {
      //si estaba definido, entonces coloco las opciones de las camaras correspondientes.
	  //selecciono el array de camaras adecuado
	  mis_tribunales = eval("tribunal_" + materias + "_" + circuns);
	  //calculo el numero de tribunales
	  num_tribunales = mis_tribunales.length;
	  //marco el número de tribunales en el select
	  document.form.tribunal.length = num_tribunales;
	  //para cada tribunal del array, lo introduzco en el select
	  document.form.tribunal.disabled = false;
	  for(i=0;i<num_tribunales;i++)
	  {
        document.form.tribunal.options[i].value=mis_tribunales[i];
        document.form.tribunal.options[i].text=mis_tribunales[i];
	  }	
    }
    else
    {
      //si no había tribunal seleccionado, elimino los tribunales del select
	  document.form.tribunal.length = 1;
	  //coloco la palabra seleccionar en la única opción que he dejado
	  document.form.tribunal.options[0].value = "0";
      document.form.tribunal.options[0].text = "Seleccionar";
    }
     document.form.tribunal.options[tri].selected = true;     	
  }//endif(form.h_circunscripcion.value !="" && form.h_circunscripcion.value != 0)

  if(form.h_CotaTemporal.value==1 || form.h_CotaTemporal.value==3 || form.h_CotaTemporal.value==4)
  {form.fecha01.disabled = false;}//endif(form.h_CotaTemporal.value)
	
  t = window.document.form.h_CotaTemporal.value;
  if(t==1 || t==3 || t==4)
  {
	form.fecha01.disabled = false;		
	form.fecha01.value = form.h_fecha01.value;
	form.fecha02.value = "dd/mm/aaaa";
	form.fecha02.disabled = true;	  
	form.lanzador.disabled = false;
	form.select_fecha.options[t].selected = true;
  }//endif(t==1 || t==3 || t==4)
	
  if(t==2)
  {
	form.fecha01.disabled = false;		
	form.fecha01.value = form.h_fecha01.value;	  
	form.fecha02.disabled = false;
	form.fecha02.value = form.h_fecha02.value;	
	form.lanzador.disabled = false;
	form.lanzador2.disabled = false;
	form.select_fecha.options[t].selected = true;
  }//endif(t==2)
	
  if(t==0 || t=="")
  {
	form.fecha01.disabled = true;		
	form.fecha01.value = "dd/mm/aaaa";	  
	form.fecha02.disabled = true;
	form.fecha02.value = "dd/mm/aaaa";
	form.lanzador.disabled = true;
	form.lanzador2.disabled = true;	 		
  }//endif(t==0 || t=="")
  
  
  if(form.h_libro.value != "00" & form.h_libro.value != "")
  {
	form.libronumero.disabled = false;
	form.fojas.disabled = false;  
	
	if(form.h_libro.value == "LA")
	{
	  window.document.form.libro[1].selected = true;
	  window.document.form.libronumero.value = window.document.form.h_libronumero.value;
	  window.document.form.fojas.value = window.document.form.h_fojas.value;
	}//endif(form.h_libro.value == "LA")
	
	if(form.h_libro.value == "LS")
	{ //i = form.h_libro.value;
	  //alert(i);
	  window.document.form.libro[2].selected = true;
	  window.document.form.libronumero.value = window.document.form.h_libronumero.value;
	  window.document.form.fojas.value = window.document.form.h_fojas.value;
	}		 
  }//endif(form.h_libro.value != "00")
  
  if(form.h_libro.value == "00" || form.h_libro.value == "")
  {
	window.document.form.libronumero.value = "";
	window.document.form.libronumero.disabled = true;
	window.document.form.fojas.disabled = "";
	window.document.form.fojas.disabled = true;
  }
   


  if(form.h_normas.value != 0 & form.h_normas.value !="")
  {
	norma = form.h_normas.value;  
    form.ley_numero.disabled = false;
	form.articulo.disabled = false;
	form.ley_numero.value = form.h_ley_numero.value;
	form.articulo.value = form.h_articulo.value;
	form.normas.options[norma].selected = true;
  }//endif(form.h_normas.value != 0 & form.h_normas.value !="")

}//end function Datos_Camaras(window)

function VerTesauro(form)
{form.action = "tesauro.php";
 form.submit();
}	

function Normas_HabiDeshabi(form)
{
	var norma_elegida;
	var norma_nombre;
	form.h_normas.value = form.normas.options[form.normas.selectedIndex].value;
	form.h_nombrenorma.value = form.normas.options[form.normas.selectedIndex].text;
    norma_elegida = form.normas.options[form.normas.selectedIndex].text;
	//alert(norma_elegida;
	if(norma_elegida == "Acordada" || norma_elegida == "Circular" || norma_elegida == "Convenio Colectivo de Trabajo" || norma_elegida == "Ordenanza" || norma_elegida == "Resolución" || norma_elegida == "Decreto Nacional" || norma_elegida == "Decreto Provincial" || norma_elegida == "Ley")
	{
		form.ley_numero.disabled = false;
		form.articulo.disabled = false;
		form.ley_numero.value = "";
		form.articulo.value = "";
		form.ley_numero.focus();
	}//end if
	else
	{
		form.ley_numero.disabled = true;
		form.articulo.disabled = false;
		form.ley_numero.value = "";
		form.articulo.value = "";
		form.articulo.focus();
	}//end else
	
	if(norma_elegida == "" || norma_elegida =="Seleccionar")
	{
		form.ley_numero.value = "";
		form.articulo.value = "";
		form.ley_numero.disabled = true;
		form.articulo.disabled = true;		
	}//end if		
	return;

}//end function

//-----------------------------------------END FUNCTION ---------------------------------------------

function resultado_consulta(window)
{
  total_filas = window.document.form.h_resultado_sql.value;
  if(total_filas == 0)
  { alert("No se encontraron coincidencias");
	history.back();
    //document.form.submit();		
  }
}//end function


function validar_enviar_cc(form)
{//alert("Entro");
  if(form.libre.value == "" && form.tribunal.options[0].selected == true && form.tesauro.value == "" && form.circ.options[0].selected == true && form.numero.value == "" && form.caratula.value == "" && form.preopinante.value == "" && form.select_fecha.options[0].selected == true && form.normas.options[0].selected == true && form.libro.options[0].selected == true)
  {alert("Debe especificar algún criterio de búsqueda");
   form.libre.focus();
   return;     
  }//endif(form.libre.value == "" && ...)
	
  if(form.h_normas.value != 0 && form.h_normas.value != "")
  {//alert("Entro");
	  var NuevaLey;
	  var fuero;
	  var pagina;
	  LeyNumero = form.ley_numero.value;
	  NuevaLey = LeyNumero.replace(".", "");//replace(substring_a_buscar,nuevoStr) 	
	  form.ley_numero.value = NuevaLey;
	  Art = form.articulo.value;
	  NuevoArt = Art.replace(".","");
	  form.articulo.value = NuevoArt;	  
	  form.h_ley_numero.value = form.ley_numero.value;
	  form.h_articulo.value = form.articulo.value;    	  
	  fuero = form.h_materia.value;
	  //alert("fuero: " + fuero);	
	  pagina = fuero + "_mostrar02.php";
	  form.action = pagina;
	  //form.action = "cc_mostrar02.php";
	  
  }//endif(h_nombrenorma != "Seleccionar" && h_nombrenorma != "")
  document.form.submit();
}//end function


//-----------------------------------------END FUNCTION ---------------------------------------------


//---------------------------------------------------------------------------------------------------
//Función: Habilitar campos de Tribunal cuando se selecciona esta opción - Verificar Tribunal //---------------------------------------------------------------------------------------------------

/*
function verificar_t(form)
{
  var indice_t = form.circ.options[form.circ.selectedIndex].value;	
  if(form.chk_tribunal.checked == true)
  { 
    form.circ.selectedIndex = indice_t;
    form.circ.disabled = false;
	document.form.circ.focus();
	document.form.tribunal.disabled = false;
	
	
  }
  if(form.chk_tribunal.checked == false)
  {
    form.circ.disabled = true;
	document.form.circ.options[0].selected = true;
	//form.tribunal.value = "-";
	document.form.tribunal.options[0].selected = true;
	document.form.tribunal.disabled = true;
  }
  
return form;
}
*/

//-----------------------------------------END FUNCTION ---------------------------------------------
//---------------------------------------------------------------------------------------------------
//Función: Habilitar campos de la casilla seleccionada de sc //---------------------------------------------------------------------------------------------------
/*
function verificar_sc(form)
{
 if(form.chk_materia.checked == true)
 {form.materia.disabled = false;
  form.materia.focus();}  
 if(form.chk_materia.checked == false)
 {form.materia.disabled = true;
  form.materia.options[0].selected = true}

if(form.chk_libro.checked == true)
{form.libro.disabled = false;
 form.libro.focus();}
 if(form.chk_libro.checked == false)
 {form.libro.disabled = true;
  form.libro.options[0].selected = true;
  form.libronumero.value = "";
  form.fojas.value = "";}
 
}// end function
*/
//-----------------------------------------END FUNCTION ---------------------------------------------

//---------------------------------------------------------------------------------------------------
//Función: Habilitamos campos de la casilla seleccionada //---------------------------------------------------------------------------------------------------
/*
function verificar(form)
{
  if(form.chk_thesauro.checked == true)
  {form.tesauro.disabled = false;
   form.tesauro.focus();}
  if(form.chk_thesauro.checked == false)
  {form.tesauro.disabled = true;
   form.tesauro.value = "";}
  
  if(form.chk_libre.checked == true)
  {form.libre.disabled = false;
   form.libre.focus();}
  if(form.chk_libre.checked == false)
  {form.libre.disabled = true;
   form.libre.value = "";}
  
  if(form.chk_numero.checked == true)
  {form.numero.disabled = false;
   form.numero.focus();}
  if(form.chk_numero.checked == false)
  {form.numero.disabled = true;
   form.numero.value = "";}
  
  if(form.chk_caratula.checked == true)
  {form.caratula.disabled = false;
   form.caratula.focus()}
  if(form.chk_caratula.checked == false)
  {form.caratula.disabled = true;
   form.caratula.value = "";}
  
  if(form.chk_preopinante.checked == true)
  {form.preopinante.disabled = false;
   form.preopinante.focus();}
  if(form.chk_preopinante.checked == false)
  {form.preopinante.disabled = true;
   form.preopinante.value = "";}
  
  if(form.chk_fecha.checked == true)
  {form.select_fecha.disabled = false;
   form.select_fecha.focus();}
  if(form.chk_fecha.checked == false)
  {form.select_fecha.disabled = true;
   form.select_fecha.options[0].selected = true;
   form.fecha01.disabled = true;
   form.fecha01.value = "dd/mm/aaaa";
   form.fecha02.disabled = true;
   form.fecha02.value = "dd/mm/aaaa";}
  
return form;
}
*/


//-----------------------------------------END FUNCTION ---------------------------------------------


//---------------------------------------------------------------------------------------------------
//Función: Ingresar solo números en una caja de textos
//---------------------------------------------------------------------------------------------------
var nav4 = window.Event ? true : false;
function acceptNum(evt)
{	
  // NOTE: Backspace = 8, Enter = 13, '0' = 48, '9' = 57	
  var key = nav4 ? evt.which : evt.keyCode;	
  return (key <= 13 || (key >= 48 && key <= 57));
}
//-----------------------------------------END FUNCTION ---------------------------------------------



//---------------------------------------------------------------------------------------------------
//Funciones: Validan la fecha ingresada en una caja de texto con el formato dd/mm/aaaa
//---------------------------------------------------------------------------------------------------


function valFecha(oTxt) 
{
  var bOk = true;
  if (oTxt.value != "")
  {
    bOk = bOk && (valAno(oTxt));
    bOk = bOk && (valMes(oTxt));
    bOk = bOk && (valDia(oTxt));
    bOk = bOk && (valSep(oTxt));
    if (!bOk)
	{
      alert("Fecha inválida");
      oTxt.value = "";
      oTxt.focus();
    }
  }
}


function valAno(oTxt) 
{
  var bOk = true;
  var nAno = oTxt.value.substr(6);
//  bOk = bOk && ((nAno.length == 2) || (nAno.length == 4));
  bOk = bOk && (nAno.length == 4);
  if (bOk)
  {
    for (var i = 0; i < nAno.length; i++)
	{
      bOk = bOk && esDigito(nAno.charAt(i));
    }
  }
  return bOk;
}


function valMes(oTxt) 
{
  var bOk = false;
  var nMes = parseInt(oTxt.value.substr(3, 2), 10);
  bOk = bOk || ((nMes >= 1) && (nMes <= 12));
  return bOk;
}



function valDia(oTxt)
{
  var bOk = false;
  var nDia = parseInt(oTxt.value.substr(0, 2), 10);
  bOk = bOk || ((nDia >= 1) && (nDia <= finMes(oTxt)));
  return bOk;
}


function valSep(oTxt)
{
  var bOk = false;
//  bOk = bOk || ((oTxt.value.charAt(2) == "-") && (oTxt.value.charAt(5) == "-"));
  bOk = bOk || ((oTxt.value.charAt(2) == "/") && (oTxt.value.charAt(5) == "/"));
  return bOk;
}



function esDigito(sChr)
{
  var sCod = sChr.charCodeAt(0);
  return ((sCod > 47) && (sCod < 58));
}

function valSep(oTxt)
{
  var bOk = false;
//  bOk = bOk || ((oTxt.value.charAt(2) == "-") && (oTxt.value.charAt(5) == "-"));
  bOk = bOk || ((oTxt.value.charAt(2) == "/") && (oTxt.value.charAt(5) == "/"));
  return bOk;
}

function finMes(oTxt)
{
  var nMes = parseInt(oTxt.value.substr(3, 2), 10);
  var nRes = 0;
  switch (nMes)
  {
    case 1: nRes = 31; break;
    case 2: nRes = 29; break;
    case 3: nRes = 31; break;
    case 4: nRes = 30; break;
    case 5: nRes = 31; break;
    case 6: nRes = 30; break;
    case 7: nRes = 31; break;
    case 8: nRes = 31; break;
    case 9: nRes = 30; break;
    case 10: nRes = 31; break;
    case 11: nRes = 30; break;
    case 12: nRes = 31; break;
  }
  return nRes;
}

//-----------------------------------------END FUNCTION -------------------------------------------------



//---------------------------------------------------------------------------------------------------
//Función: Habilita o desabilita los campos libro y fojas de la búsqueda por ubicación en Suprema Corte
//---------------------------------------------------------------------------------------------------
function HabiDeshabi(form)
{
  form.h_libro.value = form.libro.options[form.libro.selectedIndex].value;
  var libro_elegido;
  libro_elegido = form.libro.options[form.libro.selectedIndex].value
  if(libro_elegido != 00)
  {
    form.libronumero.disabled = false;
	form.fojas.disabled = false;
	form.libronumero.focus();
  }
  else
  {
    form.libronumero.disabled = true;
	form.libronumero.value = "";
	form.fojas.disabled = true;
	form.fojas.value = "";
  }
}
//-----------------------------------------END FUNCTION -------------------------------------------------

	

//---------------------------------------------------------------------------------------------------
//Función que habilita o desabilita los campos fechas de las páginas de datos según la selección de //igual, anterior, entre, posterior
//---------------------------------------------------------------------------------------------------
function verfecha(form)
{
	form.h_CotaTemporal.value = form.select_fecha.options[form.select_fecha.selectedIndex].index;
	if(form.h_CotaTemporal.value == 0)
	{
		form.fecha01.value = "dd/mm/aaaa";
		form.fecha01.disabled = true;
		form.lanzador.disabled = true;
		form.fecha02.value = "dd/mm/aaaa";
		form.fecha02.disabled = true;
		form.lanzador2.disabled = true;
	}
	if(form.h_CotaTemporal.value ==1 || form.h_CotaTemporal.value ==3 || form.h_CotaTemporal.value ==4)
	{
		form.fecha01.disabled = false;
		form.lanzador.disabled = false
		form.fecha02.disabled = true;
		form.fecha02.value = "";
		form.lanzador2.disabled = true;
		form.fecha01.focus();
	}
	if(form.h_CotaTemporal.value == 2)
	{
		form.fecha01.disabled = false;
		form.lanzador.disabled = false;
		form.fecha01.focus();
		form.fecha02.disabled = false;	
		form.lanzador2.disabled = false;
		
	}
return form;
}//end function
//-----------------------------------------END FUNCTION -------------------------------------------------


//---------------------------------------------------------------------------------------------------
//Función para mostrar los Tribunales de Cada Circunscripción, según la materia
//---------------------------------------------------------------------------------------------------
//defino una serie de varibles Array para cada circunscripción
var tribunal_cc_1=new Array ("Seleccionar","Primera Cámara en lo Civil","Segunda Cámara en lo Civil","Tercera Cámara en lo Civil","Cuarta Cámara en lo Civil","Quinta Cámara en lo Civil");
var tribunal_cc_2=new Array ("Seleccionar","Primera Cámara en lo Civil","Segunda Cámara en lo Civil");//var tribunal_cc_03=new Array ("Seleccionar","...");
//var camaras_04=new Array("-","Aisne","Creuse","Dordogne","Essonne","Gironde ","...")

var tribunal_cp_1 = new Array("Seleccionar","Primera Cámara del Crimen","Segunda Cámara del Crimen","Tercera Cámara del Crimen","Cuarta Cámara del Crimen","Quinta Cámara del Crimen","Sexta Cámara del Crimen","Séptima Cámara del Crimen");
var tribunal_cp_2 = new Array("Seleccionar","Primera Cámara del Crimen","Segunda Cámara del Crimen");
var tribunal_cp_3 = new Array("Seleccionar","Primera Cámara del Crimen");

var tribunal_cl_1 = new Array("Seleccionar","Primera Cámara del Trabajo","Segunda Cámara del Trabajo","Tercera Cámara del Trabajo","Cuarta Cámara del Trabajo","Quinta Cámara del Trabajo","Sexta Cámara del Trabajo");
var tribunal_cl_2 = new Array("Seleccionar","Primera Cámara del Trabajo","Segunda Cámara del Trabajo");
var tribunal_cl_3 = new Array("Seleccionar","Primera Cámara del Trabajo","Segunda Cámara del Trabajo");
var tribunal_cl_4 = new Array("Seleccionar","Primera Cámara del Trabajo");



var tribunal_jci_1 = new Array("Seleccionar","1º Juzgado Civil","2º Juzgado Civil","3º Juzgado Civil","4º Juzgado Civil","5º Juzgado Civil","6º Juzgado Civil","7º Juzgado Civil","8º Juzgado Civil","9º Juzgado Civil","10º Juzgado Civil","11º Juzgado Civil","12º Juzgado Civil","13º Juzgado Civil","14º Juzgado Civil","15º Juzgado Civil","16º Juzgado Civil","17º Juzgado Civil","18º Juzgado Civil","19º Juzgado Civil","20º Juzgado Civil","21º Juzgado Civil","22º Juzgado Civil","23º Juzgado Civil","24º Juzgado Civil");
var tribunal_jci_2 = new Array("Seleccionar","1º Juzgado Civil","2º Juzgado Civil","4º Juzgado Civil","Jdo. Civil de Gral. Alvear");
var tribunal_jci_3 = new Array("Seleccionar","1º Juzgado Civil","2º Juzgado Civil","3º Juzgado Civil-Rivadavia");
var tribunal_jci_4 = new Array("Seleccionar","1º Juzgado Civil");

var tribunal_jco_1 = new Array("Seleccionar","Primer Juzgado Correccional","Segundo Juzgado Correccional","Tercer Juzgado Correccional","Cuarto Juzgado Correccional","Quinto Juzgado Correccional","Sexto Juzgado Correccional");
var tribunal_jco_2 = new Array("Seleccionar","Primer Juzgado Correccional","Segundo Juzgado Correccional","Jdo. Correccional de Gral. Alvear");
var tribunal_jco_3 = new Array("Seleccionar","Primer Juzgado Correccional","Segundo Juzgado Correccional");
var tribunal_jco_4 = new Array("Seleccionar","Primer Juzgado Correccional");

var tribunal_cm_1 = new Array("Seleccionar", "Tribunal Penal de Menores");
var tribunal_cm_2 = new Array("Seleccionar", "Tribunal Penal de Menores");

//---------------------------------------------------------------------------------------------------
//Función: Cambia los tribunales del select de tribunales en función de la circunscripción que se haya escogido en el select de circunscripción.
//---------------------------------------------------------------------------------------------------
function cbia_circ(form)
{
  //tomo el valor del select del pais elegido
  var circuns;
  var materias;
  
  //document.form.tribunal.disabled == false;
  circuns = document.form.circ[document.form.circ.selectedIndex].value;
  materias = document.form.materia.value;
  //miro a ver si la circunscripcion está definida
  if (circuns != 0) 
  {
    //si estaba definido, entonces coloco las opciones de las camaras correspondientes.
	//selecciono el array de camaras adecuado
	mis_tribunales = eval("tribunal_" + materias + "_" + circuns);
	//calculo el numero de tribunales
	num_tribunales = mis_tribunales.length;
	//marco el número de tribunales en el select
	document.form.tribunal.length = num_tribunales;
	//para cada tribunal del array, lo introduzco en el select
	document.form.tribunal.disabled = false;
	for(i=0;i<num_tribunales;i++)
	{
      document.form.tribunal.options[i].value=mis_tribunales[i];
      document.form.tribunal.options[i].text=mis_tribunales[i];
	}	
  }
  else
  {
    //si no había tribunal seleccionado, elimino los tribunales del select
	document.form.tribunal.length = 1;
	//coloco la palabra seleccionar en la única opción que he dejado
	document.form.tribunal.options[0].value = "0";
    document.form.tribunal.options[0].text = "Seleccionar";
  }
  //marco como seleccionada la opción primera de Tribunal
  document.form.tribunal.options[0].selected = true;
  return form;
}//end function



function ventanaSecundaria (URL){ 
   window.open(URL,"ventana1","width=200,height=200,scrollbars=NO") 
} 

