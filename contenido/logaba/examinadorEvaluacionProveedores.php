<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');

$script_body='onload="refrescarTablaExaminadorEvaluacionProveedor(1)"';
//refrescarTablaCompraPorPartida();
/*
$contenido.='<fieldset>
			<legend>Examinador de Compras Por Partida</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%"></td>
				<td align="center" width="33%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar Obras</a>
				<div id="div_obras" style="background:'.$color10.'; display:none;">
 				 	<div id="obras"></div>
 				</div>	
				</td>
				<td width="33%"></td>
			</tr>
			</table>';
*/			
$contenido.='<fieldset>
			 <legend>Examinador de Evaluaciones de Proveedores</legend>
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%"><div id="examinador" class="div_ajax"></div></td>
			</tr>
			</table>';

$contenido.='</fieldset>';

?>