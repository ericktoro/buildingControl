<?php
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];

$script_body='onload="refrescarTablaVisarMovimientoBodega(1)"';	

$contenido.='
<div class="hero-unit">
			<p>Visar Movimientos Bodega</p>
			<center>
            Folio  : 
	        <input type="text" id="folio"/>
	        <button class="btn btn-primary" type="button" onclick="refrescarTablaVisarMovimientoBodega(1)"><i class="icon-search icon-white"></i> Buscar</button>
			<br>
			<div id="tabla_visar">
			</div>
';
?>