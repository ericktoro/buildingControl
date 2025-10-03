<?
//$base2->debug=true;
$id_get=$_GET['id_get'];
$cotizacion_id=$_GET['cotizacion_id'];
$opcion=$_GET['opcion'];
//$idUsuario=$_GET['idUsuario'];
//print $opcion;
$sql="SELECT * FROM cotizacion WHERE cotizacion_id = '$cotizacion_id'";
	 $result=$base2->GetRow($sql);

$sql="SELECT proveedor_nombre, proveedor_id FROM proveedor WHERE proveedor_estado = 0 ORDER BY proveedor_nombre";
	 $menuProveedor=$base9->Execute($sql);
$sql="SELECT proveedor_nombre, proveedor_contacto, proveedor_contactofononumero, proveedor_email FROM proveedor WHERE proveedor_id = '".$result['proveedor_id']."'";	 
	 $proveedor=$base9->GetRow($sql);
	 
$sql="SELECT formapago_nombre, formapago_id FROM formapago ORDER BY formapago_nombre";
	 $menuFormaPago=$base2->Execute($sql);	
$sql="SELECT formapago_nombre FROM formapago WHERE formapago_id = '".$result['formapago_id']."'";	 
	 $nombreFormaPago=$base2->GetOne($sql);	 	 

$sql="SELECT moneda_nombre, moneda_id FROM moneda ORDER BY moneda_nombre";
	 $menuMoneda=$base2->Execute($sql);		 
$sql="SELECT moneda_nombre FROM moneda WHERE moneda_id = '".$result['moneda_id']."'";	 
	 $nombreMoneda=$base2->GetOne($sql);		 
	 
$sql="SELECT MAX(cotizacion_folio) FROM cotizacion WHERE procesocompra_id = '$id_get'";
$idCotizacion=$base2->GetOne($sql)+1;

if($opcion == 1){ $disabled = 'disabled = "disabled"'; }
if($opcion == 2){ $disabled = ''; }
if($opcion == 3){ $disabled = 'disabled = "disabled"'; }
//print $disabled;
//////////////////////////////////CONTENIDO//////////////////////////////////////

$script_body='onload="refrescarTablaDetalleCotizacion4('.$id_get.','.$cotizacion_id.','.$opcion.')"';

$contenido.='
			<p>Ingreso Cotizacion</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="left" width="20%">
					Proceso de Compra: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="procesoCompra" value="'.$id_get.'" '.$disabled.'>
				</td>
				<td align="left" width="20%">
					Proveedor: 
				</td>
				<td align="left" width="30%">
					'.$menuProveedor->GetMenu('idProveedor',$proveedor['proveedor_nombre'],true,'','','id="idProveedor" OnChange="cargarProveedor(this.options[this.selectedIndex].value)" '.$disabled.'').'
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					N Cotizacion: 
				</td>
				<td align="left" width="30%">
					'.$cotizacion_id.'<input type="hidden" id="idCotizacion" value="'.$cotizacion_id.'">
				</td>
				<td align="left" width="20%">
					Nombre Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="nombreContacto" value="'.$proveedor['proveedor_contacto'].'" '.$disabled.'>
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Fono Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="fonoContacto" value="'.$proveedor['proveedor_contactofononumero'].'" '.$disabled.'>
				</td>
				<td align="left" width="20%">
					Email Contacto: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="mailContacto" value="'.$proveedor['proveedor_email'].'" '.$disabled.'>
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Forma Pago: 
				</td>
				<td align="left" width="30%">
					'.$menuFormaPago->GetMenu('idFormaPago',$nombreFormaPago,false,'','','id="idFormaPago" '.$disabled.'').'
				</td>
				<td align="left" width="20%">
					Obsevaciones: 
				</td>
				<td align="left" width="30%">
					<textarea rows="2" cols="40" id="observaciones" '.$disabled.'>'.$result['cotizacion_observacion'].'</textarea>
				</td>
			</tr>	
			<tr height="25">
				<td align="left" width="20%">
					Validez Dias: 
				</td>
				<td align="left" width="30%">
					<input type="text" id="validezDias" value="'.$result['cotizacion_validezdias'].'" '.$disabled.'>
				</td>
				<td align="left" width="20%">
					Moneda: 
				</td>
				<td align="left" width="30%">
					'.$menuMoneda->GetMenu('idMoneda',$nombreMoneda,false,'','','id="idMoneda" '.$disabled.'').'
				</td>
			</tr>				
			<tr height="25">
				<td align="center" width="100%" colspan="4">
 				 	<div id="detalleCotizacion"></div>
				</td>
			</tr>	
			</table>';
	

?>
