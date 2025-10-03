<?
//$base2->debug=true;
$id_get=$_GET['id_get'];

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql="DELETE FROM ordencompramodtemp WHERE usuario_id = '$nombreUsuario'";
$base2->Execute($sql);

////////////////////////////////////////PROVEEDOR DEFAULT O.C///////////////////////////////////

$sql="SELECT DISTINCT (".$prefijo."logistica.proveedor.proveedor_id) AS proveedor_id
FROM
  detalleprocesocompra
  INNER JOIN detallecotizacion ON (detalleprocesocompra.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
  INNER JOIN cotizacion ON (detallecotizacion.cotizacion_id = cotizacion.cotizacion_id)
  INNER JOIN ".$prefijo."logistica.proveedor ON (cotizacion.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
  INNER JOIN detalleordencompra ON (detalleprocesocompra.detalleprocesocompra_id = detalleordencompra.detalleprocesocompra_id)
WHERE
  detalleordencompra.ordencompra_id = '$id_get' ";
	//print $sql;  
	//$resultado=$base2->Execute($sql);
	//$cuenta_registros=$resultado->RecordCount();	  
	$proveedor=$base2->GetOne($sql);
	
	$sql="INSERT INTO ordencompramodtemp (proveedor_id, tipo, usuario_id, marcado) VALUES('$proveedor', 1, '$nombreUsuario', 0)";
	$base2->Execute($sql);
    //print $sql;
    
$sql="SELECT 
	  `".$prefijo."logistica`.`proveedor`.proveedor_id
	FROM
	  `ordencompra`
	  INNER JOIN `cotizacion` ON (`ordencompra`.procesocompra_id = `cotizacion`.procesocompra_id)
	  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`cotizacion`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
	WHERE
	  `ordencompra`.ordencompra_id = $id_get AND
	  `".$prefijo."logistica`.`proveedor`.proveedor_id NOT IN
	  (SELECT
	  `cotizacion`.proveedor_id
	FROM
	  `ordencompra`
	  INNER JOIN `cotizacion` ON (`ordencompra`.cotizacion_id = `cotizacion`.cotizacion_id)
	WHERE
	  `ordencompra`.ordencompra_id = $id_get)";	
	$results=$base2->GetArray($sql);
	//print
	foreach ($results as $result){
		
		$sql="INSERT INTO ordencompramodtemp (proveedor_id, tipo, usuario_id, marcado) VALUES('".$result['proveedor_id']."', 0, '$nombreUsuario', 0)";
		$base2->Execute($sql);
		
	}
	
	
	
////////////////////////////////////////////////////////////////////////////////////////////////

$script_body='onload="refrescarTablaAnalisisCompraMod1('.$id_get.'); refrescarTablaAnalisisCompraMod2('.$id_get.') "';

$contenido='<center><table width="700" height="294" border="0" cellpadding="1" cellspacing="1" align="center">
  <tr>
    <th width="50%" height="25" align="center">Proveedor Asignado</th>
    <th width="50%" align="center">Proveedor(es) Disponible(s)</th>
  </tr>
  <tr>
    <td width="50%" height="191" valign="top"><div id="analisis"></div></td>
    <td width="50%" valign="top"><div id="analisis2"></div></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="button" class="boton" id="modAnalisisPrecio" value="Modificar" onClick="cambiarProveedorOC(\''.$nombreUsuario.'\','.$id_get.')"/></td>
  </tr>
</table>';

?>