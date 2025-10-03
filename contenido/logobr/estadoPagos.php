<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');	
	
	$sql="DELETE FROM estadopagotemp WHERE usuario_id = '$nombreUsuario'";
    $base8->Execute($sql);
	
	//print $sql;
$script_body='onload="refrescarTablaSubContratos3(1); Cargar_Fechas_Reportes()"';	

$contenido.='
			<div class="hero-unit">
			<p>Regularizaciones</p>
			<center>
			Busqueda: 
			<input type="text" placeholder="Nombre Regularizacion" id="busqueda" />
			<button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaSubContratos3(1)"><i class="icon-search icon-white"></i> Buscar</button> 
			<button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button> 
			<br> 
			<div id="detalle" ></div>
			<br>
			<div id="detalleSubContrato" ></div>
			 </div>';

?>
