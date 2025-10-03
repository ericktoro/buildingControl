<?php
//$base8->debug=true;
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$idProyecto=$_COOKIE['Obra'];
	$fechaActual=date('Y-m-d');

$script_body='onload="refrescarTablaPrestamosNoIngresados(1)"';


$contenido.='
			 <div class="hero-unit">
			 <p>Prestamos</p>';
$contenido.='
			<input type="hidden" id="idUsuario" value="'.$nombreUsuario.'">
			';

$contenido.='<div id="prestamosNoIngresados" ></div>
			 </div>';

?>