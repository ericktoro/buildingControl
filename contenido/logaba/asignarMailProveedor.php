<?
//$base4->debug= true;
//recuperacion de variables
$idProceso=$_GET["idProceso"];
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$script_body='onload="refrescarTablaCorreosProveedores('.$idProceso.')"';

$contenido.='<fieldset>
			<legend>Generar Correo Proveedor</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td colspan="3" width="100%"><div id="correosProveedores"></div></td>
			</tr>
			</table>
			</fieldset>';
	
?>
