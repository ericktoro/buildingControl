<?PHP
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informeBodega.xls");
header("Pragma: no-cache");
header("Expires: 0");

	
	$fechaActual=date('Y-m-d');

$tipomovimiento_id=$_POST['tipomovimiento_id'];

$documento_codigo=$_POST['documento_id']; 

$idProveedor=$_POST['idProveedor'];


	$sql = "SELECT concat(IF(tipomovimiento.tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',tipomovimiento.tipomovimiento_nombre)
			FROM tipomovimiento WHERE tipomovimiento_id='$tipomovimiento_id'";
	$tipomovimiento_nombre=$base8->GetOne($sql);

    $sql = "SELECT tipodocumento.documento_nombre  FROM finanzas.tipodocumento
 		    WHERE documento_codigo='$documento_codigo'";
 	$documento_nombre=$base10->GetOne($sql);


	$sql="SELECT proveedor_nombre FROM proveedor WHERE  proveedor_id='$idProveedor'";
	$proveedor_nombre=$base9->GetOne($sql);

	//RESCATO LAS VARIABLES DEL FORMULARIO

	if ($_GET["recurso_nombre"]){
	$condicion.=" recurso.recurso_nombre LIKE '%".$_GET['recurso_nombre']."%' AND";
	}
	
	

	
	
	$obras=array(10047,10068,10052,10,1041,10057,10064,10077,10078,10079,10076,10080,10073,10025,1052,10002,10075,10030,10038,10071,10036,10039,1038,10013,10037,10034);

	
	  foreach($obras as $obra){
		
	  $bodega = 0;	  	  

	  $sql="SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  MAX(".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
			  MAX(DATE_FORMAT(".$prefijo."LOGOBR.movimientobodega.movimientobodega_fecha, '%d-%m-%Y')) AS movimientobodega_fecha,
			  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
			  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  (".$prefijo."LOGABA.recursoumedida.recursoumedida_factor * ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
			FROM
			  ".$prefijo."LOGOBR.movimientobodegadetalle
			  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  AND (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
			  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (".$prefijo."LOGOBR.movimientobodega.proyecto_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $obra
			GROUP BY `".$prefijo."LOGABA`.`recurso`.recurso_id
			HAVING stock > 0
			ORDER BY `".$prefijo."LOGABA`.`recurso`.recurso_nombre";
	  $resultado=$base8->Execute($sql);
	  $cantidadregistro=$resultado->RecordCount();
	  $results=$base8->Execute($sql);	
      //print $sql;


$contenido.='<table width="100%" id="theTable" cellpadding="0" cellspacing="0" border="1"  >
	
			<tr height="25">
				<th width="5%">Proyecto</th>
				<th width="10%">Recurso Nombre</th>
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
						</tr>
						';

	  
	  }
	  
	 $contenido.=' <tr height="25">							
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="left"></th>
							<th class="total"  align="right"></th>	
							<th class="total"  align="right">Total General: </th>				
							<th class="total"  align="right">'.formatoNumero($bodegaTotales).'</th>
							<th class="total"  align="right"></th>							
						</tr>
						</table> ';
	  
	  print $contenido;
?>