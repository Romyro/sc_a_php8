<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
class ADODB_Pager {
	var $id; 	// unique id for pager (defaults to 'adodb')
	var $db; 	// ADODB connection object
	var $sql; 	// sql used
	var $rs;	// recordset generated
	var $curr_page;	// current page number before Render() called, calculated in constructor
	var $rows;		// number of rows per page
   // var $linksPerPage=5; // number of links per page in navigation bar
    var $showPageLinks; 
	
	//var $gridAttributes = 'width=100% border=1 bgcolor=white';
	
	// Localize text strings here
	//var $first = '<code>|&lt;</code>';
	var $first = '<i class="fa-solid fa-angles-left"></i> <span class="boteti">Primero</span>';
	var $prev = '<i class="fa-solid fa-chevron-left"></i> <span class="boteti">Anterior</span>';
	var $next = '<span class="boteti">Siguiente</span> <i class="fa-solid fa-chevron-right"></i>';
	var $last = '<span class="boteti">&Uacute;ltimo</span> <i class="fa-solid fa-angles-right"></i>';
	var $moreLinks = '...';
	var $startLinks = '...';
	var $gridHeader = false;
	var $htmlSpecialChars = true;
	var $page = 'P&aacute;gina';
	var $linkSelectedColor = 'red';
	var $cache = 0;  #secs to cache with CachePageExecute()
	
	
	var $next_p;
	var $total;
	var $mostrar;
	
	//----------------------------------------------
	// constructor
	//
	// $db	adodb connection object
	// $sql	sql statement
	// $id	optional id to identify which pager, 
	//		if you have multiple on 1 page. 
	//		$id should be only be [a-z0-9]*
	//
	function ADODB_Pager(&$db,$sql,$next_p,$total,$mostrar,$id = 'adodb', $showPageLinks = false) {
	//echo "sql<br>".$sql; exit;
		global $PHP_SELF;
	
		$curr_page = $id.'_curr_page';
		if (empty($PHP_SELF)) $PHP_SELF = htmlspecialchars($_SERVER['PHP_SELF']); // htmlspecialchars() to prevent XSS attacks
		
		$this->sql = $sql;
		$this->id = $id;
		$this->db = $db;
		$this->showPageLinks = $showPageLinks;
		
		$this->next_p = $next_p;
		$this->total = $total;
		$this->mostrar = $mostrar; //$next_page = $id.'_next_page';			
		
		
		//*********************************************************************
		// Obtener valor de variable $next_p a través de AJAX, en este caso   *
		// por medio de POST                                                  *
		//*********************************************************************
		if(isset($next_p)){$_SESSION[$curr_page] = (integer) $next_p; }
		//*********************************************************************	
		if (empty($_SESSION[$curr_page])) $_SESSION[$curr_page] = 1; ## at first page
		//$this->curr_page = $_SESSION[$curr_page];
		$this->curr_page = $_SESSION[$curr_page];
		
	}
	
	//---------------------------
	// Display link to first page
	function Render_First($anchor=true){
		global $PHP_SELF;
		if ($anchor) {
		?>
			<button class="btn" onClick='buscar("1","<?php echo $this->total; ?>","<?php echo $this->mostrar; ?>")'><?php echo $this->first; ?></button>
		<?php
		} else { ?> <button class="btn"  disabled="disabled"><?php echo $this->first; ?></button> <?php	}
	}
	
	//--------------------------
	// Display link to next page
	function render_next($anchor=true){	
		global $PHP_SELF;
		if ($anchor) {
		?>
			<button class="btn" onClick='buscar("<?php echo $this->rs->AbsolutePage() + 1; ?>","<?php echo $this->total; ?>","<?php echo $this->mostrar; ?>")'><?php echo $this->next;?></button>            
		<?php
		} else { ?> <button class="btn"  disabled="disabled"><?php echo $this->next;?></button> <?php }		
			
	}
	
	//------------------
	// Link to last page
	// 
	// for better performance with large recordsets, you can set
	// $this->db->pageExecuteCountRows = false, which disables
	// last page counting.
	function render_last($anchor=true){		
		global $PHP_SELF;
	
		if (!$this->db->pageExecuteCountRows) return;
		
		if ($anchor) {
		?>
        	<button class="btn" onClick='buscar("<?php echo $this->rs->LastPageNo() ?>","<?php echo $this->total; ?>","<?php echo $this->mostrar; ?>")'><?php echo $this->last;?></button>
		<?php
		} else {
		?>
			<button class="btn" disabled="disabled"><?php echo $this->last;?></button>
        <?php
		}
	}
	
	
	// Link to previous page
	function render_prev($anchor=true){
		global $PHP_SELF;
		if ($anchor) {
	?>
    	<button class="btn" 
        onClick='buscar("<?php echo $this->rs->AbsolutePage() - 1 ?>","<?php echo $this->total; ?>","<?php echo $this->mostrar; ?>")' ><?php echo $this->prev;?></button>		
	<?php 
		} else {
	?>
    	<button class="btn"  disabled="disabled"><?php echo $this->prev;?></button>		
	<?php 
		}
		
	}
	
	//--------------------------------------------------------
	// Simply rendering of grid. You should override this for
	// better control over the format of the grid
	//
	// We use output buffering to keep code clean and readable.
	
	function RenderGrid(){	
		global $gSQLBlockRows; // used by rs2html to indicate how many rows to display
		include('formato.inc.php');
		ob_start();
		$gSQLBlockRows = $this->rows;
		//echo  $gSQLBlockRows."<hr>".$this->rs; exit;
		//rs2html($this->rs,$this->gridAttributes,$this->gridHeader,$this->htmlSpecialChars);
		$p = rs2html($this->rs,$this->htmlSpecialChars); 
		$s = ob_get_contents();
		ob_end_clean();
		return $p; exit;
		//return $s;
	}
	
	//-------------------------------------------------------
	// Navigation bar
	//
	// we use output buffering to keep the code easy to read.
	function RenderNav() {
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
		//echo '<div class="pp">'.$s.'</div>'; exit;
		return $s;
	}
	
	//-------------------
	// This is the footer
	function RenderPageCount()
	{
		if (!$this->db->pageExecuteCountRows) return '';
		$lastPage = $this->rs->LastPageNo();
		if ($lastPage == -1) $lastPage = 1; // check for empty rs.
		if ($this->curr_page > $lastPage) $this->curr_page = 1;
		return "<font size=-1>$this->page ".$this->curr_page."/".$lastPage."</font>";
	}
	
	//-----------------------------------
	// Call this class to draw everything.
	function Render($rows=5){
		global $ADODB_COUNTRECS;
	
		$this->rows = $rows;  //echo $rows; exit;		
		$savec = $ADODB_COUNTRECS;
		if ($this->db->pageExecuteCountRows) $ADODB_COUNTRECS = true;
		//if ($this->cache)
			//$rs = &$this->db->CachePageExecute($this->cache,$this->sql,$rows,$this->curr_page);
		//else
		$rs = &$this->db->PageExecute($this->sql,$rows,$this->curr_page);
			
		$ADODB_COUNTRECS = $savec;
		
		$this->rs = &$rs;
		if (!$rs) {
			print "<h3>Error en consulta: $this->sql</h3>";
			return;
		}
		
		if (!$rs->EOF && (!$rs->AtFirstPage() || !$rs->AtLastPage())) 
			$header = $this->RenderNav();
		else
			$header = "&nbsp;";
		//echo $header ."<hr>Total: ".$this->total.'<br>'; 
		$grid = $this->RenderGrid(); //echo $grid; exit;
		$footer = $this->RenderPageCount();// echo $footer; exit;
		
		$this->RenderLayout($header,$grid,$footer);
		
		$rs->Close();
		$this->rs = false;
	}
	
	//------------------------------------------------------
	// override this to control overall layout and formating
	function RenderLayout($header,$grid,$footer){	
				
		$encabezado = '<div class="row navegadorReg">';
			$encabezado.= '<div class="c60"> '.$header.' </div>';
			$encabezado.= '<div class="c40 der"><button onclick="volverConsulta()" class="btn" >';
			$encabezado.= '<i class="fa-solid fa-magnifying-glass" style="margin: 0 10px;"></i> Nueva Consulta </button>&nbsp;</div>';
		$encabezado.= '</div>';
		$encabezado.= '<div class="row infoReg">';
			$encabezado.= '<div class="c100">';
			$encabezado.= 'Total de Sumarios Encontrados: '.$this->total;
			$encabezado.= ' - '.$footer.'</div>';
		$encabezado.= '</div>';
	
		echo utf8_encode($encabezado.'<div class="task todasfichas">'.$grid.'</div>'.$encabezado);
	}
}


?>