// JavaScript Document

function ValidarCargar(form){
	var titulo = form.titulo.value;	
	var autor = form.autor.value;
	var ubicacion = form.ubicacion.value;
	var validar 
	
	if(titulo==""){
		validar = false;
		alert("ERROR: Ingresar Título.");
		form.titulo.focus();
	}
	else{
		validar = true;
		if(autor==""){
			validar = false;
			alert("ERROR: Ingresar Autor.");
			form.autor.focus();			
		}
		else{
			validar = true;
			if(ubicacion==""){
				validar = false;
				alert ("ERROR: Ingresar Ubicación.");
				form.ubicacion.focus()
			}
			else{
				validar = true;
			}
		}
	}
	
	if (validar==true){
		form.submit();
	}/*
	else{
		alert("ERROR GRAVE: Reinciar Programa.");
		form.titulo.focus();
	}	*/
}

function ValidarIdentificador(form){
	var identificador = form.identificador.value;
	var validar
	if (identificador ==""){
		validar = false;
		alert("ERROR: Ingresar Dato.");
		form.identificador.focus();
	}
	else{
		validar = true;
		if((identificador > 0) && (identificador <10001)){
			validar = true;
		}
		else{
			validar = false;
			alert("ERROR: Ingresar número mayor a 1");
			form.identificador.focus();
			return;
			//form.submit();
		}
	}
	
	if(validar == true){form.submit();}
	
}


function ValidarBuscar(form){
	var autor = form.autor.value;
	var titulo = form.titulo.value;
	var identificador = form.identificador.value;
	if(autor=="" && titulo=="" && identificador==""){
		validar = false;
		alert("ERROR: Ingresar Al Menos Un Dato.");
		form.autor.focus();
		return;
	}
	else{ 
		if(identificador!=""){
			ValidarIdentificador(form);
		}
		//window.parent.frames[4].document
		form.submit(); 
		
	}
}

function ValidarPrestar(form){
	var apellido = form.apellido.value;
	var nombre = form.nombre.value;
	var domicilio = form.domicilio.value;
	var telefono = form.telefono.value;
	
	if(apellido==""){
		validar = false;
		alert("ERROR: Ingresar Apellido.");
		form.apellido.focus();		
	}
	else{
		validar = true;
		if(nombre==""){
			validar = false;
			alert("ERROR: Ingresar Nombre.");
			form.nombre.focus();
		}
		else{
			validar = true;
			if(domicilio==""){
				validar = false;
				alert("ERROR: Ingresar Domicilio.");
				form.domicilio.focus();
			}
			else{
				validar = true;
				if(telefono==""){
					validar = false;
					alert("ERROR: Ingresar Teléfono.");
					form.telefono.focus();
				}
				else{form.submit();}
			}
		}		
	}
	
}

//--> 



/*
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_nbGroup(event, grpName) { //v6.0
  var i,img,nbArr,args=MM_nbGroup.arguments;
  if (event == "init" && args.length > 2) {
    if ((img = MM_findObj(args[2])) != null && !img.MM_init) {
      img.MM_init = true; img.MM_up = args[3]; img.MM_dn = img.src;
      if ((nbArr = document[grpName]) == null) nbArr = document[grpName] = new Array();
      nbArr[nbArr.length] = img;
      for (i=4; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
        if (!img.MM_up) img.MM_up = img.src;
        img.src = img.MM_dn = args[i+1];
        nbArr[nbArr.length] = img;
    } }
  } else if (event == "over") {
    document.MM_nbOver = nbArr = new Array();
    for (i=1; i < args.length-1; i+=3) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = (img.MM_dn && args[i+2]) ? args[i+2] : ((args[i+1])? args[i+1] : img.MM_up);
      nbArr[nbArr.length] = img;
    }
  } else if (event == "out" ) {
    for (i=0; i < document.MM_nbOver.length; i++) {
      img = document.MM_nbOver[i]; img.src = (img.MM_dn) ? img.MM_dn : img.MM_up; }
  } else if (event == "down") {
    nbArr = document[grpName];
    if (nbArr)
      for (i=0; i < nbArr.length; i++) { img=nbArr[i]; img.src = img.MM_up; img.MM_dn = 0; }
    document[grpName] = nbArr = new Array();
    for (i=2; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = img.MM_dn = (args[i+1])? args[i+1] : img.MM_up;
      nbArr[nbArr.length] = img;
  } }
}

//Para mostrar la fecha en el menú
// Array de los meses
var monthNames = new makeArray(12);
monthNames[0] = "Enero";
monthNames[1] = "Febrero";
monthNames[2] = "Marzo";
monthNames[3] = "Abril";
monthNames[4] = "Mayo";
monthNames[5] = "Junio";
monthNames[6] = "Julio";
monthNames[7] = "Agosto";
monthNames[8] = "Septiembre";
monthNames[9] = "Octubre";
monthNames[10] = "Noviembre";
monthNames[11] = "Diciembre";

// Array de los días
var dayNames = new makeArray(7);
dayNames[0] = "Domingo";
dayNames[1] = "Lunes";
dayNames[2] = "Martes";
dayNames[3] = "Mi&eacute;rcoles";
dayNames[4] = "Jueves";
dayNames[5] = "Viernes";
dayNames[6] = "S&aacute;bado";

var now = new Date();
var year = now.getYear();

if (year < 2000) year = year + 1900;
function makeArray(len)
{
	for (var i = 0; i < len; i++) this[i] = null;
	this.length = len;
}	

function mueveReloj()
{
	momentoActual = new Date()
    hora = momentoActual.getHours()
    minuto = momentoActual.getMinutes()
    segundo = momentoActual.getSeconds()

    str_segundo = new String (segundo)
    if (str_segundo.length == 1)
       segundo = "0" + segundo
	   str_minuto = new String (minuto)
    if (str_minuto.length == 1)
       minuto = "0" + minuto
       str_hora = new String (hora)
    if (str_hora.length == 1)
       hora = "0" + hora

   	horaImprimible = hora + ":" + minuto + ":" + segundo + " hs.";
    document.form_reloj.reloj.value = horaImprimible
    setTimeout("mueveReloj()",1000)
} 

<!--
function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->






//-->
/***********************************************/
function Campos(form, CamposValidos){
/*
Obligatorios:
   inventario
   obra
   autor (en libros y revistas)
   editorial
   ano
   paginas
   ubicacion
Opcionales:
   tomo
   direccion
   coordinacion
   observacion
*/
//Verificar que exista obra
	obra = form.obra.value;
	if(obra==""){
	   alert("Ingrese el nombre de la Obra.");
	   form.obra.focus();
	   return;
	}else{val_obra = true;}

//Verificar que exista autor
if(form.autor){
	autor = form.autor.value;
	if(autor==""){
	   alert("Ingrese el Autor(es).");
	   form.autor.focus();
	   return;
	}else{val_autor=true;}
}else{val_autor=true;}
	
//Verificar que exista editorial
	editorial = form.editorial.value;
	if(editorial==""){
	   alert("Ingrese la Editorial.");
	   form.editorial.focus();
	   return;
	}else{val_editorial=true;}

//Verifcar que exista fecha
	ano = form.ano.value;
	if(ano==""){
	   alert("Ingrese el Año de edición.");
	   form.ano.focus();
	   return;
	}
	
	if(ano!=""){
		//Verificar que ano sea un número y si tiene puntos que lo saque
		Esnumero=Numero(ano);
		miFechaActual= new Date();
		aa_actual = miFechaActual.getFullYear();
		if(Esnumero == false){
	       val_ano = false;
	       alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	       form.ano.focus();
	       return;
		}
	    else{
	    //Si es número debe estar comprendido entre 1900 y el actual	
	       if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		       val_ano=true;
		       form.ano.value = Esnumero;
		   }else{
		       alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		       val_ano = false;
		       form.ano.focus();
		       return;		   			   
	       }		
	    }//end if(Esnumero == false)
    }// end if(ano!="")

//Verificar que exista paginas
	var paginas;
	paginas = form.paginas.value;
	if(paginas==""){
	   alert("Ingrese la cantidad de Páginas.");
	   form.paginas.focus();
	   return;
	}
	
	if(paginas!=""){
		//Verificar que ano sea un número y si tiene puntos que lo saque
	   Esnumero=Numero(paginas);
	   if(Esnumero == false){
	      val_paginas = false;	
	      alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	      form.paginas.focus();
	      return;
	   }
	   else{
	      //Si es número debe estar comprendido entre 1 y 9999	
	      if((Esnumero > 0) && (Esnumero < 10000)){
		     val_paginas=true;
		     form.paginas.value = Esnumero;
		  }else{
		      alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		      form.paginas.focus();
		      return;		   
	      }		
	   }//end if(Esnumero == false)	   
	}//end if(paginas!="")

//Verificar que exista la ubicacion
    var ubicacion;
	ubicacion = form.ubicacion.value;
	if(ubicacion==""){
	   alert("Ingrese la Ubicación.");
	   form.ubicacion.focus();
	   return;
	}else{val_ubicacion = true;}

//Verificar que si tomo existe sea un número
	var tomo;
 	tomo = form.tomo.value;
 	if(tomo!="" && tomo!=0){
	   Esnumero = Numero(tomo);
	   if(Esnumero == false){
	      alert("ERROR: El Tomo debe estar entre 1 y 9999.");
	      form.tomo.focus();
	      return;
	   }else{
	      //Si es número debe estar comprendido entre 1 y 9999	
	      if((Esnumero > 0) && (Esnumero < 10000)){form.tomo.value = Esnumero;}
		  else{
		     alert("ERROR: El Tomo debe estar entre 1 y 9999.");
		     form.tomo.focus();
		     return;		   
	      }		
	   }//end if(Esnumero == false)		 	
   }//end if(tomo!="")
  

   if(val_obra==true && val_autor==true && val_editorial==true && val_ano==true && val_paginas==true && val_ubicacion==true){
	   //alert("entro");
	   CamposValidos = true;	   
   }else{CamposValidos = false;
   //alert("entro");
   }
   alert(CamposValidos);
   return(CamposValidos);

}//end function(form, resultado)










/*********************************************/
function ValidarGrabarLibro(form){
   var resultado;
   var CamposValidos;
   resultado = Campos(form, CamposValidos)
   if(resultado==true){
	   form.action = "cargar_libro.php";
	   form.submit();	 
   } 
}//end function ValidarGrabarLibro

function ValidarGrabarRevista(form){
	/*
Datos
inventario: por defecto - Obligatorio
obra: Obligatorio
editorial: Obligatorio
año: Obligatorio
páginas: Obligatorio
ubicación: Obligatorio
tomo: Opcional
dirección: Opcional
coordinación: Opcional
observaciones: Opcional
*/

 var obra;
 obra = form.obra.value;
 if(obra != ""){val_obra = true;}
 else{
    val_obra = false;
	alert("ERROR: Ingrese la Obra.");
	form.obra.focus();
	return;
 }

 var editorial;
 editorial = form.editorial.value;
 if(editorial!=""){val_editorial = true;}
 else{
	val_editorial = false;
	alert("ERROR: Ingrese la Editorial.");
	form.editorial.focus();
	return;
 }
 
 var ano;
 ano = form.ano.value;
 if(ano!=""){
	//Verificar que ano sea un número y si tiene puntos que lo saque
	Esnumero = Numero(ano);
    miFechaActual = new Date() 
    aa_actual = miFechaActual.getFullYear();
	if(Esnumero == false){
	   val_ano = false;
	   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	   form.ano.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1900 y el actual	
	   if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		   val_ano=true;
		   form.ano.value = Esnumero;
	   }
	   else{
		   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		   val_ano = false;
		   form.ano.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(ano!="")
 else{
	 val_ano = false;
	 alert("ERROR: Ingrese el Año.");
	 form.ano.focus();
	 return;
 }// end if else(ano!="")
 
 var paginas;  
 paginas = form.paginas.value;
 if(paginas!=""){
	//Verificar que paginas sea un número y si tiene puntos que lo saque
	Esnumero = Numero(paginas);
	if(Esnumero == false){
	   val_paginas = false;	
	   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	   form.paginas.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   val_paginas=true;
		   form.paginas.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		   form.paginas.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(paginas!="")
 else{
	 val_paginas = false;
	 alert("ERROR: Ingrese la cantidad de Páginas.");
	 form.paginas.focus();
	 return;
 }// end if else(paginas!="")
 
 var ubicacion;
 ubicacion = form.ubicacion.value;
 if(ubicacion != ""){val_ubicacion = true;}
 else{
	 val_ublicacion = false;
	 alert("ERROR: Ingrese la Ubicación");
	 form.ubicacion.focus();
	 return;
 }
 
//tomo: si existe debe ser un número entre 1 y 9999 - Opcional
 var tomo;
 tomo = form.tomo.value;
 if(tomo!=""){
	 Esnumero = Numero(tomo);
	 if(Esnumero == false){
	   alert("ERROR: El Tomo debe estar entre 1 y 9999.");
	   form.tomo.focus();
	   return;
	 }
	 else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.tomo.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El Tomo debe estar entre 1 y 9999.");
		   form.tomo.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)		 
	
 }
 
 if(val_obra==true &&  val_editorial==true && val_ano==true && val_paginas==true && val_ubicacion==true){
	 form.action = "cargar_revista.php";
	 form.submit();	 
 } 
}//end function ValidarGarbarRevistas

function ValidarGrabarOtros(form){
/*
Datos
inventario: por defecto - Obligatorio
obra: Obligatorio
ubicacion: Obligatorio
páginas: numérico - Obligatorio
ley: numério - Opcional
editorial: Opcional
año: numérico - Opcional
observaciones: Opcional
*/


 var obra;
 obra = form.obra.value;
 if(obra != ""){val_obra = true;}
 else{
    val_obra = false;
	alert("ERROR: Ingrese la Obra.");
	form.obra.focus();
	return;
 }
 
 var ubicacion;
 ubicacion = form.ubicacion.value;
 if(ubicacion != ""){val_ubicacion = true;}
 else{
	 val_ublicacion = false;
	 alert("ERROR: Ingrese la Ubicación");
	 form.ubicacion.focus();
	 return;
 }

 var ley;
 ley = form.ley.value;
 if(ley!=""){
	 Esnumero = Numero(ley);
	 if(Esnumero == false){
	   alert("ERROR: La Ley debe estar entre 1 y 999999.");
	   form.ley.focus();
	   return;
	 }
	 else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 1000000)){
		   form.ley.value = Esnumero;
	   }
	   else{
		   alert("ERROR: La Ley debe estar entre 1 y 999999.");
		   form.ley.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }
 
 var ano;
 ano = form.ano.value;
 if(ano!=""){
	//Verificar que ano sea un número y si tiene puntos que lo saque
	Esnumero = Numero(ano);
    miFechaActual = new Date() 
    aa_actual = miFechaActual.getFullYear();
	if(Esnumero == false){
	   val_ano = false;
	   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	   form.ano.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1900 y el actual	
	   if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		   val_ano=true;
		   form.ano.value = Esnumero;
	   }
	   else{
		   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		   val_ano = false;
		   form.ano.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(ano!="")
 
 var paginas;  
 paginas = form.paginas.value;
 if(paginas!=""){
	//Verificar que paginas sea un número y si tiene puntos que lo saque
	Esnumero = Numero(paginas);
	if(Esnumero == false){
	   val_paginas = false;	
	   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	   form.paginas.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   val_paginas=true;
		   form.paginas.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		   form.paginas.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(paginas!="")
 else{
	 val_paginas = false;
	 alert("ERROR: Ingrese la cantidad de Páginas.");
	 form.paginas.focus();
	 return;
 }// end if else(paginas!="")
 
 if(val_obra==true && val_ubicacion==true && val_paginas==true){
	 form.action="cargar_otro.php";
	 form.submit();
 }
}//end function ValidarGrabarOtros(form)

function ValidarGrabarAutor_Libro(form){
/*
Datos
inventario: por defecto
titulo: OBLIGATORIO
pagina: OBLIGATORIO
autor: Opcional
tema: Opcional
observaciones: Opcional
*/

var titulo;
titulo = form.titulo.value;
if(titulo!=""){val_titulo = true;}
else{
   val_titulo=false;
   alert("ERROR: Ingrese el Título.");
   form.titulo.focus();
   return;
}

var pagina;
pagina = form.pagina.value;
if(pagina!=""){
//Verificamos que sea un número y que saque los puntos
   Esnumero = Numero(pagina);
   if(Esnumero == false){
	 alert("ERROR: Página debe estar entre 1 y 9999.");
	 form.pagina.focus();
	 return;
   }
   else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.pagina.value = Esnumero;
		   val_pagina = true;
	   }
   }
}
else{
   val_pagina = false;
   alert("ERROR: Ingrese la Página.");
   form.pagina.focus();
   return;
}

if(val_titulo==true && val_pagina==true){
	//form.action = "cargar_autor_libro.php";
	form.submit();
}
}//end function ValidarGrabarAutor_Libro(form)

function VerificarInventario(form){
	var inventario;
	inventario = form.l_inventario.value;
	if(inventario==""){
		alert("ERROR: Ingrese el Inventario.");
		form.l_inventario.focus();
		return;
	}
	else{
	    Esnumero = Numero(inventario);
		if(Esnumero == false){
			alert("ERROR: Ingrese un número.");
			form.l_inventario.focus();
			return;
		}
		else{
			form.l_inventario.value = Esnumero;
			form.submit();
		}
	}
   
   
	
}//end function VerificarInventario(form)

function ValidarDatosLibro(form){
	/*
Datos
inventario: por defecto - Obligatorio
obra: Obligatorio
autor: Obligatorio
editorial: Obligatorio
año: numero de cuatro cifras, sin punto - Obligatorio
paginas: numero entre 1 y 9999, sin punto - Obligatorio
ubicación: Obligatorio
tomo: si existe debe ser un número entre 1 y 999 - Opcional
dirección: Opcional
coordinación: Opcional
observaciones: Opcional
*/
 var obra;
 obra = form.l_obra.value;
 if(obra != ""){val_obra = true;}
 else{
    val_obra = false;
	alert("ERROR: Ingrese la Obra.");
	form.l_obra.focus();
	return;
 }
 
 var autor;
 autor = form.l_autor.value;
 if(autor!=""){val_autor = true;}
 else{
	val_autor = false;
	alert("ERROR: Ingrese el Autor.");
	form.l_autor.focus();
	return;
 }
 
 var editorial;
 editorial = form.l_editorial.value;
 if(editorial!=""){val_editorial = true;}
 else{
	val_editorial = false;
	alert("ERROR: Ingrese la Editorial.");
	form.l_editorial.focus();
	return;
 }
 
 var ano;
 ano = form.l_ano.value;
 if(ano!=""){
	//Verificar que ano sea un número y si tiene puntos que lo saque
	Esnumero = Numero(ano);
    miFechaActual = new Date(); 
    aa_actual = miFechaActual.getFullYear();
	if(Esnumero == false){
	   val_ano = false;
	   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	   form.l_ano.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1900 y el actual	
	   if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		   val_ano=true;
		   form.l_ano.value = Esnumero;
	   }
	   else{
		   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		   val_ano = false;
		   form.l_ano.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(ano!="")
 else{
	 val_ano = false;
	 alert("ERROR: Ingrese el Año.");
	 form.l_ano.focus();
	 return;
 }// end if else(ano!="")
 
 var paginas;  
 paginas = form.l_paginas.value;
 if(paginas!=""){
	//Verificar que paginas sea un número y si tiene puntos que lo saque
	Esnumero = Numero(paginas);
	if(Esnumero == false){
	   val_paginas = false;	
	   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	   form.l_paginas.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   val_paginas=true;
		   form.l_paginas.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		   form.l_paginas.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(paginas!="")
 else{
	 val_paginas = false;
	 alert("ERROR: Ingrese la cantidad de Páginas.");
	 form.l_paginas.focus();
	 return;
 }// end if else(paginas!="")
 
 var ubicacion;
 ubicacion = form.l_ubicacion.value;
 if(ubicacion != ""){val_ubicacion = true;}
 else{
	 val_ublicacion = false;
	 alert("ERROR: Ingrese la Ubicación");
	 form.l_ubicacion.focus();
	 return;
 }
 
//tomo: si existe debe ser un número entre 1 y 999 - Opcional
 var tomo;
 tomo = form.l_tomo.value;
 if(tomo!=""){
	 Esnumero = Numero(tomo);
	 if(Esnumero == false){
	   alert("ERROR: El Tomo debe estar entre 1 y 999.");
	   form.l_tomo.focus();
	   return;
	 }
	 else{
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.l_tomo.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El Tomo debe estar entre 1 y 9999.");
		   form.l_tomo.focus();
		   return;		   
	   }		
	 }
 }
 
 if(val_obra==true && val_autor==true && val_editorial==true && val_ano==true && val_paginas==true && val_ubicacion==true){
	 //form.action = "cargar_libro.php";
	 form.ModificarLibro.value=true;
	 form.submit();	 
 } 
}//end function ValidarDatosLibro

function ValidarDatosAutor(form){
/*
Datos
inventario: por defecto
titulo: OBLIGATORIO
pagina: OBLIGATORIO
autor: Opcional
tema: Opcional
observaciones: Opcional
*/

var titulo;
titulo = form.titulo.value;
if(titulo!=""){val_titulo = true;}
else{
   val_titulo=false;
   alert("ERROR: Ingrese el Título.");
   form.titulo.focus();
   return;
}

var pagina;
pagina = form.pagina.value;
if(pagina!=""){
//Verificamos que sea un número y que saque los puntos
   Esnumero = Numero(pagina);
   if(Esnumero == false){
	 alert("ERROR: Página debe estar entre 1 y 9999.");
	 form.pagina.focus();
	 return;
   }
   else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.pagina.value = Esnumero;
		   val_pagina = true;
	   }
   }
}
else{
   val_pagina = false;
   alert("ERROR: Ingrese la Página.");
   form.pagina.focus();
   return;
}

if(val_titulo==true && val_pagina==true){
	if(form.ModificarAutor){form.ModificarAutor.value = true;}
	form.submit();
}
}//end function ValidarDatosAutor(form)

function ValidarAutorRevista(form){
	/*
Datos
inventario: por defecto
titulo: OBLIGATORIO
pagina: OBLIGATORIO
tema: Opcional
observaciones: Opcional
*/

var titulo;
titulo = form.titulo.value;
if(titulo!=""){val_titulo = true;}
else{
   val_titulo=false;
   alert("ERROR: Ingrese el Título.");
   form.titulo.focus();
   return;
}

var pagina;
pagina = form.pagina.value;
if(pagina!=""){
//Verificamos que sea un número y que saque los puntos
   Esnumero = Numero(pagina);
   if(Esnumero == false){
	 alert("ERROR: Página debe estar entre 1 y 9999.");
	 form.pagina.focus();
	 return;
   }
   else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.pagina.value = Esnumero;
		   val_pagina = true;
	   }
   }
}
else{
   val_pagina = false;
   alert("ERROR: Ingrese la Página.");
   form.pagina.focus();
   return;
}

/*
var autor;
autor = form.autor.value;
if(autor!=""){val_autor = true;}
else{
   val_autor=false;
   alert("ERROR: Ingrese el Autor.");
   form.autor.focus();
   return;
}
*/
if(val_titulo==true && val_pagina==true){	
	form.submit();
}
	
}//end function ValidarAutorRevista(form)
function ValidarDatosRevista(form){
	/*
Datos
inventario: por defecto - Obligatorio
obra: Obligatorio
editorial: Obligatorio
año: Obligatorio
páginas: Obligatorio
ubicación: Obligatorio
tomo: Opcional
dirección: Opcional
coordinación: Opcional
observaciones: Opcional
*/

 var obra;
 obra = form.r_obra.value;
 if(obra != ""){val_obra = true;}
 else{
    val_obra = false;
	alert("ERROR: Ingrese la Obra.");
	form.r_obra.focus();
	return;
 }

 var editorial;
 editorial = form.r_editorial.value;
 if(editorial!=""){val_editorial = true;}
 else{
	val_editorial = false;
	alert("ERROR: Ingrese la Editorial.");
	form.r_editorial.focus();
	return;
 }
 
 var ano;
 ano = form.r_ano.value;
 if(ano!=""){
	//Verificar que ano sea un número y si tiene puntos que lo saque
	Esnumero = Numero(ano);
    miFechaActual = new Date() 
    aa_actual = miFechaActual.getFullYear();
	if(Esnumero == false){
	   val_ano = false;
	   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	   form.r_ano.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1900 y el actual	
	   if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		   val_ano=true;
		   form.r_ano.value = Esnumero;
	   }
	   else{
		   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		   val_ano = false;
		   form.r_ano.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(ano!="")
 else{
	 val_ano = false;
	 alert("ERROR: Ingrese el Año.");
	 form.r_ano.focus();
	 return;
 }// end if else(ano!="")
 
 var paginas;  
 paginas = form.r_paginas.value;
 if(paginas!=""){
	//Verificar que paginas sea un número y si tiene puntos que lo saque
	Esnumero = Numero(paginas);
	if(Esnumero == false){
	   val_paginas = false;	
	   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	   form.r_paginas.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   val_paginas=true;
		   form.r_paginas.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		   form.r_paginas.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(paginas!="")
 else{
	 val_paginas = false;
	 alert("ERROR: Ingrese la cantidad de Páginas.");
	 form.r_paginas.focus();
	 return;
 }// end if else(paginas!="")
 
 var ubicacion;
 ubicacion = form.r_ubicacion.value;
 if(ubicacion != ""){val_ubicacion = true;}
 else{
	 val_ublicacion = false;
	 alert("ERROR: Ingrese la Ubicación");
	 form.r_ubicacion.focus();
	 return;
 }
 
//tomo: si existe debe ser un número entre 1 y 9999 - Opcional
 var tomo;
 tomo = form.r_tomo.value;
 if(tomo!=""){
	 Esnumero = Numero(tomo);
	 if(Esnumero == false){
	   alert("ERROR: El Tomo debe estar entre 1 y 9999.");
	   form.r_tomo.focus();
	   return;
	 }
	 else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   form.r_tomo.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El Tomo debe estar entre 1 y 9999.");
		   form.r_tomo.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)		 
	
 }
 
 if(val_obra==true &&  val_editorial==true && val_ano==true && val_paginas==true && val_ubicacion==true){
	 //form.action = "cargar_revista.php";
	 form.ModificarLibro.value=true;
	 form.submit();	 
 } 
}//end function ValidarDatosRevista

function ValidarDatosOtro(form){
/*
Datos
inventario: por defecto - Obligatorio
obra: Obligatorio
ubicacion: Obligatorio
páginas: numérico - Obligatorio
ley: numério - Opcional
editorial: Opcional
año: numérico - Opcional
observaciones: Opcional
*/


 var obra;
 obra = form.o_obra.value;
 if(obra != ""){val_obra = true;}
 else{
    val_obra = false;
	alert("ERROR: Ingrese la Obra.");
	form.o_obra.focus();
	return;
 }
 
 var ubicacion;
 ubicacion = form.o_ubicacion.value;
 if(ubicacion != ""){val_ubicacion = true;}
 else{
	 val_ublicacion = false;
	 alert("ERROR: Ingrese la Ubicación");
	 form.o_ubicacion.focus();
	 return;
 }

 var ley;
 ley = form.o_ley.value;
 if(ley!=""){
	 Esnumero = Numero(ley);
	 if(Esnumero == false){
	   alert("ERROR: La Ley debe estar entre 1 y 999999.");
	   form.o_ley.focus();
	   return;
	 }
	 else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 1000000)){
		   form.o_ley.value = Esnumero;
	   }
	   else{
		   alert("ERROR: La Ley debe estar entre 1 y 999999.");
		   form.o_ley.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }
 
 var ano;
 ano = form.o_ano.value;
 if(ano!=""){
	//Verificar que ano sea un número y si tiene puntos que lo saque
	Esnumero = Numero(ano);
    miFechaActual = new Date() 
    aa_actual = miFechaActual.getFullYear();
	if(Esnumero == false){
	   val_ano = false;
	   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	   form.o_ano.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1900 y el actual	
	   if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		   val_ano=true;
		   form.o_ano.value = Esnumero;
	   }
	   else{
		   alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		   val_ano = false;
		   form.o_ano.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(ano!="")
 
 var paginas;  
 paginas = form.o_paginas.value;
 if(paginas!=""){
	//Verificar que paginas sea un número y si tiene puntos que lo saque
	Esnumero = Numero(paginas);
	if(Esnumero == false){
	   val_paginas = false;	
	   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	   form.o_paginas.focus();
	   return;
	}
	else{
	   //Si es número debe estar comprendido entre 1 y 9999	
	   if((Esnumero > 0) && (Esnumero < 10000)){
		   val_paginas=true;
		   form.o_paginas.value = Esnumero;
	   }
	   else{
		   alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		   form.o_paginas.focus();
		   return;		   
	   }		
	}//end if(Esnumero == false)
 }// end if(paginas!="")
 else{
	 val_paginas = false;
	 alert("ERROR: Ingrese la cantidad de Páginas.");
	 form.o_paginas.focus();
	 return;
 }// end if else(paginas!="")
 
 if(val_obra==true && val_ubicacion==true && val_paginas==true){
	 //form.action="cargar_otro.php";
	 form.ModificarLibro.value=true;
	 form.submit();
 }
}//end function ValidarDatosOtro(form)

//-------------------------------------------------------------------------
function Numero(numero){
   //Sacamos los posibles puntos
   var i;
   var nume;
   nume = "";
   for(i=0;i<numero.length;i++){
		  valor = numero.charAt(i);
		  if(valor!="." && valor!=""){nume=nume+valor;}
   }//endfor(i=0;i<numero.length;i++)
   numero = nume;
   //Verificar que sea un número
   if(isNaN(numero)){numero = false;}
   return (numero);   
}

function ValidarBusqueda(form){
	obra = form.obra.value;
	autor = form.autor.value;
	if((obra=="")&&(autor=="")){
		alert("ERROR: Ingrese algún dato.");
		form.obra.focus();		
	}
	else{
		form.action = "buscar.php";
		form.submit();
	}
}//end ValidarBusqueda(form)



function ValidarCampos(form){
/*
Obligatorios:
   inventario
   obra
   autor
   editorial
   ano
   paginas
   ubicacion
Opcionales:
   tomo
   direccion
   coordinacion
   observacion
*/

//Verificar que exista obra
	obra = form.obra.value;
	if(obra==""){
	   alert("Ingrese el nombre de la Obra.");
	   form.obra.focus();
	   return;
	}else{val_obra = true;}

//Verificar que exista autor
if(form.autor){
	autor = form.autor.value;
	if(autor==""){
	   alert("Ingrese el Autor(es).");
	   form.autor.focus();
	   return;
	}else{val_autor=true;}
}else{val_autor=true;}
	
//Verificar que exista editorial
	editorial = form.editorial.value;
	if(editorial==""){
	   alert("Ingrese la Editorial.");
	   form.editorial.focus();
	   return;
	}else{val_editorial=true;}

//Verifcar que exista fecha
	ano = form.ano.value;
	if(ano==""){
	   alert("Ingrese el Año de edición.");
	   form.ano.focus();
	   return;
	}
	
	if(ano!=""){
		//Verificar que ano sea un número y si tiene puntos que lo saque
		Esnumero=Numero(ano);
		miFechaActual= new Date();
		aa_actual = miFechaActual.getFullYear();
		if(Esnumero == false){
	       val_ano = false;
	       alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
	       form.ano.focus();
	       return;
		}
	    else{
	    //Si es número debe estar comprendido entre 1900 y el actual	
	       if((Esnumero > 1899) && (Esnumero < (aa_actual+1))){
		       val_ano=true;
		       form.ano.value = Esnumero;
		   }else{
		       alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
		       val_ano = false;
		       form.ano.focus();
		       return;		   			   
	       }		
	    }//end if(Esnumero == false)
    }// end if(ano!="")

//Verificar que exista paginas
	var paginas;
	paginas = form.paginas.value;
	if(paginas==""){
	   alert("Ingrese la cantidad de Páginas.");
	   form.paginas.focus();
	   return;
	}
	
	if(paginas!=""){
		//Verificar que ano sea un número y si tiene puntos que lo saque
	   Esnumero=Numero(paginas);
	   if(Esnumero == false){
	      val_paginas = false;	
	      alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
	      form.paginas.focus();
	      return;
	   }
	   else{
	      //Si es número debe estar comprendido entre 1 y 9999	
	      if((Esnumero > 0) && (Esnumero < 10000)){
		     val_paginas=true;
		     form.paginas.value = Esnumero;
		  }else{
		      alert("ERROR: El número de Páginas debe estar entre 1 y 9999.");
		      form.paginas.focus();
		      return;		   
	      }		
	   }//end if(Esnumero == false)	   
	}//end if(paginas!="")

//Verificar que exista la ubicacion
    var ubicacion;
	ubicacion = form.ubicacion.value;
	if(ubicacion==""){
	   alert("Ingrese la Ubicación.");
	   form.ubicacion.focus();
	   return;
	}else{val_ubicacion = true;}

//Verificar que si tomo existe sea un número
	var tomo;
 	tomo = form.tomo.value;
 	if(tomo!="" && tomo!=0){
	   Esnumero = Numero(tomo);
	   if(Esnumero == false){
	      alert("ERROR: El Tomo debe estar entre 1 y 9999.");
	      form.tomo.focus();
	      return;
	   }else{
	      //Si es número debe estar comprendido entre 1 y 9999	
	      if((Esnumero > 0) && (Esnumero < 10000)){form.tomo.value = Esnumero;}
		  else{
		     alert("ERROR: El Tomo debe estar entre 1 y 9999.");
		     form.tomo.focus();
		     return;		   
	      }		
	   }//end if(Esnumero == false)		 	
   }//end if(tomo!="")
  

   if(val_obra==true && val_autor==true && val_editorial==true && val_ano==true && val_paginas==true && val_ubicacion==true){
	   //alert("entro");
	   form.h_modificar.value = 1;
	   form.action = 'modificar_publicacion.php';
	   form.submit();
   }else{form.h_modificar.value = 0;}
	

	
}//end function ValidarModificar



//---
function ventanaSecundaria (URL){ 
   window.open(URL,"ventana1","width=800,height=600,scrollbars=NO")
//   window.open(URL,"ventana1","width=200,height=200,scrollbars=NO") 
} 