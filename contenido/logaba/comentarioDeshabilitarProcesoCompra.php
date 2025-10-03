<?PHP
//$base8->debug=true;

    $procesocompra_id=$_GET['procesocompra_id'];
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	


$contenido.='<br><br>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="40">
				<td align="center" width="100%" ><textarea id="comentario" rows="8" cols="56"></textarea></td>
			</tr> 
			<tr height="20">
				<td align="center" width="100%" ><button class="btn btn-primary" type="button" onclick="deshabilitarProcesoCompra('.$procesocompra_id.')"><i class="icon-ok icon-white"></i> Desabilitar</button></td>
			</tr> 
			</table>';
			
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>