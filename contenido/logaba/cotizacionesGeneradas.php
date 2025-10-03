<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');
$id_get=$_GET['id_get'];

$script_body='onload="refrescarTablaCotizacionesGeneradas('.$id_get.')"';

$contenido.='
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td colspan="3" width="100%"><div id="cotizacionesGeneradas"></div></td>
			</tr>
			</table>';

?>