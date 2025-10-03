<?php
//$base8->debug=true;

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$registros=$_GET['registros'];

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
			 
			 
			 
$contenido.='<br><br><br>
			<input type="hidden" id="registros" value="'.$registros.'">
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center">'.$menu_usuarios->GetMenu('usuario',$nombreUsua,false,'','','id="usuario"').'</td>
			</tr>
			<tr height="25">
				<td width="100%" align="center"><button class="btn btn-primary" type="button" id="generar" onclick="generarProcesoCompra(\''.$nombreUsuario.'\')"><i class="icon-thumbs-up icon-white"></i> Asignar</button>
				</td>
			</tr>
			</table>';

?>