<?php 
//$base8->debug=true;
$id_get=$_GET['id_get'];
$tipo=$_GET['tipo'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
		
$sql = "SELECT * 	
		FROM movimientobodegadetalletemp 
		WHERE fila_numero = '$id_get' AND usuario_id = '$nombreUsuario'";
$temporal=$base8->GetRow($sql);
//print $sql;

$sql="SELECT u.umedida_nombre, u.umedida_id 
      FROM umedida u
      JOIN recursoumedida r ON u.umedida_id = r.umedida_id 
      WHERE recurso_id = '".$temporal['recurso_id']."' ORDER BY u.umedida_nombre";
$combo_unidadMed= $base2->Execute($sql);

$sql="SELECT `".$prefijo."LOGABA`.`umedida`.umedida_nombre
	  FROM
	   `".$prefijo."LOGABA`.`umedida`
	   INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (`".$prefijo."LOGABA`.`umedida`.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
	  WHERE
	   `".$prefijo."LOGABA`.`recursoumedida`.recurso_id = '".$temporal['recurso_id']."' AND 
	   `".$prefijo."LOGABA`.`recursoumedida`.umedida_id = '".$temporal['umedida_id']."'";
$umedida_nombre= $base2->GetOne($sql);
//print $umedida_nombre;

$contenido='
			<table width="100%">
				<tr height="25">
					<td valign="top"> Cantidad: </td>
					<td valign="top"><input type="text" id="cantidad" value="'.$temporal['cantidad_digitada'].'"></td>
				</tr>
				<tr height="25">
					<td valign="top"> Unidad Medida: </td>
					<td valign="top">'.$combo_unidadMed->GetMenu('idUMedida',$umedida_nombre,false,'','','id="idUMedida" disabled="disabled"').'</td>
				</tr>
				<tr height="25">
					<td valign="top"> Precio Unitario: </td>
					<td valign="top"><input type="text" id="precio" value="'.$temporal['precio_unitario'].'" disabled="disabled"></td>
				</tr>';

if($tipo == 'EDBO'){

$contenido.='	<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="aceptar" type="button" onclick="validarDetalleIngresoBodega2(\''.$nombreUsuario.'\','.$id_get.')"><i class="icon-ok icon-white"></i> Aceptar</button> </td>
  				</tr>';
}
else{
	
$contenido.='	<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" id="aceptar" type="button" onclick="validarDetalleIngresoBodega(\''.$nombreUsuario.'\','.$id_get.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>';	
	
}
$contenido.='	</table>';




?>