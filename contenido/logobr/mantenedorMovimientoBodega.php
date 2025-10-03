<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
	
$fechaActual=date('Y-m-d');

$sql = "SELECT CONCAT(IF(tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',tipomovimiento_nombre) AS tipomovimiento_nombre, 
        tipomovimiento_id
		FROM tipomovimiento";
$menu_tipomovimiento = $base8->Execute($sql);	

$sql = "SELECT documento_nombre, documento_codigo
  		FROM tipodocumento
		WHERE documento_movbod = -1";
$menu_tipodocumento = $base10->Execute($sql);

$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

//if($cuenta_registros == 0){ $accion="disabled=disabled"; }
//else{ $accion=""; } 

/*	
$sql="SELECT proveedor_nombre, proveedor_id FROM proveedor ORDER BY proveedor_nombre";
$menuProveedor=$base9->Execute($sql);
*/
$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_codigo = '$idProyecto' AND proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
$UsuarioProy=$base6->GetOne($sql);

if($cuenta_registros > 0){
$script_body='onload="refrescarTablaMantenedorSolicitudes(1); fechasValida(); periodosDate();"';
}
$contenido.='<div class="hero-unit">
			<p>Mantenedor de Movimientos de Bodegas</p>';

$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
 			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<tr height="25">
			  <td align="left">Tipo:</td>
 			  <td align="left">'.$menu_tipomovimiento->GetMenu('tipomovimiento_id',$tipomovimiento_nombre,true,'','','id="tipomovimiento_id" onChange="cargar_menusTipoDocumento2(this.options[this.selectedIndex].value)"').'</td>
			  <td align="left">Documento</td>
			  <td align="left">'.$menu_tipodocumento->GetMenu('documento_id',$documento_nombre,false,'','','id="documento_id"').'</td>
  			  <td align="left">Numero:</td>
			  <td align="left"><input name="folio_id" type="text" id="folio_id" ></td>
			</tr>
			<tr height="25">
				<td align="left">Desde: </td>
				<td align="left"><input name="start_date" id="start_date"  onkeydown="return false"value="'.$fechaActual.'"/></td>
				<td align="left">Hasta: </td>
				<td align="left"><input name="end_date" id="end_date" onkeydown="return false" /></td>
				<td align="left">N Documento</td>
			  	<td align="left"><input name="ordencompra_id" type="text" id="ordencompra_id"></td>
			</tr>
			<tr height="25">
				<td width="100%" colspan="6" align="center"><button class="btn btn-primary" type="button"  '.$accion.' id="buscar" onclick="refrescarTablaMantenedorSolicitudes(1)"><i class="icon-search icon-white"></i> Buscar</button>
														    <button class="btn btn-primary" type="button"  onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			</tr>
			
			</table>
			';
$contenido.='<div id="detalle"></div>
			</div>';

?>