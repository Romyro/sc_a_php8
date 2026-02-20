<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<title>Untitled Document</title>



<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:100%;  box-sizing: border-box;}
body{width:90%; margin:0 auto; }

.wrow{
  display: table;
  width: 100%;
 
}



#lateral{
 display:table-cell;
 max-width:27vw !important ;
 background-color:#0FF;
}

.esBotonera, .titSeleccion, #Seleccion_Li, #Seleccion_Sa{
	display: none;
	width:25vw;
	margin:5px auto; 
}

#esRespuesta{
	display:table-cell;
	background-color:#CCC;
}



#h5sel{
  writing-mode: vertical-lr;
  text-orientation: upright;
  background-color:red;
  width:2vw;
  padding:5px 5px;
  display:block
}

#Seleccion_Li div.sel, 
#Seleccion_Sa div.sel {
  padding: 5px 2px;
  border-bottom: 1px dotted #CCCCCC;
  margin-bottom: 2px;
}

.row::after {
  content: "";
  display: table;
  clear: both;
}
::before, ::after {
  box-sizing: inherit;
}


c10, .w10 {
  width: 10%;
}
.c15{width:15%; }
.c65{width:65%; }

.c90, .w90 {
  width: 90%;
}
.c01, .c02, .c03, .c04, .c05, .c06, .c07, .c08, .c09, .c10, .c11, .c12, .c13, .c14, .c15, .c16, .c17, .c18, .c19, .c20, .c21, .c22, .c23, .c24, .c25, .c26, .c27, .c28, .c29, .c30, .c31, .c32, .c33, .c34, .c35, .c36, .c37, .c38, .c39, .c40, .c41, .c42, .c43, .c44, .c45, .c46, .c47, .c48, .c49, .c50, .c51, .c52, .c53, .c54, .c55, .c56, .c57, .c58, .c59, .c60, .c61, .c62, .c63, .c64, .c65, .c66, .c67, .c68, .c69, .c70, .c71, .c72, .c73, .c74, .c75, .c76, .c77, .c78, .c79, .c80, .c81, .c82, .c83, .c84, .c85, .c86, .c87, .c88, .c89, .c90, .c91, .c92, .c93, .c94, .c95, .c96, .c97, .c98, .c99, .c100 {
  float: left;
  margin-top: 3px;
}
</style>
</head>

<body>


<div class="wrow">
    	<div id="lateral">        
        
       	  <div class="esBotonera">
           		<a href="javascript:void(0)" onclick="miniNav()">mi</a>
          </div>
       	  <div class="titSeleccion">Seleccionados: <span id="canSel">0</span></div>
          <h5 id="h5sel">Seleccionados</h5>
          
          <div id="Seleccion_Li" style="">
              
              <div class="sel" id="us21265">
                  <div class="row">
                  	<div class="c90 izq">
                  		<p>
                  			<span class="eti">Inv.: </span>
                 			<span class="usi">21265</span>
                  			<span class="eti"> | Ubi.: </span>
                  			<span class="usu">Sala de Lectura</span>
                  		</p>
                  		<p class="ust">REVISTA DE DERECHO PRIVADO Y COMUNITARIO: PRIVILEGIOS</p>
                  		<p class="usre">
                  			<span class="eti">Revista: </span>
                  			<span class="usre">3 / 2021</span>
                  		</p>
                  	</div>
                  	<div class="c10 cen">
                  		<i class="fas fa-trash-alt">bo</i>
                  	</div>
                  </div>
                  
                  <div class="row pag" id="p21265_717">
                  	<div class="c65 izq"><p class="ustt" title="FAMILIAS - ALIMENTOS.">Familias - alimentos.</p></div>
                    <div class="c20 izq"><span class="eti">P.: </span><span class="usp">717</span></div>
                    <div class="c15 cen"><i class="fas fa-minus-square"></i>-</div>
                  </div>
              
              </div>
              
              
                   
                  
          </div>
          <div id="Seleccion_Sa"></div>
          <div class="esBotonera">
          	<input type="button" onclick="demoFromHTML()" value="Export To PDF">
           </div>
        	<!--
            
            
 
    		<input type="button" onclick="demoFromHTML()" value="Export To PDF" style="width:0vw;" >-->



            <div id="esGuardar"></div><!--id="esGuardar"-->            
        </div><!--id="lateral"-->        
        
        
        <div id="esRespuesta">
          	<div id="Content">
            	<div id="Translation">
                    <h3>The standard Lorem Ipsum passage, used since the 1500s</h3>
                    <p>"Lorem   ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod   tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim   veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea   commodo consequat. Duis aute irure dolor in reprehenderit in voluptate   velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint   occaecat cupidatat non proident, sunt in culpa qui officia deserunt   mollit anim id est laborum."</p>
                    <h3>Section 1.10.32 of "de Finibus Bonorum et Malorum", written by Cicero in 45 BC</h3>
                    <p>"Sed   ut perspiciatis unde omnis iste natus error sit voluptatem accusantium   doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo   inventore veritatis et quasi architecto beatae vitae dicta sunt   explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut   odit aut fugit, sed quia consequuntur magni dolores eos qui ratione   voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum   quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam   eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat   voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam   corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur?   Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse   quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo   voluptas nulla pariatur?"</p>
                    <h3>1914 translation by H. Rackham</h3>
                    <p>"But I must explain to you how all this mistaken idea of denouncing   pleasure and praising pain was born and I will give you a complete   account of the system, and expound the actual teachings of the great   explorer of the truth, the master-builder of human happiness. No one   rejects, dislikes, or avoids pleasure itself, because it is pleasure,   but because those who do not know how to pursue pleasure rationally   encounter consequences that are extremely painful. Nor again is there   anyone who loves or pursues or desires to obtain pain of itself, because   it is pain, but because occasionally circumstances occur in which toil   and pain can procure him some great pleasure. To take a trivial example,   which of us ever undertakes laborious physical exercise, except to   obtain some advantage from it? But who has any right to find fault with a   man who chooses to enjoy a pleasure that has no annoying consequences,   or one who avoids a pain that produces no resultant pleasure?"</p>
                    <h3>Section 1.10.33 of "de Finibus Bonorum et Malorum", written by Cicero in 45 BC</h3>
                    <p>"At vero eos et accusamus et iusto odio dignissimos ducimus qui   blanditiis praesentium voluptatum deleniti atque corrupti quos dolores   et quas molestias excepturi sint occaecati cupiditate non provident,   similique sunt in culpa qui officia deserunt mollitia animi, id est   laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita   distinctio. Nam libero tempore, cum soluta nobis est eligendi optio   cumque nihil impedit quo minus id quod maxime placeat facere possimus,   omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem   quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet   ut et voluptates repudiandae sint et molestiae non recusandae. Itaque   earum rerum hic tenetur a sapiente delectus, ut aut reiciendis   voluptatibus maiores alias consequatur aut perferendis doloribus   asperiores repellat."</p>
                    <h3>1914 translation by H. Rackham</h3>
                    <p>"On the other hand, we denounce with righteous indignation and   dislike men who are so beguiled and demoralized by the charms of   pleasure of the moment, so blinded by desire, that they cannot foresee   the pain and trouble that are bound to ensue; and equal blame belongs to   those who fail in their duty through weakness of will, which is the   same as saying through shrinking from toil and pain. These cases are   perfectly simple and easy to distinguish. In a free hour, when our power   of choice is untrammelled and when nothing prevents our being able to   do what we like best, every pleasure is to be welcomed and every pain   avoided. But in certain circumstances and owing to the claims of duty or   the obligations of business it will frequently occur that pleasures   have to be repudiated and annoyances accepted. The wise man therefore   always holds in these matters to this principle of selection: he rejects   pleasures to secure other greater pleasures, or else he endures pains   to avoid worse pains."</p> 
                    <h3>The standard Lorem Ipsum passage, used since the 1500s</h3>
                    <p>"Lorem   ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod   tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim   veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea   commodo consequat. Duis aute irure dolor in reprehenderit in voluptate   velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint   occaecat cupidatat non proident, sunt in culpa qui officia deserunt   mollit anim id est laborum."</p>
                    <h3>Section 1.10.32 of "de Finibus Bonorum et Malorum", written by Cicero in 45 BC</h3>
                    <p>"Sed   ut perspiciatis unde omnis iste natus error sit voluptatem accusantium   doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo   inventore veritatis et quasi architecto beatae vitae dicta sunt   explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut   odit aut fugit, sed quia consequuntur magni dolores eos qui ratione   voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum   quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam   eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat   voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam   corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur?   Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse   quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo   voluptas nulla pariatur?"</p>
                    <h3>1914 translation by H. Rackham</h3>
                    <p>"But I must explain to you how all this mistaken idea of denouncing   pleasure and praising pain was born and I will give you a complete   account of the system, and expound the actual teachings of the great   explorer of the truth, the master-builder of human happiness. No one   rejects, dislikes, or avoids pleasure itself, because it is pleasure,   but because those who do not know how to pursue pleasure rationally   encounter consequences that are extremely painful. Nor again is there   anyone who loves or pursues or desires to obtain pain of itself, because   it is pain, but because occasionally circumstances occur in which toil   and pain can procure him some great pleasure. To take a trivial example,   which of us ever undertakes laborious physical exercise, except to   obtain some advantage from it? But who has any right to find fault with a   man who chooses to enjoy a pleasure that has no annoying consequences,   or one who avoids a pain that produces no resultant pleasure?"</p>
                    <h3>Section 1.10.33 of "de Finibus Bonorum et Malorum", written by Cicero in 45 BC</h3>
                    <p>"At vero eos et accusamus et iusto odio dignissimos ducimus qui   blanditiis praesentium voluptatum deleniti atque corrupti quos dolores   et quas molestias excepturi sint occaecati cupiditate non provident,   similique sunt in culpa qui officia deserunt mollitia animi, id est   laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita   distinctio. Nam libero tempore, cum soluta nobis est eligendi optio   cumque nihil impedit quo minus id quod maxime placeat facere possimus,   omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem   quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet   ut et voluptates repudiandae sint et molestiae non recusandae. Itaque   earum rerum hic tenetur a sapiente delectus, ut aut reiciendis   voluptatibus maiores alias consequatur aut perferendis doloribus   asperiores repellat."</p>
                    <h3>1914 translation by H. Rackham</h3>
                    <p>"On the other hand, we denounce with righteous indignation and   dislike men who are so beguiled and demoralized by the charms of   pleasure of the moment, so blinded by desire, that they cannot foresee   the pain and trouble that are bound to ensue; and equal blame belongs to   those who fail in their duty through weakness of will, which is the   same as saying through shrinking from toil and pain. These cases are   perfectly simple and easy to distinguish. In a free hour, when our power   of choice is untrammelled and when nothing prevents our being able to   do what we like best, every pleasure is to be welcomed and every pain   avoided. But in certain circumstances and owing to the claims of duty or   the obligations of business it will frequently occur that pleasures   have to be repudiated and annoyances accepted. The wise man therefore   always holds in these matters to this principle of selection: he rejects   pleasures to secure other greater pleasures, or else he endures pains   to avoid worse pains."</p>
           	 	</div>
              </div>
              <hr>
        </div> 
    </div><!-- class="wrow"-->





<script>
$("#h5sel").click(
	function(){
		$("#h5sel").css("display","none");
		$(".esBotonera").css("display","block");
		$(".titSeleccion").css("display","block");
		$("#Seleccion_Li").css("display","block");
		$("#Seleccion_Sa").css("display","block");
		/*$("#lateral").css("width","27vw");
		$("#esRespuesta").css("max-width","73vw");*/
	}
);
	
function miniNav(){
		$("#h5sel").css("display","block");
		$(".esBotonera").css("display","none");
		$(".titSeleccion").css("display","none");
		$("#Seleccion_Li").css("display","none");
		$("#Seleccion_Sa").css("display","none");
}
</script>

</body>
</html>