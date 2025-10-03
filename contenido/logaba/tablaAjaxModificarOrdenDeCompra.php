<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['id_get']))
     {
          $ordenCompra = $_REQUEST['id_get'];
         // print $ordenCompra;
     }
	 
	 $idProyecto=$_COOKIE['Obra'];
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	$sql="SELECT 
		  detallecotizacion.material_id,
		  umedida.umedida_corto,
		  umedida.umedida_nombre,
		  umedida.umedida_id,
		  recurso.recurso_nombre,
		  ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
		  detallecotizacion.detallecotizacion_precio,
		  detallecotizacion.detallecotizacion_descuento,
		  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento as detallecotizacion_precio,
		  detallecotizacion.detallesolicitudmaterial_id,
		  SUM(detallecotizacion.detallecotizacion_cantidad) as detallecotizacion_cantidad,
		  cotizacion.moneda_id,
		  recursoumedida.recursoumedida_factor,   
		  (
		  SELECT
		  COALESCE(  SUM(".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_cantidad), 0)
		  FROM
		  ".$prefijo."LOGOBR.movimientobodega
		  INNER JOIN ".$prefijo."LOGOBR.movimientobodegadetalle ON (".$prefijo."LOGOBR.movimientobodega.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id)
		  WHERE
		  ".$prefijo."LOGOBR.movimientobodega.ordencompra_id = '$ordenCompra' AND
		  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = detallecotizacion.material_id  
  		  ) as suma, 
		  detalleordencompra.detalleordencompra_id, 
		  detalleordencompra.detallecotizacion_id
		  FROM
		  detalleordencompra
		  INNER JOIN detallecotizacion ON (detalleordencompra.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
		  INNER JOIN cotizacion ON (detallecotizacion.cotizacion_id = cotizacion.cotizacion_id)
		  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (detallecotizacion.detallesolicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  LEFT JOIN ".$prefijo."LOGPRE.presupuestopartida ON (".$prefijo."LOGOBR.solicitudmaterial.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
		  LEFT JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
		  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
		  INNER JOIN recursoumedida ON (detallecotizacion.material_id = recursoumedida.recurso_id)
		  AND (umedida.umedida_id = recursoumedida.umedida_id)
		  WHERE
		  detalleordencompra.ordencompra_id = '$ordenCompra' 
		  AND detallecotizacion.detallecotizacion_precio > 0 
		  GROUP BY detallecotizacion.material_id";
			
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);

    ?>
	
	<table class="table table-bordered table-striped">
         <tr height="25">
	  		<th width="5%" style="text-align: center">Codigo</th>
            <th width="18%" style="text-align: center">Descripcion</th>
			<th width="8%" style="text-align: center">Cantidad O.C</th>
			<th width="8%" style="text-align: center">Cantidad I.B</th>
			<th width="14%" style="text-align: center">Cantidad(Saldo)</th>
			<th width="5%" style="text-align: center">U.M.</th>
			<th width="5%" style="text-align: center">P. Unit.</th>
			<th width="5%" style="text-align: center">No Com.</th>
			<th width="5%" style="text-align: center">S.M</th>
			<th width="5%" style="text-align: center">N.S.M</th>
		 </tr>
    <?
	$x=1;
	foreach($results as $result){
	
	$saldo = $result['detallecotizacion_cantidad'] - $result['suma'];
	if($saldo == 0){ $estado = 'disabled="disabled"'; }
	else{ $estado = ''; }
	?>
	
	    <tr height="25">
		           <td style="text-align: center"><?=$result['material_id'];?></td>
		           <td style="text-align: left"><?=$result['recurso_nombre'];?> </td>
				   <td style="text-align: right"><?=formatoNumero2($result['detallecotizacion_cantidad'],2);?> </td>
				   <td style="text-align: right"><?=formatoNumero2($result['suma'],2);?> </td>
				   <td style="text-align: center"><input type="text" class="input-mini" id="cantidad<?=$x?>" value="<?=$saldo;?>" size="8" <?= $estado?>> 
				   									<input type="hidden" id="cantidadDefecto<?=$x?>" value="<?=$saldo;?>">
													<button class="btn btn-primary" type="button" onclick="cambiarValoresModificarOrderCompra(<?=$x?>,'<?=$nombreUsuario?>',<?=$result['detallecotizacion_id'];?>,<?= $result['detalleordencompra_id']?>,<?=$ordenCompra;?>)"><i class="icon-refresh icon-white"></i></button></td>
				   <td style="text-align: center"><?=$result['umedida_corto'];?></td>	
				   <td style="text-align: right"><?=formatoNumero2($result['detallecotizacion_precio'],0);?></td>
				   <td style="text-align: center"><? if($result['suma'] == 0) { ?><button class="btn btn-primary" type="button" onclick="modificarEstadoOrdenCompra(<?=$x?>,'<?=$nombreUsuario?>',<?=$result['detallecotizacion_id'];?>,<?= $result['detalleordencompra_id']?>,<?=$ordenCompra;?>,1)"><i class="icon-minus icon-white"></i></button><? } ?></td>
				   <td style="text-align: center"><? if($result['suma'] == 0) { ?><button class="btn btn-primary" type="button" onclick="modificarEstadoOrdenCompra(<?=$x?>,'<?=$nombreUsuario?>',<?=$result['detallecotizacion_id'];?>,<?= $result['detalleordencompra_id']?>,<?=$ordenCompra;?>,2)"><i class="icon-arrow-left icon-white"></i></button><? } ?></td>
				   <td style="text-align: center"><? if($saldo > 0) { ?><button class="btn btn-primary" type="button" onclick="modificarEstadoOrdenCompra(<?=$x?>,'<?=$nombreUsuario?>',<?=$result['detallecotizacion_id'];?>,<?= $result['detalleordencompra_id']?>,<?=$ordenCompra;?>,3)"><i class="icon-plus icon-white"></i></button><? } ?></td>
		</tr>
    <?
	$x++;
	}
	?>
	</table>
	<?

}


?>