<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');

$tipomovimiento_id=$_POST['tipomovimiento_id'];

$documento_codigo=$_POST['documento_id']; 

$idProveedor=$_POST['idProveedor'];


	$sql = "SELECT concat(IF(tipomovimiento.tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',tipomovimiento.tipomovimiento_nombre)
			FROM tipomovimiento WHERE tipomovimiento_id='$tipomovimiento_id'";
	$tipomovimiento_nombre=$base8->GetOne($sql);

    $sql = "SELECT tipodocumento.documento_nombre  FROM tipodocumento
 		    WHERE documento_codigo='$documento_codigo'";
 	$documento_nombre=$base10->GetOne($sql);


	$sql="SELECT proveedor_nombre FROM proveedor WHERE  proveedor_id='$idProveedor'";
	$proveedor_nombre=$base9->GetOne($sql);

	//RESCATO LAS VARIABLES DEL FORMULARIO

	if ($_POST["recurso_nombre"]){
	$condicion.=" recurso.recurso_nombre LIKE '%".$_POST['recurso_nombre']."%' AND";
	}
	
	
$contenido.='<form id="form" action="?go=examinadorStockBodega" method="post" >
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">

  			
			<tr height="25">
				<td width="25%" align="left">Recurso: </td>
				<td width="25%" align="left"><input type="text" name="recurso_nombre" id="recurso_nombre" value="'.$_POST["recurso_nombre"].'"/></td>
				<td width="25%" ><input type="submit" id="buscar" class="boton" value="Buscar"/></td>
				<td width="25%" ></td>
				<td align="left"></td>
			  	<td align="left"></td>
			</tr>
            <tr height="25">		
			  	<td align="right" colspan="6"><a href="contenido/logobr/exportaciones/excelExaminadorStockBodega.php?recurso_nombre='.$_POST["recurso_nombre"].'" target="_blank"><img border="0" src="imagenes/xls.png" alt="Exportar a Excel" /></a></td>
			</tr>
			
			</table>
			</form>';
	$contenido.='<fieldset>
			<legend>Examinador de Movimiento Bodega</legend>';
	
	$obras=array(10047,10068,10052,10,1041,10057,10064,10077,10078,10079,10076,10080,10073,10025,1052,10002,10075,10030,10038,10071,10036,10039,1038,10013,10037,10034);

	
	  foreach($obras as $obra){
		
	  $bodega = 0;	  	  

	  $sql="SELECT 
			  `GESPRO`.`proyecto`.proyecto_nombre,
			  LOGOBR.movimientobodegadetalle.recurso_id,
			  LOGABA.recurso.recurso_nombre,
			  MAX(LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
			  MAX(DATE_FORMAT(LOGOBR.movimientobodega.movimientobodega_fecha, '%d-%m-%Y')) AS movimientobodega_fecha,
			  LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
			  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
			  LOGABA.umedida.umedida_corto,
			  (LOGABA.recursoumedida.recursoumedida_factor * LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
			FROM
			  LOGOBR.movimientobodegadetalle
			  INNER JOIN LOGOBR.movimientobodega ON (LOGOBR.movimientobodegadetalle.movimientobodega_id = LOGOBR.movimientobodega.movimientobodega_id)
			  INNER JOIN LOGABA.recurso ON (LOGOBR.movimientobodegadetalle.recurso_id = LOGABA.recurso.recurso_id)
			  INNER JOIN tipomovimiento ON (LOGOBR.movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN LOGABA.umedida ON (LOGOBR.movimientobodegadetalle.umedida_idbase = LOGABA.umedida.umedida_id)
			  INNER JOIN LOGABA.recursoumedida ON (LOGOBR.movimientobodegadetalle.recurso_id = LOGABA.recursoumedida.recurso_id)
			  AND (LOGOBR.movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
			  INNER JOIN `GESPRO`.`proyecto` ON (LOGOBR.movimientobodega.proyecto_id = `GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  `LOGOBR`.`movimientobodega`.proyecto_id = $obra
			GROUP BY `LOGABA`.`recurso`.recurso_id
			HAVING stock > 0
			ORDER BY `LOGABA`.`recurso`.recurso_nombre";
	  $resultado=$base8->Execute($sql);
	  $cantidadregistro=$resultado->RecordCount();
	  $results=$base8->Execute($sql);	
      //print $sql;




$contenido.='<table width="100%" id="theTable" cellpadding="0" cellspacing="0"  >
	
			<tr height="25">
				<th width="20%">Proyecto</th>
				<th width="20%">Recurso Nombre</th>
				<th width="10%">U.M</th>
				<th width="20%">Stock en Bodega</th>
				<th width="20%">Precio Unitario (Ultimo Ingreso)</th>
				<th width="10%">Valorizacion de Stock</th>
				<th  width="20%">Fecha Ultimo Movimiento</th>

				
			</tr>
			</thead>
			<tbody>';
			

			foreach ($results as $result){
			
			$contenido.='<tr height="25">
							
							<td class="total"  align="left">'.$result['proyecto_nombre'].'</td>
							<td class="total"  align="left">'.$result['recurso_nombre'].'</td>
							<td class="total"  align="center">'.$result['umedida_corto'].'</td>
							<td class="total"  align="right">'.formatoNumero2($result['stock'],2).'</td>	
							<td class="total"  align="right">'.formatoNumero($result['preciounitario']).'</td>				
							<td class="total"  align="right">'.formatoNumero($result['stock'] * $result['preciounitario']).'</td>
							<td class="total"  align="right">'.$result['movimientobodega_fecha'].'</td>
							
						</tr>
						';  
				
			$bodega= $bodega + ($result['stock'] * $result['preciounitario']);
			
			$bodegaTotales= $bodegaTotales + ($result['stock'] * $result['preciounitario']);
			
			}
			
  $contenido.='		    <tr height="25">							
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="right"></th>	
							<th class="total"  align="right">Total Bodega: </th>				
							<th class="total"  align="right">'.formatoNumero($bodega).'</th>
							<th class="total"  align="right"></th>							
						</tr>';
						
	  
	  }
	  
	$contenido.='  <tr height="25">							
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="right"></th>	
							<th class="total"  align="right">Total General: </th>				
							<th class="total"  align="right">'.formatoNumero($bodegaTotales).'</th>
							<th class="total"  align="right"></th>							
						</tr>
						</table>';
 $contenido.='
			
	  </fieldset>';
	  
?>