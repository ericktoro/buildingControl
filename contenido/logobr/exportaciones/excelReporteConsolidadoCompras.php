<?php

	
	include('../../../lib/config.php');
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=examinadorOrdenCompraConsolidado.xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	
	$proveedor = $_REQUEST['proveedor'];
	$orden = $_REQUEST['orden'];
	$idProyecto = $_REQUEST['proyecto'];
	
	if(!empty($proveedor))
	{
		$sqlproveedor = " AND proveedor_nombre like '%".$proveedor."%'";
	}
	
	if(!empty($orden))
	{
		$sqlorden = " AND `ordencompra`.ordencompra_id = $orden";
	}
	
	$proveedor = $_REQUEST['proveedor'];
	$orden = $_REQUEST['orden'];
	session_start();
	$idProyecto=$_COOKIE['Obra'];
	if(!empty($proveedor))
	{
		$sqlproveedor = " AND proveedor_nombre like '%".$proveedor."%'";
	}
	
	if(!empty($orden))
	{
		$sqlorden = " AND `ordencompra`.ordencompra_id = $orden";
	}

	
	$sql="
			SELECT 
				  COUNT(detallecotizacion.material_id) AS cantidad,
				  detallecotizacion.material_id,
				  SUM(detallecotizacion.detallecotizacion_cantidad) AS detallecotizacion_cantidad,
				  umedida.umedida_corto,
				  recurso.recurso_nombre,
				  (detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento) as detallecotizacion_precio,
				  detallecotizacion.detallesolicitudmaterial_id,
				  detallecotizacion.detallecotizacion_cantidadarriendo,
				  `ordencompra`.ordencompra_id,
				  DATE_FORMAT(`ordencompra`.ordencompra_fecha,'%d-%m-%Y') as ordencompra_fecha,
				  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
				  CONCAT(`".$prefijo."logistica`.`proveedor`.proveedor_rut,'-',`".$prefijo."logistica`.`proveedor`.proveedor_dv) AS rut_proveedor,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
				  (detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento) * SUM(detallecotizacion.detallecotizacion_cantidad) as total,
				  `moneda`.moneda_signo,
				   moneda.moneda_id,
				   `ordencompra`.ordencompra_pago,
				   formapago.formapago_nombre
				FROM
				  detallecotizacion
				  INNER JOIN detalleprocesocompra ON (detallecotizacion.detallecotizacion_id = detalleprocesocompra.detallecotizacion_id)
				  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
				  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
				  INNER JOIN `ordencompra` ON (detallecotizacion.cotizacion_id = `ordencompra`.cotizacion_id)
				  INNER JOIN `cotizacion` ON (`ordencompra`.cotizacion_id = `cotizacion`.cotizacion_id)
				  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`cotizacion`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
				  INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (detalleprocesocompra.detallesolicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
				  INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
				  INNER JOIN `moneda` ON (`cotizacion`.moneda_id = `moneda`.moneda_id)
				  INNER JOIN formapago ON (cotizacion.formapago_id = formapago.formapago_id)
				WHERE
				  detalleprocesocompra.detalleprocesocompra_estado = 0 AND `proyecto`.proyecto_codigo = $idProyecto AND
				  ordencompra.ordencompra_estado = 0
				  $sqlproveedor
				  $sqlorden
				GROUP BY
				  detallecotizacion.material_id,
				  umedida.umedida_corto,
				  recurso.recurso_nombre,
				  detallecotizacion.detallecotizacion_precio,
				  detallecotizacion.detallecotizacion_descuento,
				  detallecotizacion.detallesolicitudmaterial_id,
				  detallecotizacion.detallecotizacion_cantidadarriendo,
				  `ordencompra`.ordencompra_id,
				  `ordencompra`.ordencompra_fecha,
				  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
				  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
				  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre		  
					ORDER BY
					  `ordencompra`.ordencompra_id
			";
	//print $sql;
	$resultado= $base2->Execute($sql);
    $cuenta_registros=$resultado->RecordCount();
	$tabla= $base2->GetArray($sql);	

?>

     <table border="1">
        <tr>
            <th style="text-align: center" colspan="5"  ></th>
            <th style="text-align: center" colspan="4">Comprado</th>
            <th style="text-align: center" colspan="4">Ingresado</th>
            <th style="text-align: center" >Pago</th>
            <th style="text-align: center" ></th>
        </tr>
        <tr>
            <th width="20%" style="text-align: center" >Proyecto</th>
            <th width="18%" style="text-align: center">Proveedor</th>
            <th width="5%" style="text-align: center">N O.C</th>
            <th width="5%" style="text-align: center">Forma de Pago</th>
            <th width="10%" style="text-align: center">Fecha O.C</th>
            <th width="15%" style="text-align: center">Material</th>            
            <th width="10%" style="text-align: center">Cantidad</th>
            <th width="10%" style="text-align: center">UM</th>
            <th width="10%" style="text-align: center">Precio Unitario</th>
            <th style="text-align: center">Total</th>
            
            <th width="10%" style="text-align: center">Cantidad</th>
            <th width="10%" style="text-align: center">UM</th>
            <th width="10%" style="text-align: center">Precio Unitario</th>
            <th style="text-align: center">Total</th>
            
            <th style="text-align: center"></th>
            
            <th style="text-align: center">Alerta</th>
        </tr>

		<?php
        foreach($tabla as $result)
        {
            $alerta='';	 
			  
        	$sql=" SELECT 
					  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase) AS cantidad,
					  movimientobodegadetalle.movimientobodegadetalle_punitario AS punitario,
					  ".$prefijo."LOGABA.umedida.umedida_corto
					FROM
					  movimientobodegadetalle
					  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
					  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
					WHERE
					  movimientobodega.proyecto_id = $idProyecto AND 
					  movimientobodega.ordencompra_id = ".$result['ordencompra_id']." AND 
					  movimientobodega.tipomovimiento_id = 'ECOC' AND 
					  movimientobodegadetalle.recurso_id = '".$result['material_id']."'";
			$entrada = $base8->GetRow($sql);
           // print '<br>'.$sql;
           
           if($result['moneda_id'] == 3) {
           	           
				    $precioCotizacion = $result['detallecotizacion_precio'] * 530; 
				    $totalCotizacion = $result['total'] * 530;
					   
		   }
		   
		   if($result['moneda_id'] == 2) {
		   	
		   		    $sql="SELECT 
						   ".$prefijo."lambda.uf.ufvalor
						 FROM
						   ".$prefijo."lambda.uf
						 WHERE
						   ".$prefijo."lambda.uf.uffecha = '".date('Y-m-d')."'";
					$valorUF = $base11->GetOne($sql);	  
					
		   			$precioCotizacion = $result['detallecotizacion_precio'] * $valorUF; 
		   			$totalCotizacion = $result['total'] * $valorUF;
		   	 
		   	}
		   
		   if($result['moneda_id'] == 1) {
		   	
			         $precioCotizacion = $result['detallecotizacion_precio']; 
			         $totalCotizacion = $result['total'];
			      
		   }
		   
		   
		   $sql=" SELECT 
					  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidadbase) AS cantidad,
					  movimientobodegadetalle.movimientobodegadetalle_punitario AS punitario,
					  ".$prefijo."LOGABA.umedida.umedida_corto
					FROM
					  movimientobodegadetalle
					  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
					  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
					WHERE
					  movimientobodega.proyecto_id = $idProyecto AND 
					  movimientobodega.tipomovimiento_id = 'SCON' AND 
					  movimientobodegadetalle.recurso_id = '".$result['material_id']."'";
			$salida = $base8->GetRow($sql);
			
			 if($result['detallecotizacion_cantidad'] <> $entrada['cantidad']){ $alerta='SI'; }
			 if($result['ordencompra_pago'] == 1) { $pago = 'Pagada'; }
			 else { $pago = 'Pendiente de Pago'; }
           
        	?>
            
            <tr">
                <td style="text-align: left"><?php echo $result['proyecto_nombre']?></td>
                <td style="text-align: left"><?php echo $result['proveedor_nombre']?></td>
                <td style="text-align: center"><?php echo $result['ordencompra_id']?></td>
                <td style="text-align: left"><?php echo $result['formapago_nombre']?></td>
                <td style="text-align: center"><?php echo $result['ordencompra_fecha']?></td>
                <td style="text-align: left"><?php echo $result['recurso_nombre']?></td>
                <td style="text-align: right"><?php echo intval($result['detallecotizacion_cantidad']) ?></td>
                <td style="text-align: center"><?php echo $result['umedida_corto'] ?></td>
                <td style="text-align: right">$ <?php echo intval($precioCotizacion)?></td>
                <td style="text-align: right"><?php echo intval($totalCotizacion) ?></td>
            
                <td style="text-align: right"><?php echo intval($entrada['cantidad']) ?></td>
                <td style="text-align: center"><?php echo $entrada['umedida_corto'] ?></td>
                <td style="text-align: right"> $ <?php echo intval($entrada['punitario'])?></td>
                <td style="text-align: right"> $ <?php echo intval($entrada['cantidad']*$entrada['punitario']) ?></td>

                <td style="text-align: left"><?php echo $pago ?></td>


                <td style="text-align: right"><?php echo $alerta ?></td>
            </tr>
        <?php	
        }
         ?>	
<tr>
	<td colspan="16" style="text-align: center">Registros Encontrados : <?php echo $cuenta_registros ?></td>
</tr>
</table>

<?
?>


