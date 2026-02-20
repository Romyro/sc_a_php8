// JavaScript Document
function validarUsuario(){
	var parametros = "funcion=verifica";
    ajax = crearInstancia();
	if(ajax){
		ajax.abort();
		var url = "funciones/loguin.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);				
				resp = resp.trim();
				if(resp!=""){
					
					var r = resp.split("@@");
				
					
					var can = r[0];
					var cookie_value = r[1];
					var msg = r[2];
					var judi = r[3]; 
					var ip = r[4]; 
					var creada = r[5];
					
					//can=1; //can=0;
					

				//	cookie_value="Invitado|1SC2|10.0.0.0";
					if(can==0){
						$('menuh').style.display = "none";
						if(judi==1){
							$('EsIp').value = ip; 
							$('apellido').focus();
						}else{$('EsIp').value = ""; }
						
						//$('f1').action = "http://www2.jus.mendoza.gov.ar/corte/interno/cargas/error.php"
						//$('f1').submit();
					} //ip en blanco o vacia o usuario externo. No es del Poder Judicial
					
					if(can>0){//usuario registrado
						if(cookie_value!=""){
							$('menuh').style.display = "block";
							var u = cookie_value.split(" | ");
							$('usu').innerHTML = u[0];
							$('tribunal').innerHTML = u[1];
							$('ip').innerHTML = u[2];
							
							var sln = u[1].length;
							num = u[1].substring((sln-1), sln); 
							if(num=="1"){$('salas').innerHTML = "UNO"; }
							if(num=="2"){$('salas').innerHTML = "DOS"; }
							document.getElementsByTagName("TITLE")[0].text = 'SUPREMA CORTE - SALA ' + num;
							
							if(r[5]==1){$('f1').submit(); }
							
							
						}//(cookie_value!="")
						
					}//(can>0)
					
					
				}//(resp!="")

			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);
		return;
	}else{alert("No se pudo crear la instancia"); }  
}


