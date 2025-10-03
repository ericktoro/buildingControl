<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$script_body='onload="refrescarTablaArriendosExtensionSolicitud()"';

$contenido.='
			<div class="hero-unit">
            <p>Solicitudes de Extension de Arriendos</p>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			
			<tr height="25">
				<td colspan="3" width="100%"><div id="detalle"></div></td>
			</tr>
			</table>
			</div>';

?>