<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');

$script_body='onload="refrescarTablaExaminadorEvaluacionProveedorPromedio(1)"';

		
$contenido.='<fieldset>
			 <legend>Examinador de Evaluaciones de Proveedores (Promedio)</legend>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%"><div id="examinador" class="div_ajax"></div></td>
			</tr>
			</table>';

$contenido.='</fieldset>';

?>