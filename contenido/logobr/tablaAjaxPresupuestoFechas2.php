<?
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idFechaSolicitud']))
     {
          $idFechaSolicitud = $_REQUEST['idFechaSolicitud'];
     }

$sql="SELECT detallesolicitudmaterialtemp_cantidad FROM detallesolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '$idFechaSolicitud'";
$cantidad=$base8->GetOne($sql);

$sql="SELECT SUM(fechasolicitudmaterialtemp_cantidad) FROM fechasolicitudmaterialtemp WHERE detallesolicitudmaterialtemp_id = '$idFechaSolicitud'";
$cantidadSuma=$base8->GetOne($sql);

$sobra = $cantidad - $cantidadSuma;

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr >
	  			<td width="30%" align="left">Cantidad: </td>
				<td width="70%" align="left" colspan="2"><input id="cantidadFecha" type="text" class="input-medium" value="'.$sobra.'" onBlur="validarMontoFechaPresu(this.value)">
														 <input id="cantidadFechaFinal" type="hidden" size="6" value="'.$sobra.'"></td>
			</tr>			
			</table>';
}
?>
