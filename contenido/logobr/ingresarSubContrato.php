<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	//////////////////////////////////////////////////////////////


$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 

$script_body='onload="fechasValida(); periodosDate();"';

	$sql = "SELECT proveedor_nombre, proveedor_id 
		    FROM proveedor ORDER BY proveedor_nombre";
	$menu_proveedor = $base9->Execute($sql);

$contenido.='
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="25%" align="right">Nombre Regularizacion: </td>
				<td align="left" width="75%" ><input type="text" id="nombreArriendo" /></td>
			</tr> 
			<tr height="25">
				<td width="50%" align="right">Proveedor: </td>
				<td align="left" width="75%" >'.$menu_proveedor->GetMenu('proveedor_id',$proveedor_nombre,true,'','','id="proveedor_id"').'<a href="javascript:ventana(90)">Buscar</a></td>
			</tr> 
			<tr height="25">
				<td align="right">N Factura: </td>
				<td align="left"><input type="text" id="nfactura" /></td>
			</tr> 
			<tr height="25">
				<td align="right">Orden de Compra: </td>
				<td align="left"><input type="text" id="ocompra" /></td>
			</tr> 			
			<tr height="25">
				<td align="right">Desde: </td>
				<td align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$_POST['start_date'].'"/></td>
			</tr> 
			<tr height="25">
				<td align="right">Hasta: </td>
				<td align="left"><input name="end_date" id="end_date" onkeydown="return false" /></td>
			</tr>		
			<tr height="25">
				<td align="right">Monto Contratado: </td>
				<td align="left"><input type="text" id="facturacion" /></td>
			</tr>
			<tr height="25">
				<td align="right">Monto Mano Obra: </td>
				<td align="left"><input type="text" id="manoobra" /></td>
			</tr>
			<tr height="25">
				<td align="right">Monto Material: </td>
				<td align="left"><input type="text" id="material" /></td>
			</tr>
			<tr height="50">
				<td width="100%" align="center" colspan="2"><button class="btn btn-primary" '.$accion.' id="Aceptar" type="button" onclick="ingresarSubContrato('.$idProyecto.',\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr> 
			</table>';

?>