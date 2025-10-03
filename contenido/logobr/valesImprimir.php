<?PHP
//$base4->debug= true;

$script_body='onload="refrescarTablaValesImprimir(1); fechasValida()"';	

$contenido.='<div class="hero-unit">
			<p>Vales</p>
			<center>

			 Folio / O.C.:
			 <input type="text" class="cajas_form" id="var2temp" size="20" value="'.$var2temp.'">
			 
			
			 Desde: 
				<input name="start_date" id="start_date" onkeydown="return false" value="'.$start_date.'"/> Hasta: 
				<input name="end_date" id="end_date" onkeydown="return false" value="'.$end_date.'"/>
			    <button class="btn btn-primary" type="button" onclick="refrescarTablaValesImprimir(1)"><i class="icon-search icon-white"></i> Buscar</button>';
			 			 
$contenido.='<div id="examinador"></div>
             </center>
             </div>';



?>