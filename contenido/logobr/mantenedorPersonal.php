<?PHP
//$base4->debug= true;

$script_body='onload="refrescarTablaMantenedorPersonal(1)"';	

$contenido.='<div class="hero-unit">
             <p>Mantenedor del Personal</p>
             <center>
             <div id="mantenedor">
			 Busqueda:
			 <input type="text" class="cajas_form" id="var2temp" size="20" value="'.$_POST['var2temp'].'">
			 <button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaMantenedorPersonal(1)"><i class="icon-search icon-white"></i> Buscar</button>
			 <button class="btn btn-primary" type="button" id="limpiar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			 <br><br>
			 </div>';
			 			 
$contenido.='<div id="examinador"></div>
			 </center>
			 </div>';

?>