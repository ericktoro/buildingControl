<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="SELECT p.partida_nombre, pp.presupuestopartida_id,
	
		(SELECT 
			 ".$prefijo."LOGOBR.avance.avance_porcentaje
		 FROM
		     ".$prefijo."LOGOBR.avance
		 WHERE
		     ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
		 ORDER BY
		     ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1) as avance,
			
		 DATEDIFF('$fechaActual',(SELECT 
		     ".$prefijo."LOGOBR.avance.avance_fecha
		 FROM
			 ".$prefijo."LOGOBR.avance
		 WHERE
		 	 ".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
		 ORDER BY
			 ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1)) AS fecha
	
	 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' 
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$idProyecto')
		
        HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)
		
        ORDER BY p.partida_nombre ";		
	$menu_partidas = $base4->Execute($sql);	
		
    $sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'BOLET' OR documento_codigo = 'FACTU' 
			ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	
	//print $sql;
	
	
	/*******************/
	
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	if($cuenta_registros == 0){ $accion="disabled=disabled"; }
	else{ $accion=""; } 
	
	
$script_body='onload="refrescarTablaManoObraCosto(1); periodosDate();"';	

$contenido.='<fieldset>
			<legend>Mano Obra Costo</legend>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			 <tr height="25">
				<td align="right" width="12%">Fecha:</td>
				<td align="left" width="12%"><input name="start_date" id="start_date" class="date-pick" onkeydown="return false" value="'.$fechaActual.'" /></td>
				<td align="right" width="10%">Partida:</td>
				<td align="left" width="15%">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,false,'','','id="presupuestopartida_id"').'</td>
				<td align="right" width="10%">Costo :  </td>
				<td align="left" width="10%"><input id="monto" /></td>
				<td align="center" width="20%">';
if($cuenta_registros > 0){				
$contenido.='	<a href="javascript:agregarManoObraCosto('.$idProyecto.')"><img src="'.IMAGENES_DIR.'add.png" width="23px" height="23px" border="0" /></a>';
}
$contenido.='   </td>
			</tr>		

			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="detalle" class="div_ajax"></div></td>
			</tr>
			</table>
			</fieldset>';

?>