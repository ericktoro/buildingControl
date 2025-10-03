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
      ordencompramodtemp.usuario_id = '$nombreUsuario' AND ordencompramodtemp.tipo = 1";
	//print $sql;  
	$resultado=$base2->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();	  
	$results=$base2->GetRow($sql);

	if($results['marcado'] == 0){ $fondo=$color1; }
	else{ $fondo=$color6; }
?>
	<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">	
	<tr bgcolor="<?=$fondo;?>" height="25">
		<td align="center"><?=$results['proveedor_nombre']?></td>
	</tr>		
	 </table>
	 <?php 
}

?>