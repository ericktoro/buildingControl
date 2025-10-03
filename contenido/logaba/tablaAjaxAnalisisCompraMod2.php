<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
	 }
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
$sql="SELECT ".$prefijo."logistica.proveedor.proveedor_id, 
  	  ".$prefijo."logistica.proveedor.proveedor_nombre, 
  	  ordencompramodtemp.marcado
	  FROM
      ordencompramodtemp
      INNER JOIN ".$prefijo."logistica.proveedor ON (ordencompramodtemp.proveedor_id = ".$prefijo."logistica.proveedor.proveedor_id)
      WHERE
      ordencompramodtemp.usuario_id = '$nombreUsuario' AND ordencompramodtemp.tipo = 0";
	//print $sql;  
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();	  
	$results=$base2->GetArray($sql);

	
?>
	<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
<?php 

foreach ($results as $result){
	if($result['marcado'] == 0){ $fondo=$color6; }
	else{ $fondo=$color5; }
?>		
	<tr bgcolor="<?=$fondo;?>" height="25">
		<td align="center" ondblclick="activarCambioProveedorOC(<?=$result['proveedor_id']?>,'<?=$nombreUsuario?>',<?=$opcion?>)" onclick="activarCambioColorProveedorOC(<?=$result['proveedor_id']?>,'<?=$nombreUsuario?>',<?=$opcion?>)"><?=$result['proveedor_nombre']?></td>
	</tr>	
<?php 
}
?>		
	 </table>
	 <?php 
}

?>