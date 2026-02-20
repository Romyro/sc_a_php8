// JavaScript Document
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

function verfecha(form)
{
	form.h_CotaTemporal.value = form.select_fecha.options[form.select_fecha.selectedIndex].index;
	if(form.h_CotaTemporal.value == 0)
	{
		form.fecha01.value = "dd/mm/aaaa";
		form.fecha01.disabled = true;
		form.lanzador.disabled = true;
	//	form.fecha02.value = "dd/mm/aaaa";
	//	form.fecha02.disabled = true;
	//	form.lanzador2.disabled = true;
	}
	if(form.h_CotaTemporal.value !=0)
	{
		form.fecha01.disabled = false;
		form.lanzador.disabled = false
	//	form.fecha02.disabled = true;
	//	form.fecha02.value = "";
	//	form.lanzador2.disabled = true;
		form.fecha01.focus();
	}

return form;
}//end function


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


function validar_enviar()
{
  if(form.libre.value == "" && form.select_fecha.options[0].selected == true && form.normas.options[0].selected == true)
  {alert("Debe especificar algún criterio de búsqueda");
   form.libre.focus();
   return;
  }//endif 
/*
  if(form.libronumero.value != "")
  {
    libnum = form.libronumero.value;
	long = libnum.length;	
	//alert(long);	
	if(long == 1)
	{
		libnum = "00" + libnum;
		form.libronumero.value = libnum;		
	}//end if(long == 1)
	
	if(long == 2)
	{
		libnum = "0" + libnum;
		form.libronumero.value = libnum;		
	}//end if(long == 2)	
  }//endif(form.libronumero.value != "")
  
  if(form.fojas.value !="")
  {
	  foj = form.fojas.value;
	  longfojas = foj.length;
	  if(longfojas == 1)
	  {
		  foj = "00" + foj;
		  form.fojas.value = foj;
	  }//end if(longfojas == 1)
	  if(longfojas == 2)
	  {
		  foj = "0" + foj;
		  form.fojas.value = foj;
	  }//end if(longfojas == 2)	  
	  
	  form.h_libro.value = form.libro.value;
      form.h_libronumero.value = form.libronumero.value;
	  form.h_fojas.value = form.fojas.value;
	  
  }//endif(form.fojas.value !="")
  */
  if(form.h_nombrenorma.value != "Seleccionar" && form.h_nombrenorma.value != "")
  {
	  var NuevaLey;
	  LeyNumero = form.ley_numero.value;
	  NuevaLey = LeyNumero.replace(".", "");//replace(substring_a_buscar,nuevoStr) 	
	  form.ley_numero.value = NuevaLey;
	  Art = form.articulo.value;
	  NuevoArt = Art.replace(".","");
	  form.articulo.value = NuevoArt;
	  
	  form.h_ley_numero.value = form.ley_numero.value;
	  form.h_articulo.value = form.articulo.value;    
	  //alert(NuevoArt);	
	  form.action = "simple_mostrar02.php";
  }//endif(h_nombrenorma != "Seleccionar" && h_nombrenorma != "")

  document.form.submit();
}//end function

function ventanaSecundaria (URL){
   window.open(URL,"ventana1","width=200,height=200,scrollbars=NO")
} 