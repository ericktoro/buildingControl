<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="  SELECT p.partida_nombre, pp.presupuestopartida_id 
			FROM presupuestopartida AS pp 
			JOIN partida AS p ON pp.partida_id = p.partida_codigo
			JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
			WHERE pr.proyecto_codigo = '$idProyecto' 
	        AND presupuesto_version = (SELECT
			MAX(presupuesto_version) FROM presupuesto  WHERE
			proyecto_codigo = '$idProyecto')
	        ORDER BY p.partida_nombre ";		
		$menu_partidas = $base4->Execute($sql);	
	
	
	//print $sql;
$script_body='onload="refrescarTablaSubContratos(1); Cargar_Fechas_Reportes(); "';	

$contenido.='
            <div class="hero-unit">
			<p>Regularizaciones</p>
			<center>
			 Busqueda: 
		     <input type="text" id="busqueda" />
			 <button class="btn btn-primary" id="buscar" type="button" onclick="refrescarTablaSubContratos(1)"><i class="icon-search icon-white"></i> Buscar</button>
			 <button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			 <br>
			 <div id="detalle"></div>
			';

$contenido.='<br>
             <div id="detalleSubContrato" ></div>
             </center>
			 </div>';

?>