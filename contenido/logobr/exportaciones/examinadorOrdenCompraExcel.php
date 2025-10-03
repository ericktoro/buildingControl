<?php

	
	include('../../../lib/config.php');
	header('Content-type: application/vnd.ms-excel');
	header("Content-Disposition: attachment; filename=examinadorOrdenCompra.xls");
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
		  CONCAT(`".$prefijo."logistica`.`proveedor`.proveedor_rut,'-',`".$prefijo."logistica`.`proveedor`.proveedor_dv)AS rut_proveedor,
		  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
		  (detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento) * SUM(detallecotizacion.detallecotizacion_cantidad) as total,
		  `moneda`.moneda_signo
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
		WHERE
		  detalleprocesocompra.detalleprocesocompra_estado = 0 
		  AND `proyecto`.proyecto_codigo = $idProyecto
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
			  `ordencompra`.ordencompra_id";
		 $resultado= $base2->Execute($sql);
    	 $cuenta_registros=$resultado->RecordCount();	  
		 $tabla= $base2->GetArray($sql);	



?>

<table align="center" width="100%" border="1">
	   <tr>
       		<th colspan="9" align="center">Detalle Orden Compra</th>
       </tr>
       <tr>
            <th width="20%" >Proyecto</th>
            <th width="18%">Proveedor</th>
            <th width="8%">Rut Proveedor</th>
            <th width="5%">N O.C</th>
            <th width="6%">Fecha O.C</th>
            <th width="15%">Material</th>
            <th width="10%">Precio Final</th>
            <th width="10%">Cantidad</th>
            <th>Total</th>
        </tr>

		<?php
        foreach($tabla as $result)
        { ?>
            
        <tr height="35">
                <td><?php echo $result['proyecto_nombre']?></td>
                <td><?php echo $result['proveedor_nombre']?></td>
                <td align="center"><?php echo $result['rut_proveedor']?></td>
                <td align="center"><?php echo $result['ordencompra_id']?></td>
                <td align="center"><?php echo $result['ordencompra_fecha']?></td>
                <td><?php echo $result['recurso_nombre']?>-<?php echo $result['umedida_corto'] ?></td>
                <td align="right"><?php echo $result['moneda_signo'] ?> <?php echo number_format($result['detallecotizacion_precio'],2)?></td>
                <td align="right"><?php echo number_format($result['detallecotizacion_cantidad'],2) ?></td>
                <td align="right"><?php echo $result['moneda_signo'] ?> <?php echo number_format($result['total'],2) ?></td>
        </tr>
        <?php	
		$signo = $result['moneda_signo'];
		$totalFinal = $totalFinal + $result['total'];
		
        }
         ?>	
  <tr>
  		<td colspan="8" align="right"><b>Total O.C</b></td>
        <td align="right"><?php echo $result['moneda_signo']  ?> <?php echo number_format($totalFinal,0) ?></td>
  </tr>
  <tr>


	<td colspan="9" align="center">Registros Encontrados : <?php echo $cuenta_registros ?></td>
  </tr>
</table>


