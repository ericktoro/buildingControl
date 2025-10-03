<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	//print $sql;
$script_body='onload="refrescarTablaMantenedorAnexoSubContratoVisar(1)"';	

$contenido.='
			<div class="hero-unit">
			<p>SubContratos / Visar Anexo Sub Contrato</p>
			<center>
			Busqueda: 
			<input type="text" id="busqueda" />
			<button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaMantenedorAnexoSubContratoVisar(1)"><i class="icon-search icon-white"></i> Buscar</button>
			<button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			<br>
			<div id="detalle_visacion" ></div>
			</center>
			</div>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>