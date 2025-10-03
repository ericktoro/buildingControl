<?php

$recurso_id = $_GET['recurso_id'];
$idProceso = $_GET['idProceso'];

   $sql="   SELECT
			detallecotizacioningtemp.`detallecotizacioningtemp_cotizado`,
			detallecotizacioningtemp.`detallecotizacioningtemp_descuento`,
			detallecotizacioningtemp.`detallecotizacioningtemp_total`,
			detallecotizacioningtemp.`detallecotizacioningtemp_valorunitario`,
			detallecotizacioningtemp.`precio_flete`,
			`detallecotizacioningtemp`.`detallecotizacioningtemp_cantidadarriendo`
			FROM detallecotizacioningtemp
			WHERE detallecotizacioningtemp.procesocompra_id = $idProceso AND
			detallecotizacioningtemp.recurso_id = $recurso_id";
			$detalle = $base2->GetRow($sql);
			
$contenido='
<fieldset>
<legend>Modificar Cotizacion</legend>
<br><br>
<input name="" type="hidden" id="recurso_id"  value="'.$recurso_id.'">
<input name="" type="hidden" id="idProceso"  value="'.$idProceso.'">
<table width="100%" align="center">
	<tr>
		<td align="left" width="50%">Cotizado :</td>
		<td align="left">
			<input name="" type="text" id="cotizado"  value="'.$detalle['detallecotizacioningtemp_cotizado'].'">
		</td>
	</tr>
	<tr>
		<td align="left"> Cantidad (Arriendo) :</td>
		<td align="left">
			<input type="text" id="cantidad"  value="'.$detalle['detallecotizacioningtemp_cantidadarriendo'].'">
		</td>
	</tr>
	<tr>
		<td align="left">Precio Unitario :</td>
		<td align="left">
			<input name="" type="text" id="precioUnitario" value="'.$detalle['detallecotizacioningtemp_valorunitario'].'"></td>
	</tr>
	<tr>
		<td align="left">Precio Flete :</td>
		<td align="left">
			<input name="" type="text" id="precioFlete" value="'.$detalle['precio_flete'].'">
			
		</td>
	</tr>
	<tr>
		<td align="left">Valor Descuento :</td>
		<td align="left">
			<input name="" type="text" id="descuentoMon" onChange="calcularDescuento()" value="'.$detalle['detallecotizacioningtemp_descuento'].'">
		</td>
	</tr>
	<tr>
		<td align="left">Valor % :</td>
		<td align="left">
			<input name="" type="text" id="descuentoPor" onChange="calcularDescuento()" value="">
		</td>
	</tr>
	<tr>
		<td align="left">Total :</td>
		<td align="left">
			<input name="" type="text" id="total" onkeydown="return false"  value="'.$detalle['detallecotizacioningtemp_total'].'">
		</td>
	</tr>
	<tr height="50">
		<td align="center" colspan="2"><input name="" type="button" value="Actualizar" onclick="modificarDetalleCotizacion();"></td>
	</tr>
</table>
</fieldset>
';


?>