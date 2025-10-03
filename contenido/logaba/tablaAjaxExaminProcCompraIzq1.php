<?PHP
include ("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

//$script_body='onload="refrescarTablaProcesoCompra(); refrescarTablaObras(); vaciarTemporalProcesoCompra(\''.$nombreUsuario.'\')"';

	
			 $sql="
					SELECT 
					  ".$prefijo."innet.usuario.usuario_nombreapellido,
					  ".$prefijo."innet.usuario.usuario_nombre
					FROM
					  ".$prefijo."innet.usuario
					  INNER JOIN ".$prefijo."innet.acceso ON (".$prefijo."innet.usuario.usuario_nombre = ".$prefijo."innet.acceso.usuario_nombre)
					  INNER JOIN accesobras ON (".$prefijo."innet.usuario.usuario_nombre = accesobras.usuario_id)
					WHERE
					  ".$prefijo."innet.acceso.sistema_id = 10 AND 
					  (".$prefijo."innet.acceso.perfil_id = 10 OR 
					  ".$prefijo."innet.acceso.perfil_id = 20 OR 
					  ".$prefijo."innet.acceso.perfil_id = 70 OR 
					  ".$prefijo."innet.acceso.perfil_id = 130 OR 
					  ".$prefijo."innet.acceso.perfil_id = 140) AND 
					  accesobras.proyecto_codigo = $idProyecto
				   ORDER BY
				      ".$prefijo."innet.usuario.usuario_nombreapellido";
			 $menu_usuarios = $base2->Execute($sql);
?>
            <fieldset>
			<legend>Personal</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="23">
				<td width="100%" align="right"><a href="javascript:location.href='?go=examinadorProcesosCompra';"><img src="<?= IMAGENES_DIR ?>refresh.png" width="23px" height="23px" border="0" /></td>
			</tr>
			<tr height="25">
				<td width="100%" align="center"><?=$menu_usuarios->GetMenu('usuario',$nombreUsua,'0:MOSTRAR TODOS','','','id="usuario"')?></td>
			</tr>
			<tr height="25">
				<td width="100%" align="center"><input type="button" id="generar" class="boton" value="Mostrar" onclick="refrescaTablas(1)"/></td>
			</tr>
			</table>
			</fieldset>
			
<?php 
}
?>