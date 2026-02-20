// JavaScript Document

function numInventario(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_funciones.php?funcion=numInventario";
		//alert(url);		
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eNumInventario;
		XMLHttp.send(null)		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function eNumInventario(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.form.inventario.value=resp;
	}
}

function ingresarAutores(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_funciones.php?funcion=numInventario";
		//alert(url);		
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eNumInventario;
		XMLHttp.send(null)		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function eIngresarAutores(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.form.inventario.value=resp;
	}
}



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


function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}


function validarCargar(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var validar;
		var inventario = document.form.inventario.value;
		var tipo = document.form.tipo.options[form.tipo.selectedIndex].value;
		var titulo = document.form.titulo.value;
		if(titulo==""){
			validar=false;
			alert("ERROR: Ingresar Título.");
			form.titulo.focus();
			return;
		}else{
			validar=true;
			var autor=document.form.autor.value;
			if(autor=="" && (tipo=="libro"||tipo=="revista")){
				validar=false;
				alert("ERROR: Ingresar Autor/es.");
				form.autor.focus();
				return;
			}else{
				validar=true;
				var editorial = document.form.editorial.value;
				if(editorial==""){
					validar=false;
					alert("ERROR: Ingresar Editorial.");
					form.editorial.focus();
					return;
				}else{
					validar=true;
					var ano = document.form.ano.value;
					if(ano==""){
						validar=false;
						alert("ERROR: Ingresar Año de Edición.");
						form.ano.focus();
						return;
					}else{
						
						//Verificar que ano sea un número y si tiene puntos que lo saque
						var Esnumero;
						Esnumero=Numero(ano);
						miFechaActual= new Date();
						aa_actual = miFechaActual.getFullYear();
						if(Esnumero == false){
							val_ano = false;
							alert("ERROR: Año debe ser un número entre 1900 y " + aa_actual);
							form.ano.focus();
							return;
						}else{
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
						
									
						
						validar=true;
						var paginas = document.form.paginas.value;
						if(paginas==""){
							validar=false;
							alert("ERROR: Ingresar Cantidad de Páginas.");
							form.paginas.focus();
							return;
						}else{
							//
							//Verificar que ano sea un número y si tiene puntos que lo saque
							var Esnumero;
							Esnumero=Numero(paginas);
							if(Esnumero == false){
								validar=false;
								alert("ERROR: Cantidad de Páginas Debe ser un número mayor que 1.");
								form.paginas.focus();
								return;
							}else{
								//Si es número debe estar comprendido entre 1900 y el actual	
								if(Esnumero > 0){
									validar=true;
									form.paginas.value = Esnumero;
								}else{
									alert("ERROR: Cantidad de Páginas Debe ser un número mayor que 1.");
									form.paginas.focus();
									return;		   			   
								}		
							}//end if(Esnumero == false)
							//
							validar=true;
							var ubicacion = document.form.ubicacion.value;
							if(ubicacion==""){
								validar=false;
								alert("ERROR: Ingresar Ubicación.");
								form.ubicacion.focus();
								return;
							}else{
								validar=true;
								var unidades = document.form.unidades.value;
								if(unidades==""){
									validar=false;
									alert("ERROR: Ingresar Cantidad de Unidades.");
									form.unidades.focus();
									return;
								}else{
									validar=true;
									
									//
									//Verificar que sea un número y si tiene puntos que lo saque
									var Esnumero;
									Esnumero=Numero(unidades);
									if(Esnumero == false){
										validar=false;
										alert("ERROR: Cantidad de Ejemplares Debe ser un número mayor que 1.");
										form.unidades.focus();										
										return;	
									}else{
										//Si es número debe estar comprendido entre 1900 y el actual	
										if(Esnumero > 0){
											validar=true;
											form.unidades.value = Esnumero;
										}else{
											alert("ERROR: Cantidad de Ejemplares Debe ser un número mayor que 1.");
											form.unidades.focus();
											return;		   			   
										}		
									}//end if(Esnumero == false)
									//								
								}
							}
						}
					}
				}
			}
		}
		//alert(validar);
		if(validar==true){
			form.submit();
		}else{alert("ERROR: Cierre el programa y vuelva intentar.")}
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}

function eGrabarEjemplar(){
	var resp;	
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		alert(resp);		
	}
}


function valInventario(){
	var inventario = form.inventario.value;
	if(inventario==""){
		validar=false;
		alert("ERROR: Ingresar Inventario.");
		form.inventario.focus();
		return;
	}else{		
		esNum=Numero(inventario);
		//alert(esNum);
		if(esNum==false){
			validar=false;
			alert("ERROR: Inventario Debe Ser Igual o Mayor a 1.");
			form.inventario.focus();
			return;
		}else{form.submit();}
	}

}

function valBuscar(){
	var obra = form.obra.value;
	var tema = form.tema.value;
	var autor = form.autor.value;
	var inventario = form.inventario.value;
	var invEsNumero = Numero(inventario);
	if(invEsNumero == false && inventario!=""){
		alert("ERROR: Ingresar Un Número Válido.");
		form.inventario.focus();
		return;
	}
	
	if(obra=="" && tema=="" && autor=="" && inventario==""){
		//validar=false;
		alert("ERROR: Ingresar algún dato.");
		form.obra.focus();
		return;
	}else{
		XMLHttp = crearInstancia();
		if(XMLHttp){
		url="funciones/php_funciones.php?obra=" + obra + "&tema=" + tema + "&autor=" + autor + "&inventario=" + inventario + "&funcion=buscarObra";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBuscarObra;
		XMLHttp.send(null)
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	}	
}

function eBuscarObra(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var sqlObra = vect[1];
		var sqlTema = vect[2];
		var sqlAutor = vect[3];
		var sqlInventario = vect[4];
		//alert(resp);
		if(valor==0){
			var mensaje = "NO EXISTEN COINCIDENCIAS.";				
			alert(mensaje);
			form.obra.value="";
			form.tema.value="";
			form.autor.value="";
			form.inventario.value="";
			form.sqlObra.value="";
			form.sqlTema.value="";
			form.sqlAutor.value="";
			form.sqlInventario.value="";
			//document.getElementById("respuesta").innerHTML=mensaje;//			
			form.obra.focus();
		}
		else{
			form.sqlObra.value=sqlObra;
			form.sqlTema.value=sqlTema;
			form.sqlAutor.value=sqlAutor;
			form.sqlInventario.value=sqlInventario;
			form.action='buscar_resultado.php';
			form.submit();
			
		}
	}
}

function valAceptar(){	
	var id_ejemplar = form.id_ejemplar.value;
	var inventario = form.inventario.value;	
	var validar;
	
	if(id_ejemplar=="" || inventario==""){
		validar=false;		
		alert("ERROR GRAVE. CIERRE EL PROGRAMA.");
		return;
	}
	var fecha = form.fecha.value;
	
	var apellido = form.apellido.value;
	var nombre = form.nombre.value;
	var cargo = form.cargo.value;
	var telefono = form.telefono.value;
	var domicilio = form.domicilio.value;
	
	if(apellido=="" && nombre=="" && cargo=="" && telefono=="" && domicilio==""){
		validar=false;
		alert("ERROR: Ingresar Algún Dato.");
		form.apellido.focus();
		return;
	}
	if(apellido==""){
		validar=false;
		alert("ERROR: Ingresar Apellido.");
		form.apellido.focus();
		return;
	}else{
		validar=true;
		if(nombre==""){
			validar=false;
			alert("ERROR: Ingresar Nombre.");
			form.nombre.focus();
			return;
		}else{
			validar=true;
			if(cargo==""){
				validar=false;
				alert("ERROR: Ingresar Cargo.");
				form.cargo.focus();
				return;
			}else{
				validar=true;
				if(telefono==""){
					validar=false;
					alert("ERROR: Ingresar Telefono");
					form.telefono.focus();
					return;
				}else{
					var numero = esNumero(telefono);
					if(numero==false){
						validar=false;
						alert("ERROR: Ingresar Un Número.");
						form.telefono.focus();
						return;
					}else{
						validar=true;
						if(domicilio==""){
							validar=false;
							alert("ERROR: Ingresar Domicilio.");
							form.domicilio.focus()
							return;
						}else{validar=true;}
					}					
				}
			}
		}
	}
	if(validar==true){
		XMLHttp = crearInstancia();
		url="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&inventario=" + inventario + "&apellido=" + apellido + "&nombre=" + nombre + "&cargo=" + cargo + "&telefono=" + telefono + "&domicilio=" + domicilio + "&fecha= " + fecha + "&funcion=insertPrestamos";		
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eInsertPrestamos;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}
	
function eInsertPrestamos(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		if(resp==1){
			resp = "<br>PR&Eacute;STAMO REGISTRADO EN EL SISTEMA<br>";
			resp = resp + "<hr>";
			document.getElementById("respuesta").innerHTML=resp;
			form.action='reciboprestamo.php'; 
			form.target='_blank';
			form.aceptar.style.visibility="hidden"; 
			form.cancelar.style.visibility="hidden"; 
			form.submit();
		}
		if(resp==0){alert(resp);}		
	}
}	


function esNumero(numero){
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