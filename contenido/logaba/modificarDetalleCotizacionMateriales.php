<?php 
//$base2->debug=true;
$id_get=$_GET['idRecurso'];
$idProceso=$_GET['idProceso'];
$idSolicitudMaterial=$_GET['idSolicitudMaterial'];
$idUsuario=$_GET['idUsuario'];
$idCotizacion=$_GET['idCotizacion'];

$sql="SELECT dc.*, u.umedida_nombre, m.marca_nombre
	  FROM ".$prefijo."LOGOBR.detallesolicitudmaterial ds 
	  JOIN ".$prefijo."LOGABA.detallecotizacion dc ON ds.detallesolicitudmaterial_id = dc.detallesolicitudmaterial_id 
	  JOIN ".$prefijo."LOGABA.umedida u ON dc.umedida_id = u.umedida_id 
	  LEFT JOIN ".$prefijo."LOGABA.marca m ON dc.marca_id = m.marca_id
	  WHERE ds.detallesolicitudmaterial_id = '$idSolicitudMaterial' AND dc.cotizacion_id = '$idCotizacion'";
$results=$base2->GetRow($sql);
//print $sql;


$temp = $results['detallecotizacion_precio'] - $results['detallecotizacion_descuento'];
$total = ($results['detallecotizacion_cantidad'] * $temp)+$results['precio_flete']; 

$contenido='<table>
				<tr height="25">
					<td valign="top"> Marca: </td>
					<td valign="top"><input type="hidden" id="idMarca" value="'.$results['marca_id'].'"> <input type="text" id="marca" onkeypress="autocompletar(1,this.value)" onkeyup="autocompletar(1,this.value)" onclick="autocompletar(1,this.value)"  value="'.$results['marca_nombre'].'"/><p id="response"></p></td>
					<td valign="top"><button class="btn btn-primary" type="button" onclick="ingresarMarca()"><i class="icon-plus icon-white"></i></button></td>
				</tr>
				<tr height="25">
					<td valign="top"> Cotizado: </td>
					<td valign="top"><input type="text" id="cotizado" value="'.$results['detallecotizacion_cantidad'].'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Cantidad (Arriendo): </td>
					<td valign="top"><input type="text" id="cantidad" value="'.$results['detallecotizacion_cantidadarriendo'].'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Unidad Medida: </td>
					<td valign="top"><input type="hidden" id="idUMedida" value="'.$results['umedida_id'].'"> <input type="text" id="umedida" onkeypress="autocompletar(2,this.value,'.$id_get.')" onkeyup="autocompletar(2,this.value,'.$id_get.')" onclick="autocompletar(2,this.value,'.$id_get.')"  value="'.$results['umedida_nombre'].'"/><p id="response2"></p></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Precio Unitario: </td>
					<td valign="top"><input type="text" id="precioUnitario" value="'.$results['detallecotizacion_precio'].'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Precio Flete: </td>
					<td valign="top"><input type="text" id="precioFlete"  value="'.$results['precio_flete'].'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Descuento $: </td>
					<td valign="top"><input type="text" id="descuentoMon" onChange="calcularDescuento()" value="'.$results['detallecotizacion_descuento'].'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Descuento %: </td>
					<td valign="top"><input type="text" id="descuentoPor"  onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top">Total:</td>
					<td valign="top"><input type="text" id="total" onkeydown="return false" value="'.$total.'"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
	   				<td class="sized1"></td>
	  				<td class="sized1"><button class="btn btn-primary" id="aceptar" type="button" id="ingresarCotizacion" onclick="modgenerarDetalleCotizacion('.$id_get.','.$idProceso.','.$idSolicitudMaterial.',\''.$idUsuario.'\','.$results['detallecotizacion_id'].','.$idCotizacion.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>