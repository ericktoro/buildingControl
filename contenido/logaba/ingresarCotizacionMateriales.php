<?
//$base2->debug=true;
$id_get=$_GET['id_get'];

//$idProceso=$_GET['idProceso'];
//$idSolicitudMaterial=$_GET['idSolicitudMaterial'];
//$idUsuario=$_GET['idUsuario'];

$sql="SELECT proveedor_nombre, proveedor_id FROM proveedor WHERE proveedor_estado = 0 ORDER BY proveedor_nombre";
	 $menuProveedor=$base9->Execute($sql);
	 
$sql="SELECT formapago_nombre, formapago_id FROM formapago ORDER BY formapago_nombre";
	 $menuFormaPago=$base2->Execute($sql);	

$sql="SELECT moneda_nombre, moneda_id FROM moneda ORDER BY moneda_id ASC";
	 $menuMoneda=$base2->Execute($sql);		 
	 
$sql="SELECT MAX(cotizacion_folio) FROM cotizacion WHERE procesocompra_id = '$id_get'";
$idCotizacion=$base2->GetOne($sql)+1;

//////////////////////////////////CONTENIDO///////////////////////////////////////////////

$script_body='onload="refrescarTablaDetalleCotizacion('.$id_get.')"';

$contenido.='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="left" width="20%">
					Proceso de Compra: 
				</td>
				<td align="left" width="30%">
				    <h4>'.$id_get.'</h4> 
					<input type="hidden" id="procesoCompra" value="'.$id_get.'">
				</td>
				
				<td align="left" width="20%">
					Proveedor: 
				</td>
				<td align="left" width="30%">
					'.$menuProveedor->GetMenu('idProveedor',$nombreProveedor,true,'','','id="idProveedor" OnChange="cargarProveedor(this.options[this.selectedIndex].value)"').'
				</td>
			</tr>
			<tr>
				<td width="20%">
				 	Rut Proveedor :
				</td>
				<td width="30%">
					<input type="text" id="rutProveedor" > 
				</td>
				<td width="20%">
					Razon Social :
				</td>
				<td width="30%">
					<input type="text" id="razonSocial" size="65">
				</td>	
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					N Cotizacion: 
				</td>
				<td align="left" width="30%">
					<h4>'.$idCotizacion.'</h4><input type="hidden" id="idCotizacion" value="'.$idCotizacion.'">
				</td>
				<td align="left" width="20%">
					Nombre Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="nombreContacto" size="65">
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Fono Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="fonoContacto">
				</td>
				<td align="left" width="20%">
					Email Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="mailContacto" size="65">
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Forma Pago: 
				</td>
				<td align="left" width="30%">
					'.$menuFormaPago->GetMenu('idFormaPago',$nombreFormaPago,false,'','','id="idFormaPago"').'
				</td>
				<td align="left" width="20%">
					Obsevaciones: 
				</td>
				<td align="left" width="30%">
					<textarea rows="2" cols="49" id="observaciones"></textarea>
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Validez Dias: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="validezDias" value="7">
				</td>
				<td align="left" width="20%">
					Moneda: 
				</td>
				<td align="left" width="30%">
					'.$menuMoneda->GetMenu('idMoneda',$nombreMoneda,false,'','','id="idMoneda"').'
				</td>
			</tr>	
			<tr height="25">
				<td align="center" width="100%" colspan="4">
 				 	<div id="detalleCotizacion"></div>
				</td>
			</tr>	
			</table>';
?>
