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
	 
	 $sql="SELECT proveedor_nombre, proveedor_id FROM proveedor ORDER BY proveedor_nombre";
	 $menuProveedor=$base9->Execute($sql);
	 
	 $sql="SELECT MAX(proveedor_id) FROM proveedor";
	 $idMax=$base9->GetOne($sql);
	 
	 $sql="SELECT proveedor_nombre FROM proveedor WHERE proveedor_id = '$idMax'";
	 $nombreProveedor=$base9->GetOne($sql);
	 
	 $sql="SELECT COUNT(detallecotizaciontempproveedor_id) FROM detallecotizaciontempproveedor 
		   WHERE procesocompra_id = '$idProceso' AND usuario_id = '$nombreUsuario'";
	 $asignadoProveedores=$base2->GetOne($sql);
	 
?>	 
			<table width="60%" border="0" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="25">
			  		<th width="85%">Proveedor</th>
			  		<th width="5%"></th>
			  		<th width="5%"></th>
			  		<th width="5%"></th>
			 </tr>
			 <tr height="25" align="center">
			  		<td><?=$menuProveedor->GetMenu('idProveedor',$nombreProveedor,false,'','','id="idProveedor"')?></td>
			  		<td><a href="javascript:ventana(26,<?=$idProceso?>)"><img src="<?=IMAGENES_DIR ?>accept.png" width="23px" height="23px" border="0" /></a></td>
					<td><a href="javascript:ventana(25,<?=$idProceso?>)"><img src="<?=IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a></td>
			 		<td><?php if($asignadoProveedores > 0) {?><a href="javascript:ventana(27,<?=$idProceso?>)"><img src="<?=IMAGENES_DIR ?>mail.png" width="23px" height="23px" border="0" /></a><?php } ?></td>
			 </tr>	 
			 </table>
<?php 	 	  
}

?>