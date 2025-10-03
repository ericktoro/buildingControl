<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso']))
     {
          $idProceso = $_REQUEST['idProceso'];
	 }	  
	 
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
 
	 //QUERY LISTADO DATOS EN LA TABLA
     $sql="SELECT d.*, p.proveedor_nombre 
     	   FROM ".$prefijo."LOGABA.detallecotizaciontempproveedor AS d 
     	   JOIN ".$prefijo."logistica.proveedor AS p ON d.proveedor_id = p.proveedor_id  
		   WHERE d.procesocompra_id = '$idProceso' AND d.usuario_id = '$nombreUsuario'";
	 $results=$base2->GetArray($sql);

?>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="95%" align="center">Proveedor</th>
			<th width="5%" align="center"></th>
	</tr>
<?       
	 $x=0;
     foreach($results AS $result)
     {	 
     $sql="SELECT dc.generar_correo, p.proveedor_email
     	   FROM ".$prefijo."LOGABA.detallecotizaciontempproveedor dc 
     	   JOIN ".$prefijo."logistica.proveedor p ON dc.proveedor_id = p.proveedor_id
     	   WHERE dc.detallecotizaciontempproveedor_id = '".$result['detallecotizaciontempproveedor_id']."'";
	 $estado=$base2->GetRow($sql);
	 //print $sql;
	 if($estado['generar_correo'] == 0){ $check=""; }
	 else{ $check="checked"; }
     
?>
    <tr height="25">
	   <td class="sized1"><?=$result['proveedor_nombre']; ?></td>
	   <td class="sized1"><?php if($estado['proveedor_email'] != ""){ ?><input type="checkbox" name="check<?=$x?>" <?=$check?> onClick="generarCorreoProveedor(<?= $result['detallecotizaciontempproveedor_id']; ?>,<?= $estado; ?>,<?= $idProceso; ?>)"><?php } ?></td>
   </tr>
<? 
	$x++;
     }
?>
</table>
<?php 
}
?>
