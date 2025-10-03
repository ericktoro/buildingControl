<?
//$base2->debug=true;
$id_get=$_GET['id_get'];
$idProceso=$_GET['idProceso'];
$idSolicitudMaterial=$_GET['idSolicitudMaterial'];
$idUsuario=$_GET['idUsuario'];

if(isset($_GET['opcion'])){ $opcion=$_GET['opcion']; }
else{ $opcion=0; }
$script_body='onload="refrescarTablaUnidadesMedidas('.$id_get.','.$idProceso.','.$idSolicitudMaterial.',\''.$idUsuario.'\','.$opcion.')"';

$contenido.='<fieldset>
			<legend>Solicitudes de Materiales</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="center" width="100%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar U.M</a>
				<div id="div_obras" style="background:'.$color10.'; display:none;">
 				 	<div id="uMedida"></div>
 				</div>	
				</td>
			</tr>	
			</table>
			</fieldset>';
	

?>
