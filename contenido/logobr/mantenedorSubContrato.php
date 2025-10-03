<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	
	//print $sql;
$script_body='onload="refrescarTablaMantenedorSubContrato(1)"';	

$contenido.='<div class="hero-unit">
			<p>Subcontratos</p>
			<center>
			Busqueda: 
			<input type="text" id="busqueda" />
            <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaMantenedorSubContrato(1)"><i class="icon-search icon-white"></i> Buscar</button>
			<button class="btn btn-primary" type="button" id="refrescar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			<br>
			<div id="detalle"></div>
			</center>
			</div>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>