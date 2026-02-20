////////////////////////////////////////////////////////////////////////////////
//////////////////////manejo del menu principal ////////////////////////////////
var base = $( 'base' ).attr( 'href' );
//alert(Cookies.get('menu_principal_activo'));

var menu_actual_js ;
// obtenemos el menu activo para pintarlo/mostrarlo
$( document ).ready(function() {
    var jsonObj = JSON.parse(document.getElementById('menu_activo').value);
    menu_actual_js = jsonObj.menu_activo;//alert(menu_actual_js);
    $("#"+jsonObj.menu_activo).show();
});

// mostramos el menu y
// cambiamos el texto del buscador principal

$('.menu_ppal_list').click(function(){
	var este = $(this).text();
      $("#btn_men_0").text(este);
});

$('.menu_ppal_list_index').click(function(){
	var este = $(this).text();
      $("#btn_men_0_index").text(este);
});

$('.menu_ppal_list_index').click(function(){
	var este = $(this).text();
      $("#btn_men_0_index").text(este);
});


$('.menu_ppl_list_gral_todo').click(function(){
	var este = $(this).text();
      $("#btn_gral_todo_0_index").text(este);
});

function set_menu(menu,valor){

    $.post(base+"/modulos/index/ajax/setSession.php",{menu_activo:valor},
        function(data){
            //location.reload(true);
    })
}


function set_menu_redir(menu,valor,redir,busq='Null'){

    if (busq==='Null'){
        params = {menu_activo:valor,tipo:redir};
    }else{
        params = {menu_activo:valor,tipo:redir,busqueda:busq}
    }
    if (redir =='index.php/busqueda/busqueda/delindex/'){
        if (busq==''){
            $("#btn_buscar_gral").html('<span class="glyphicon glyphicon-search"></span>');
            return false;
        }
    }
    $.post(base+"/modulos/index/ajax/setSession.php",params,
        function(data){
            //console.log(data);
            window.location.replace(redir) ;
    })

}


///// Click en el menu de ventana de detalle /////
$(document).on("click", ".menu_detalle_btn", function(event){
                                         // alert(1);
    $(".menu_detalle_btn").removeClass('seleccionado');
    $(this).addClass('seleccionado');
    btn = this.id;
    btn = btn.replace("menu_", "");
    $(".contenido_detalle > div").hide();
    $("#contenido_"+btn).show();
});
$(document).on("click", ".menu_detalle_btn2", function(event){
                                         // alert(1);
    $(".menu_detalle_btn2").removeClass('seleccionado');
    $(this).addClass('seleccionado');
    btn = this.id;
    btn = btn.replace("menu_", "");
    $(".contenido_detalle2 > div").hide();
    $("#contenido_"+btn).show();
});

$(document).on("click", ".menu_detalle_vinc", function(event){                            
    $(".menu_detalle_vinc").removeClass('seleccionado');
    $(this).addClass('seleccionado');
    btn = this.id;
    btn = btn.replace("menu_", "");          
    $(".contenido").hide('slow');
    $("#contenido_"+btn).show('slow');
});

$(document).on("click", ".menu_detalle_vinc1", function(event){                            
    $(".menu_detalle_vinc1").removeClass('seleccionado');
    $(this).addClass('seleccionado');
    btn = this.id;
    btn = btn.replace("menu_", "");          
    $(".contenido").hide('slow');
    $("#contenido_"+btn).show('slow');
});
///// Click en el menu de ventana de relaciones /////
$(document).on("click", ".menu_relaciones_btn", function(event){
    $(".menu_relaciones > span").removeClass('seleccionado');
	$(this).addClass('seleccionado');
    btn = this.id;
    btn = btn.replace("menu_", "");
    $(".contenido_relaciones > div").hide();
    $("#relaciones_"+btn).show();
});
///// Click en el menu de ventana de relaciones princiales/////
$(document).on("click", ".menu_relaciones_principal_btn", function(event){ 
    $(".menu_relaciones_ppl > span").removeClass('seleccionado2');
	$(this).addClass('seleccionado2');
    btn = this.id;
    btn = btn.replace("menu_", "");
});

$(document).on("click", "#btn_buscar_gral", function(event){

       $(this).html('<span class="glyphicon glyphicon-refresh"></span>Buscando');
	   var busq = $('#busq_libre').val();
       var ch_ = $('#btn_men_0_index').html();
       switch(ch_){
    			 case 'Todo' :            set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/delindex/',busq);break;
    			 case 'Doctrina' :        set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadodoctrina/',busq);break;
                 case 'Videoteca' :       set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadovideo/',busq);break;
                 case 'Jurisprudencia' :  set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadojuris/',busq);break;
                 case 'Legislacion' :     set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadolegis/',busq);break;
      }
});

$(document).on("click", "#btn_buscar_gral_arriba", function(event){

       $(this).html('<span class="glyphicon glyphicon-refresh"></span>Buscando');
	   var busq = $('#busq_libre_arriba').val();
       var ch_ = $('#btn_gral_todo_0_index').html();
       switch(ch_){
    			 case 'Todo' :            set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/delindex/',busq);break;
    			 case 'Doctrina' :        set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadodoctrina/',busq);break;
                 case 'Videoteca' :       set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadovideo/',busq);break;
                 case 'Jurisprudencia' :  set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadojuris/',busq);break;
                 case 'Legislacion' :     set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadolegis/',busq);break;
      }
});

$(document).on("keypress", "#busq_libre_arriba", function(e){
 var key = e.which;
 if(key == 13) {
    $('#btn_buscar_gral_arriba').click();
     return false;
  }
})


$(document).on("click", "#btn_buscar_avanzada", function(event){

       $(this).html('<span class="glyphicon glyphicon-refresh"></span>Buscando')
	   var busq = $('#palabra').val();           
       var ch_ = $('#btn_seleccionado').html(); 
       switch(ch_){
    			 case 'Todo' :            set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/delindex/',busq);break;
    			 case 'Doctrina' :        set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadodoctrina/',busq);break;
                 case 'Videoteca' :       set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadovideo/',busq);break;
                 case 'Jurisprudencia' :  set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadojuris/',busq);break;
                 case 'Legislación' :     set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadolegis/',busq);break;
    	 }
});

// este es el menu de arriba
$(document).on("click", ".menu_arriba", function(event){

    btn_click = this.id;
    switch(btn_click){
    	     case 'Todo' : ;break;
    			 case 'menu_p_index' :set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/boletindiario/');break;
    			 case 'menu_p_biblio' :set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/');break;
                 case 'menu_p_serv' :set_menu_redir('menu_activo','','index.php/usuarios/usuario/servicios/');break;
                 case 'menu_p_contac' :set_menu_redir('menu_activo','','index.php/index/index/contactAdmin/');break;
                 case 'menu_p_ayuda' :set_menu_redir('menu_activo','','index.php/usuarios/usuario/ayuda/');break;
                 case 'menu_p_buscar' :set_menu_redir('menu_activo','','index.php');break;
    	 }
})
// este es el menu de boletines
$(document).on("click", ".men_boletin", function(event){

    btn_click = this.id;

    switch(btn_click){
    			 case 'men_sub_boletin_diario' :         set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/boletindiario/');break;
    			 case 'men_sub_boletin_oficial' :        set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/boletinoficial/');break;
                 case 'men_sub_boletin_buenos_aires' :   set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/jurisprudenciabsas/');break;
                 case 'men_sub_boletin_transito' :       set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/boletinoacctransito/');break;
                 case 'men_sub_boletin_laboral' :        set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/derecholaboral/');break;
                 case 'men_sub_boletin_csjn' :           set_menu_redir('menu_activo','men_boletin','index.php/boletines/boletines/semanariocsjn/');break;
    	 }
})
// este es el menu de biblioteca
$(document).on("click", ".men_biblioteca", function(event){

    btn_click = this.id;
    switch(btn_click){
    			 case 'men_sub_biblio_lectura' :   set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/');break;
    			 case 'men_sub_biblio_temas' :     set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/bibliotecatemas/');break;
                 case 'men_sub_biblio_archivo' :   set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/bibliotecaarchivos/');break;
                 case 'men_sub_biblio_busqueda' :  set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/bibliotecabusquedas/');break;
                 case 'men_sub_biblio_alerta' :    set_menu_redir('menu_activo','men_biblioteca','index.php/biblioteca/biblioteca/bibliotecaalerta/');break;
    	 }
})
// este es el menu de buscar todo
$(document).on("click", ".men_buscar_todo", function(event){

    btn_click = this.id;
    switch(btn_click){
    			 case 'men_sub_busqueda_global' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/');break;
    			 case 'men_sub_doctrina' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadodoctrinabd/');break;
                 case 'men_sub_videoteca' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadovideobd/');break;
                 case 'men_sub_jurisprudencia' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadojurisbd/');break;
                 case 'men_sub_legislacion' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadolegisbd/');break;
                 case 'men_sub_modelos' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadomodelo/');break;
                 case 'men_sub_tema' : set_menu_redir('menu_activo','men_buscar_todo','index.php/busqueda/busqueda/resultadotema/');break;
    	 }
})
// este es el menu de agregar docs
$(document).on("click", ".tildebarra", function(event){

        if(recorrertildes() == 1){
            $("#menu_aggr_documento").css("display", "");
        } else {
            $("#menu_aggr_documento").css("display", "none");
        }
     //   console.log(recorrertildes())   ;
});

function recorrertildes(){
    var tildes = 0;
    $(".tildebarra:checkbox:checked").each(function (index) {
       if($(this).is(':checked')){
          tildes = 1;
       }
    });
    return tildes;
 }

 function fechahoy(){
    var hoy = new Date();
    var dd = hoy.getDate();
    var mm = hoy.getMonth()+1; //hoy es 0!
    var yyyy = hoy.getFullYear();
    if(dd<10) {dd='0'+dd}
    if(mm<10) {mm='0'+mm}
    hoy = yyyy+'-'+mm+'-'+dd
    return hoy;
}



$(document).on("click", "#menu_imprimir", function(event){

    var tildes = 0;
    var resenias = [];
    var artNorma = [];
    var normaArtBusqueda = [];
    var norma = [];
    resenias.push('RESENIA');
    artNorma.push('ARTICULONORMA');  
    norma.push('NORMA');  
    normaArtBusqueda.push('ARTICULOS_VINCULADOS');
    $(".tildebarra:checkbox:checked").each(function (index) {
       if($(this).is(':checked')){
            if ($(this).parent().siblings(".ver_detalles_documento").attr( 'tipo' )=='resenia'){
                resenias.push($(this).parent().siblings(".ver_detalles_documento").prop('id'));
            }
            if ($(this).parent().siblings(".ver_detalles_documento").attr( 'tipo' )=='articulonorma'){
                artNorma.push($(this).parent().siblings(".ver_detalles_documento").prop('id'));
            }
            if ($(this).parent().siblings(".ver_detalles_documento").attr( 'tipo' )=='ARTICULOS_VINCULADOS'){    
                normaArtBusqueda.push($(this).parent().siblings(".ver_detalles_documento").prop('id'));
            }
            if ($(this).parent().siblings(".ver_detalles_documento").attr( 'tipo' )=='norma'){    
                norma.push($(this).parent().siblings(".ver_detalles_documento").prop('id'));
            }
       }

    });   
    if (resenias.length > 1){    
        window.open('index.php/busqueda/busqueda/resultadopdf/'+resenias);
    }
    if (artNorma.length > 1){
        window.open('index.php/busqueda/busqueda/resultadopdf/'+artNorma);
    }
    if (normaArtBusqueda.length > 1){
        window.open('index.php/busqueda/busqueda/resultadopdf/'+normaArtBusqueda);
    }
    if (norma.length > 1){
        window.open('index.php/busqueda/busqueda/resultadopdf/'+norma);
    }
})


window.onscroll = function() {myFunction()};

var header = document.getElementById("menu_aggr_documento");
var sticky = header.offsetTop;
var sticky = '200';

function myFunction() {
  if (window.pageYOffset >= sticky) {
    header.classList.add("menu-fixed");
  } else {
    header.classList.remove("menu-fixed");
  }
}
