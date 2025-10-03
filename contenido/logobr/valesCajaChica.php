<?PHP
//$base4->debug= true;

$script_body='onload="refrescarTablaValesCajaChica(1)"';	

$contenido.='<div class="hero-unit">
             <p>Cajas Chicas</p>
             <center>
			 Busqueda:
			 <input type="text" class="cajas_form" id="var2temp" size="20" value="'.$_POST['var2temp'].'">
			 <button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaValesCajaChica(1)"><i class="icon-search icon-white"></i> Buscar</button>
			 <button class="btn btn-primary" type="button" id="limpiar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			
			 <br><br>';
			 			 
$contenido.='<div id="examinador"></div>
			 </center>
			 </div>';

?>