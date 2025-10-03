<?php
include("../../lib/config.php");

if((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	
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

	$TAMANO_PAGINA =50;	 
	$pagina = $_REQUEST['pagina'];
	if ($pagina == 'undefined' || !$pagina) {  
    $inicio = 0;
	$pagina=1;
	}
	else {
	$inicio = ($pagina - 1) * $TAMANO_PAGINA;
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
		  detalleprocesocompra.detalleprocesocompra_estado = 0 AND `proyecto`.proyecto_codigo = $idProyecto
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
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$tabla= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");	

?>
     <table width="100%" align="center">
		<tr>
        	<td align="right" colspan="9"><a href="contenido/logobr/exportaciones/examinadorOrdenCompraExcel.php?proveedor=<?=$proveedor?>&orden=<?=$orden?>&proyecto=<?=$idProyecto?>"><img src="<?=IMAGENES_DIR ?>xls.png" border="0" width="45px" height="45px" /></a></td>
        </tr>
     </table>
     <table class="table table-bordered table-striped">
        <tr>
            <th width="20%" style="text-align: center" >Proyecto</th>
            <th width="18%" style="text-align: center">Proveedor</th>
            <th width="5%" style="text-align: center">N O.C</th>
            <th width="10%" style="text-align: center">Fecha O.C</th>
            <th width="15%" style="text-align: center">Material</th>
            <th width="10%" style="text-align: center">Precio Final</th>
            <th width="10%" style="text-align: center">Cantidad</th>
            <th style="text-align: center">Total</th>
        </tr>

		<?php
        foreach($tabla as $result)
        { ?>
            
            <tr">
                <td style="text-align: left"><?php echo $result['proyecto_nombre']?></td>
                <td style="text-align: left"><?php echo $result['proveedor_nombre']?></td>
                <td style="text-align: center"><?php echo $result['ordencompra_id']?></td>
                <td style="text-align: center"><?php echo $result['ordencompra_fecha']?></td>
                <td style="text-align: left"><?php echo $result['recurso_nombre']?>-<?php echo $result['umedida_corto'] ?></td>
                <td style="text-align: right"><?php echo $result['moneda_signo'] ?> <?php echo number_format($result['detallecotizacion_precio'],2)?></td>
                <td style="text-align: right"><?php echo number_format($result['detallecotizacion_cantidad'],2) ?></td>
                <td style="text-align: right"><?php echo $result['moneda_signo'] ?> <?php echo number_format($result['total'],2) ?></td>
            </tr>
        <?php	
        }
         ?>	
<tr>
	<td colspan="8" style="text-align: center">Registros Encontrados : <?php echo $cuenta_registros ?></td>
</tr>
</table>
<?  include_once('paginacionTablaAjaxExaminadorOrdenCompra.php'); ?>


<?
}
?>




