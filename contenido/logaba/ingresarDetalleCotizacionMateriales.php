<?php 
//$base2->debug=true;
$id_get=$_GET['idRecurso'];
$idProceso=$_GET['idProceso'];
$idSolicitudMaterial=$_GET['idSolicitudMaterial'];
$idUsuario=$_GET['idUsuario'];
$cantidad=$_GET['cantidad'];
$uMedida=$_GET['uMedida'];

$sql="SELECT umedida_nombre FROM umedida WHERE umedida_id = '$uMedida'";
$nombreMedida=$base2->GetOne($sql);

$sql="SELECT recurso_nombre FROM recurso WHERE recurso_id = '$id_get'";
$nombreRecurso=$base2->GetOne($sql);

$contenido='<table align="center">
			    <tr height="25">
					<td valign="top" align="left"> Recurso: </td>
					<td valign="top" align="left"><input type="text" id="nombreRecurso" value="'.$nombreRecurso.'" onkeydown="return false"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Marca: </td>
					<td valign="top" align="left"><input type="hidden" id="idMarca"> <input type="text" id="marca" onkeypress="autocompletar(1,this.value)" onkeyup="autocompletar(1,this.value)" onclick="autocompletar(1,this.value)"/><p id="response"></p></td>
					<td valign="top"><button class="btn btn-primary" type="button" onclick="ingresarMarca()"><i class="icon-plus icon-white"></i></button></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Cotizado: </td>
					<td valign="top" align="left"><input type="text" id="cotizado"  value="'.$cantidad.'" onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Cantidad (Arriendo): </td>
					<td valign="top" align="left"><input type="text" id="cantidad" value="0"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Unidad Medida: </td>
					<td valign="top" align="left"><input type="hidden" id="idUMedida" value="'.$uMedida.'"> <input type="text" id="umedida" onkeypress="autocompletar(2,this.value,'.$id_get.')" onkeyup="autocompletar(2,this.value,'.$id_get.')" onclick="autocompletar(2,this.value,'.$id_get.')"  value="'.$nombreMedida.'"/><p id="response2"></p></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Precio Unitario: </td>
					<td valign="top" align="left"><input type="text" id="precioUnitario" value="0" onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Precio Flete : </td>
					<td valign="top" align="left"><input type="text" id="precioFlete" value="0" onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Descuento $: </td>
					<td valign="top" align="left"><input type="text" id="descuentoMon" onblur="" value="0" onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
					<td valign="top" align="left"> Descuento %: </td>
					<td valign="top" align="left"><input type="text" id="descuentoPor" onblur="" value="0" onChange="calcularDescuento()"></td>
					<td valign="top"></td>
				</tr>
				
				<tr height="25">
					<td valign="top" align="left">Total:</td>
					<td valign="top" align="left"><input type="text" id="total" onkeydown="return false" ></td>
					<td valign="top"></td>
				</tr>
				<tr height="25">
	   				<td class="sized1"></td>
	  				<td class="sized1" align="center"><button class="btn btn-primary" type="button" id="aceptar" onclick="generarDetalleCotizacion('.$id_get.','.$idProceso.','.$idSolicitudMaterial.',\''.$idUsuario.'\')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>