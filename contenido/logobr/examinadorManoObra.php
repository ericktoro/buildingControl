<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];

//$script_body='onload="fechasValida(); refrescarTablaObrasIHP()"';
$script_body='onload="fechasValida()"';
$fechaActual=date('Y-m-d');

$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);	

$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 

$script_body='onload="periodosDate();"';


$contenido.='<center><fieldset>
			 <legend>Examinador Mano de Obra</legend>
			 <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />';
		/*	 
if($UsuarioProy == 0){
	
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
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
}
*/
$contenido.='<table width="650" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td width="20%" align="right">Desde: </td>
				<td width="30%" align="left"><input name="start_date" id="start_date" onkeydown="return false" value="'.$_POST['start_date'].'"/></td>
				<td width="20%" align="right">Hasta: </td>
				<td width="30%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$_POST['end_date'].'" /></td>
			 </tr>
			 <tr height="25">
				<td width="100%" align="center" colspan="4"><input type="button" id="generar" '.$accion.' class="boton" value="Aceptar" onclick="refrescarTablaExaminadorManoObra(1)"/></td>
			 </tr>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td><div id="examinador"></div></td>
			 </tr>
			 </table>
			 </fieldset>';

?>