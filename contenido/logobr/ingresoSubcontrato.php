<?php
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
    $fechaFinal = date('Y-m-d', strtotime(date('Y-m-d')." + 1 month"));
	
	//////////////////////////////////////////////////////////////


	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	//if($cuenta_registros == 0){ $accion="disabled=disabled"; }
	//else{ $accion=""; } 

	
	$sql="DELETE FROM subcontratodetalletemp WHERE usuario_id = '$nombreUsuario'";
	$base8->Execute($sql);

	
	$sql = "SELECT proveedor_nombre, proveedor_id 
		    FROM proveedor ORDER BY proveedor_nombre";
	$menu_proveedor = $base9->Execute($sql);
	
	$tipos = '<select id="tipo" title="Asesorias: No Aplicara el punto 3 del Subcontrato (Garantias) <br> No Asesoria (No Incluye Garantias): No Aplicara el punto 3 del Subcontrato (Garantias)    <br> Otros: Aplicara el punto 3 del Subcontrato (Garantias) ">
			  <option value="1">Asesorias</option>
			  <option value="3">No Asesoria (No Incluye Garantias)</option>
			  <option value="2">Otros</option>
			  <option value="4">No Incluye Garantias / Incluye Retenciones</option>
			</select>';
			
$script_body='onload=" periodosDate();"';	

$contenido='
			<div class="hero-unit">
			<p>Ingreso Sub Contrato</p>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" id="demo" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td align="right" width="50%">Nombre Sub Contrato: </td>
				<td align="left" width="50%"><input type="text" id="nombreSubContrato" size="40" title="Nombre Subcontrato (Titulo)" /></td>
			</tr> 
			<tr height="25">
				<td align="right" width="50%">Subcontratista: </td>
				<td align="left" width="50%">'.$menu_proveedor->GetMenu('proveedor_id',$proveedor_nombre,true,'','','id="proveedor_id" title="Seleccione Subcontratista"').'<a href="javascript:ventana(46)">Buscar</a></td>
			</tr> 
			<tr height="25">
				<td align="right" width="50%">Tipo Subcontrato: </td>
				<td align="left" width="50%">'.$tipos.'</td>
			</tr> 
		    <tr height="25">
				<td align="right" width="50%">Fecha Inicio: </td>
				<td align="left" width="50%"><input name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'" title="Fecha Inicio" /></td>
			</tr> 
			<tr height="25">
				<td align="right" width="50%">Fecha Hasta: </td>
				<td align="left" width="50%"><input name="end_date" id="end_date" onkeydown="return false" value="'.$fechaFinal.'" title="Fecha Termino" /></td>
			</tr> 
			<tr height="25">
				<td align="right" width="50%">Tipo(s) Documento(s) en Garantia: </td>
				<td align="left" width="50%"><input type="text" id="tiposDocumentos" size="40" title="Tipo(s) de Documento(s) por el cual el Subcontratista deja una Garantia por lo trabajos contratados, ej: Letra, Cheque" /></td>
			</tr> 
			<tr height="25">
				<td align="right" width="50%">Documento(s) Anexo(s): </td>
				<td align="left" width="50%"><input type="text" id="documentosAnexos" size="40" title="Documentos lo cuales forman parte del contrato, ej: Anexos, Cotizaciones, etc." /></td>
			</tr>
			<tr height="25">
				<td align="right" width="50%">Retencion %: </td>
				<td align="left" width="50%"><input type="text" id="retencion" value="5" title="Porcentaje(%) de Retencion que se aplica a los Estados de Pagos" /></td>
			</tr>
			<tr height="50">
				<td width="100%" align="center" colspan="2"><button class="btn btn-primary"  id="Aceptar" '.$accion.' type="button" onClick="refrescarTablaIngresoSubContrato()" title="Activara el modulo para el ingreso del detalle del Subcontrato (Partidas, Cantidades, Precios)"><i class="icon-ok icon-white"></i> Aceptar</button></td>
			</tr> 
			<tr height="50">
				<td width="100%" align="center" colspan="2"><div id="detalle" class="div_ajax"></div></td>
			</tr> 
			</table>
			</div>';


?>