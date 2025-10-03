<?PHP
//$base8->debug=true;

    $idArriendoSolicitud=$_GET['idArriendoSolicitud'];
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql=" SELECT solicitudarriendo_comentario FROM  solicitudarriendo WHERE solicitudarriendo_id = $idArriendoSolicitud";
	$comentario=$base8->GetOne($sql);
	//print $sql;	

$contenido.='<br>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td width="40%" align="right">Comentario: </td>
				<td align="left" width="60%" ><textarea id="comentario" rows="8" cols="4">'.$comentario.'</textarea></td>
			</tr> 
			</table>	';

?>