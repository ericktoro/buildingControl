<?PHP
//$base8->debug=true;

    $idArriendoSolicitud=$_GET['idArriendoSolicitud'];
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql=" SELECT solicitudarriendo_cantidad FROM  solicitudarriendo WHERE solicitudarriendo_id = $idArriendoSolicitud";
	$result=$base8->GetOne($sql);
	//print $sql;	

$contenido.='<fieldset>
			<legend>Extender Arriendo</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td width="40%" align="right">Cantidad: </td>
				<td align="left" width="60%" ><input type="text" id="cantidad" value="'.$result.'" ></td>
			</tr> 
			<tr height="25">
				<td align="center" width="100%" colspan="2"><input type="button" class="boton" id="Generar" value="Generar" onClick="generarExtensionArriendo('.$idArriendoSolicitud.')"/></td>
			</tr> 
			</table>			
			</fieldset>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?> 