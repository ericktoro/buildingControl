<?
include("../../../lib/config.php");
//$base8->debug=true;
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=excel_prestamos.xls");
header("Pragma: no-cache");
header("Expires: 0");
	
     $idProyecto=$_COOKIE['Obra'];
	 
	
  $sql="SELECT 
		  movimientobodega.movimientobodega_id,
		  movimientobodega.tipomovimiento_id,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  DATE_FORMAT(movimientobodega.movimientobodega_fecha, '%d-%m-%Y') AS movimientobodega_fecha,
		  movimientobodega.movimientobodega_foliodoc,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase) AS cantidad,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_punitario) AS punitario,
		  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase * movimientobodegadetalle.movimientobodegadetalle_punitario) AS precio
		FROM
		  movimientobodega
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
		WHERE
		  movimientobodega.proyecto_id = $idProyecto AND 
		  movimientobodega.tipomovimiento_id = 'SPTM'
		GROUP BY
		  movimientobodega.movimientobodega_id
		ORDER BY
		  movimientobodega.movimientobodega_id ";

  
	//print $sql;
	$resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results2= $base8->GetArray($sql); 
	

	?>


<table width="100%" cellpadding="0" cellspacing="0" border="1">
			<tr>
				<th width="10%">N Registro Sistema</th>
				<th width="5%">Folio</th>
				<th width="10%">Fecha</th>
                <th width="10%">Total</th>
				<th width="30%">Proyecto Destino</th>
                <th width="10%">Estado</th>
				
				
			</tr>
			
<?php 

	foreach ($results2 as $result){	
		
		
		$sql="  SELECT 
				  COUNT(movimientobodega.movimientobodega_id)
				FROM
				  movimientobodega
				  INNER JOIN ".$prefijo."GESPRO.proyecto ON (movimientobodega.proyecto_destinoid = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
				  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
				WHERE
				  movimientobodega.proyecto_id = $idProyecto AND 
				  movimientobodega.tipomovimiento_id = 'EPTM' AND 
				  movimientobodega.movimientobodega_foliodoc = ".$result['movimientobodega_foliodoc']."
				GROUP BY
				  movimientobodega.movimientobodega_id
				ORDER BY
				  movimientobodega.movimientobodega_id";
		$resultadoX=$base8->Execute($sql);
		$estadox=$resultadoX->RecordCount();
		
		if($estadox == 0){ $estado = 'No Ingresado'; }
		if($estadox > 0){ $estado = 'Ingresado'; }
		
		?>
			<tr height="25" >
				<td class="total" align="center"><?=$result['movimientobodega_id'];?></td>	
				<td class="total" align="center"><?=$result['movimientobodega_foliodoc'];?></td>
				<td class="total" align="center"><?=$result['movimientobodega_fecha'];?></td>
				<td class="total" align="right"><?=formatoNumero($result['precio']);?></td>
				<td class="total" align="left"><?=$result['proyecto_nombre'];?></td>
                <td class="total" align="left"><?=$estado;?></td>

					
			</tr>
			
<?php		}
			
?>
			
			
			<tr><td align="center" colspan="6"><?=$cuenta_registros;?> Registros Encontrados</td></tr></table>
<? 


?>
