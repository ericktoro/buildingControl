<?
//$base2->debug=true;

$id_get=$_GET['id_get'];

$script_body='onload="refrescarTablaProcesosCompra('.$id_get.'); refrescarTablaProveedores('.$id_get.')"';

$contenido.='<fieldset>
			<legend>Detalle</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="center" width="100%"><div id="detalleProcesoCompra"></div></td>
			</tr>	
			<tr height="25">
				<td align="center" width="100%">
				<div id="ocultar">
				<input type="button" class="boton" onclick="efectoCotizacion(); return false;" value="Siguiente">
				</div>
				<div id="div_proveedores" style="background:'.$color11.'; display:none;">
 				 	<div id="proveedores"></div>
 				 	<input type="button" class="boton" onclick="refrescarTablaObservaciones('.$id_get.'); efectoObservacion();" value="Siguiente">
 				</div>	
				</td>
			</tr>				
			<tr height="25">
			  <td align="center" width="100%">
			    <div id="div_observaciones" style="background:'.$color11.'; display:none;">
 				 	<div id="observaciones"></div>
 				 	<input type="button" class="boton" onclick="GeneraCotizacion('.$id_get.'); refrescarTablaCorreosProveedores2('.$id_get.')" value="Generar Cotizacion">
 				</div>
 			  </td>
			</tr>
			<tr height="25">
			  <td align="center" width="100%">
			    <div id="div_enviarCorreos" style="background:'.$color11.'; display:none;">
 				 	<div id="enviarCorreos"></div>
 				</div>
 			  </td>
			</tr>
			</table>
			</fieldset>';

?>
