<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
	
$fechaActual=date('Y-m-d');

$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_codigo = '$idProyecto' AND proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);

//$script_body='onload="fechasValida(); refrescarTablaObrasInfCopre()"';
$script_body='onload="refrescarTablaMantenedorMaterPartidas(1); fechasValida()"';

$contenido.='<div class="hero-unit">
			<p>Mantenedor de Movimientos de Bodegas</p>';

$contenido.='<center>

			<input name="folio" type="text" id="folio">
			<button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaMantenedorMaterPartidas(1)"><i class="icon-search icon-white"></i> Buscar</button>
			<button class="btn btn-primary" type="button" id="limpiar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
		    ';
$contenido.='<div id="detalle"></div>
			</div>';

?>