<?php
class ADODB_Pager {
	var $id; 	// unique id for pager (defaults to 'adodb')
	var $db; 	// ADODB connection object
	var $sql; 	// sql used
	var $rs;	// recordset generated
	var $curr_page;	// current page number before Render() called, calculated in constructor
	var $rows;		// number of rows per page
    var $linksPerPage=10; // number of links per page in navigation bar
    var $showPageLinks; 

	var $gridAttributes = 'width=100% border=1 bgcolor=white';
	
	// Localize text strings here
	//var $first = '';
	var $first = '&lt;&lt; Primero';
	//var $prev = '<code>&lt;</code>';
	var $prev = '&lt; Anterior';
	//var $next = '<code>>></code>';
	var $next = 'Siguiente >';
	//var $last = '<code>>|</code>';	
	var $last = '&Uacute;ltimo >>';
	var $moreLinks = '...';
	var $startLinks = '...';
	var $gridHeader = false;
	var $htmlSpecialChars = true;
	var $page = 'P&aacute;gina/s:';
	var $linkSelectedColor = 'red';
	var $cache = 0;  #secs to cache with CachePageExecute()
	
	var $next_p; //página siguiente
	var $cant; //cantidad de registros encontrada
	var $mostrar; // cantidad de registros a mostrar por página
	
	//----------------------------------------------
	// constructor
	//
	// $db	adodb connection object
	// $sql	sql statement
	// $id	optional id to identify which pager, 
	//		if you have multiple on 1 page. 
	//		$id should be only be [a-z0-9]*
	//
	function ADODB_Pager(&$db,$sql,$next_p,$cant,$mostrar,$id = 'adodb', $showPageLinks = false){
		global $PHP_SELF;	
		$curr_page = $id.'_curr_page';
		
		if (empty($PHP_SELF)) $PHP_SELF = htmlspecialchars($_SERVER['PHP_SELF']); // htmlspecialchars() to prevent XSS attacks
		
		$this->sql = $sql; //echo $this->sql; //exit;
		$this->id = $id;
		$this->db = $db;
		$this->showPageLinks = $showPageLinks;
		
		$this->next_p = $next_p; //cambia la lectura del valor ya que lo trae ajax
		$this->cant = $cant; //echo $this->cant; //exit;
		$this->mostrar = $mostrar;
		
	//*********************************************************************
	// Obtener valor de variable $next_p a través de AJAX, en este caso   *
	// por medio de POST                                                  *
	//*********************************************************************
		if(isset($next_p)){$_SESSION[$curr_page] = (integer) $next_p; }
	//*********************************************************************	
		if (empty($_SESSION[$curr_page])) $_SESSION[$curr_page] = 1; ## at first page
		$this->curr_page = $_SESSION[$curr_page];
	}
	
	//---------------------------
	// Display link to first page
	function Render_First($anchor=true){
		global $PHP_SELF;
		if($anchor){
		?>  
			<a href='#' onClick='mueve("<?php echo urlencode($this->sql); ?>","1","<?php echo $this->cant; ?>")' ><?php echo $this->first; ?></a>
		<?php
		}else{print '<span class="bt_inactivo">'.$this->first.'</span>'; }
	}
	
	//--------------------------
	// Display link to next page
	function render_next($anchor=true){
		global $PHP_SELF;
		if($anchor) {
		?>
			<a href='#' onClick='mueve("<?php echo urlencode($this->sql); ?>","<?php echo $this->rs->AbsolutePage() + 1; ?>","<?php echo $this->cant; ?>")'><?php echo $this->next;?></a>
		<?php
		}else{print '<span class="bt_inactivo">'.$this->next.'</span>'; }
	}
	
	//------------------
	// Link to last page
	// for better performance with large recordsets, you can set
	// $this->db->pageExecuteCountRows = false, which disables
	// last page counting.
	function render_last($anchor=true){
		global $PHP_SELF;	
		if(!$this->db->pageExecuteCountRows){return; }		
		if($anchor){
		?>			
			<a href='#' onClick='mueve("<?php echo urlencode($this->sql); ?>","<?php echo $this->rs->LastPageNo(); ?>","<?php echo $this->cant; ?>")' ><?php echo $this->last; ?></a>
		<?php
		}else{print '<span class="bt_inactivo">'.$this->last.'</span>'; }
	}
	
	//---------------------------------------------------
	// original code by "Pablo Costa" <pablo@cbsp.com.br> 
        function render_pagelinks(){
	        global $PHP_SELF;
            $pages        = $this->rs->LastPageNo();
            $linksperpage = $this->linksPerPage ? $this->linksPerPage : $pages;
            for($i=1; $i <= $pages; $i+=$linksperpage){
                if($this->rs->AbsolutePage() >= $i){$start = $i; }
            }
			$numbers = '';
            $end = $start+$linksperpage-1;
			$link = $this->id . "_next_page";
            if($end > $pages) $end = $pages;
						
			if ($this->startLinks && $start > 1) {
				$pos = $start - 1;
				$numbers .= "<a href=$PHP_SELF?$link=$pos>$this->startLinks</a>  ";
            } 
			
			for($i=$start; $i <= $end; $i++) {
                if ($this->rs->AbsolutePage() == $i)
                    $numbers .= "<font color=$this->linkSelectedColor><b>$i</b></font>  ";
                else 
                     $numbers .= "<a href=$PHP_SELF?$link=$i>$i</a>  ";
            
            }
			if ($this->moreLinks && $end < $pages) 
				$numbers .= "<a href=$PHP_SELF?$link=$i>$this->moreLinks</a>  ";
            print $numbers . ' &nbsp; ';
        }
	//---------------------------------------------------	
	// Link to previous page
	function render_prev($anchor=true){
		global $PHP_SELF;
		if($anchor){
		?>
		<a href='#' onClick='mueve("<?php echo urlencode($this->sql); ?>","<?php echo $this->rs->AbsolutePage() - 1; ?>","<?php echo $this->cant; ?>")'>
		<?php echo $this->prev;?></a>
		<?php 
		}else{print '<span class="bt_inactivo">'.$this->prev.'</span>'; }
	}
	
	//--------------------------------------------------------
	// Simply rendering of grid. You should override this for
	// better control over the format of the grid
	// We use output buffering to keep code clean and readable.
	function RenderGrid(){
		global $gSQLBlockRows; // used by rs2html to indicate how many rows to display
		include_once('salida.inc.php');
		ob_start();
		$gSQLBlockRows = $this->rows;
		rs2html($this->rs,$this->db,$this->gridAttributes,$this->gridHeader,$this->htmlSpecialChars);
		$s = ob_get_contents();
		ob_end_clean(); //echo $s; exit;
		return $s;
	}
	
	//-------------------------------------------------------
	// Navigation bar
	// we use output buffering to keep the code easy to read.
	function RenderNav(){
		ob_start();
		if (!$this->rs->AtFirstPage()) {
			$this->Render_First();
			$this->Render_Prev();
		} else {
			$this->Render_First(false);
			$this->Render_Prev(false);
		}
        if ($this->showPageLinks){
            $this->Render_PageLinks();
        }
		if (!$this->rs->AtLastPage()) {
			$this->Render_Next();
			$this->Render_Last();
		} else {
			$this->Render_Next(false);
			$this->Render_Last(false);
		}
		$s = ob_get_contents();
		ob_end_clean();
		return $s;
	}
	
	//-------------------
	// This is the footer
	function RenderPageCount(){
		if(!$this->db->pageExecuteCountRows) return '';
		$lastPage = $this->rs->LastPageNo();
		if($lastPage == -1) $lastPage = 1; // check for empty rs.
		if($this->curr_page > $lastPage){
			$this->curr_page = 1;
		return "Sumarios Encontrados: $this->cant"."&nbsp;-&nbsp;$this->page ".$this->curr_page."/".$lastPage; }
		else{return "Coincidencias: ".$this->cant ." - ".$this->page." ".$this->curr_page."/".$lastPage;}
	}
	
	//-----------------------------------
	// Call this class to draw everything.
	function Render($rows=10){
		global $ADODB_COUNTRECS;
		$this->rows = $rows;
		//if($this->db->dataProvider == 'informix') $this->db->cursorType = IFX_SCROLL;
		$savec = $ADODB_COUNTRECS;
		if ($this->db->pageExecuteCountRows) $ADODB_COUNTRECS = true;
		if ($this->cache){//$rs = &$this->db->CachePageExecute($this->cache,$this->sql,$rows,$this->curr_page);
		}else{
			$rs = &$this->db->PageExecute($this->sql,$rows,$this->curr_page);
			$ADODB_COUNTRECS = $savec;
		}		
		$this->rs = &$rs;
		if(!$rs){
			print "<h3>ERROR AL CONSULTAR: $this->sql</h3>";
			return;
		}
		
		if(!$rs->EOF && (!$rs->AtFirstPage() || !$rs->AtLastPage())){
			$header = $this->RenderNav();
		}else{$header = "&nbsp;"; }
		
		$grid = $this->RenderGrid();
		$footer = $this->RenderPageCount();		
		$this->RenderLayout($header,$grid,$footer);		
		$rs->Close();
		$this->rs = false;
	}
	
	//------------------------------------------------------
	// override this to control overall layout and formating
	function RenderLayout($header,$grid,$footer,$attributes='border=1 bgcolor=beige')
	{
		$na = '<div class="navega">';
		$na.= '<div class="subcolumns">';
		$na.= '<div class="c70l">'.$header.'</div>';
		$na.= '<div class="c30l derecha"><a href="#" class="neoC" onclick="neoConsulta()">Nueva Consulta</a></div>';
		$na.= '</div>';
	
		//$final = '<div class="navega">';
		//$final.= '<div class="arriba">'.$header.' <a href="#" class="neoC" onclick="neoConsulta()">Nueva Consulta</a></div>';
		$final = $na;
		$final.= '<div class="abajo">'.$footer.'</div>';
		$final.= '</div>';
		$final.= $grid;
		
		if($this->mostrar>1 OR $this->cant==1){
			//$final.= '<div class="navega">';
			//$final.= '<div class="arriba">'.$header.' <a href="#" class="neoC" onclick="neoConsulta()">Nueva Consulta</a></div>';
			$final.= $na;
			$final.= '<div class="abajo">'.$footer.'</div></div>';
		}
		echo $final;
	}
}


?>