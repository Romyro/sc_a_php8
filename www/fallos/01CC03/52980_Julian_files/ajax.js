////////////////////////////////////////////////////////////////////////////////

var Ajax = function(name) {

    this.name = name;
    this.resultado;
    this.elemento;

    this.post = function (modelos,params){
        for (var key in params) {
            modelos['__param_'+key] = params[key];
        }
        f = arguments[2];
        el = arguments[3];
        ele = arguments[4];
        // si el no es 1,2,3,4 entonces no es una lista el retorno
        if (el != undefined ){
            if (! isInArray(el, [1,2,3,4])) {
                //ajax.post(modelos,params,'legislegis.lista',tipo,elemento);
                modelos['__param_elemento_a_actualizar'] = el;
            }
        }
        $.post(base+'modulos/index/ajax/ajax.php',modelos,
            function(data){
              var o = this.data.split('&');
                for(var i = 0; i < o.length; i++) {
                   // Trim the excess whitespace.
                   o[i] = o[i].replace(/^\s*/, "").replace(/\s*$/, "");
                   var y = o[i].split('='); // alert( y[0]  );
                   if (y[0]=='__param_elemento_a_actualizar'){
                      el = y[1];
                   }

                }
							
              if ( f != undefined ){
                if ( f === 'update' ){ // alert(el );
                    window[f].call(undefined,data,el );
                }else{
                    var n = f.indexOf('.');
                    if (n == -1){
                        window[f].call(undefined,data);
                    }else{
						var objetos = f.split('.');
                        window[objetos[0]][objetos[1]](el ,ele);
                    }
                }
              }return false;
            }
        )
    }
    this.console = function (){
        console.log(this.resultado);
    }

    this.data = function(){

    }

};
function update(data,el){
    //console.log(data);
    //var ele = document.getElementById(el);
    //console.log(ele);
    $("#"+el).html(data);
}


/////////
var ajax = new Ajax("Campeon");



////////////////////////////


function stringtoObj(str){

    var obj = {};
    var selchbox = [];
    var str_array = str.split('&');
    var encontrado_array = false;

    for(var i = 0; i < str_array.length; i++) {
       // Trim the excess whitespace.
       str_array[i] = str_array[i].replace(/^\s*/, "").replace(/\s*$/, "");

       var str_aux = str_array[i].split('=');

       // array that will store the value of selected checkboxes
       var n = str_aux[0].indexOf("%5B%5D");
       if ( n != -1 ){
            encontrado_array = true;
            nombre =  str_aux[0];
            selchbox.push(str_aux[1]);
            z = nombre.replace("%5B%5D", "");
       }else{
            obj[str_aux[0]]= (str_aux[1]);
       }

    }
    if (encontrado_array == true){
        obj[z]= selchbox;
    }    
    return obj;
}

function isInArray(value, array) {
  return array.indexOf(value) > -1;
}


////////////////////////////////////////////////////////////////////////////////




