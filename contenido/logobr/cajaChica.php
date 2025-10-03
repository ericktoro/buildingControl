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
	
	
		/*************/
	
		
    $sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'BOLET' OR documento_codigo = 'FACTU' ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'BOLET' OR documento_codigo = 'FACTU' ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql = "SELECT proveedor_nombre, proveedor_id 
		    FROM proveedor ORDER BY proveedor_nombre";
	$menu_proveedor = $base9->Execute($sql);
	
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	if($cuenta_registros == 0){ $accion="disabled=disabled"; }
	else{ $accion=""; } 
	
	//print $sql;
$script_body='onload="refrescarTablaCajaChica(1); periodosDate();"';	

$contenido.='<div class="hero-unit">
             <p>Caja Chica</p>
             <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" >			
			 <tr >
				<td align="left" width="16%">Fecha:</td>
				<td align="left" width="16%"><input name="start_date" id="start_date" class="input-medium" onkeydown="return false" value="'.$fechaActual.'" /></td>
				<td align="left" width="16%">Documento: </td>
				<td align="left" width="16%">'.$menu_tipodocumento->GetMenu('documento_id',$documento_nombre,false,'','','id="documento_id"  class="input-medium"').' </td>
				<td align="left" width="16%">Recurso: </td>
				<td align="left" width="16%"><input type="hidden" id="idRecurso"> <input type="text" id="recurso" onkeypress="autocompletar(3,this.value)" onkeyup="autocompletar(3,this.value)" onclick="autocompletar(3,this.value)"  class="input-medium" /><p id="response"></p></td>
			
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			  <tr height="25">	
			    <td align="left" width="16%">Folio: </td>
			    <td align="left" width="16%"><input id="folio"  class="input-medium" /></td>
				<td align="left" width="16%">Partida:</td>
				<td align="left" width="16%">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,false,'','','id="presupuestopartida_id"  class="input-medium"').'</td>
				<td align="left" width="16%">Cantidad:  </td>
				<td align="left" width="16%"><input id="cantidad" onkeypress=" return soloNumeros(event)"  class="input-medium"/></td>
 
			  </tr>
			</table>

			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">	
				<td align="left" width="16%">P. Unitario:  </td>
				<td align="left" width="16%"><input id="monto"  class="input-medium"/></td>
				<td align="left" width=16%">Proveedor:</td>
				<td align="left" width="16%">'.$menu_proveedor->GetMenu('proveedor_id',$proveedor_nombre,true,'','','id="proveedor_id"  class="input-medium"').'</td>
				<td align="left" width="16%"></td>
				<td align="left" width="16%">';
if($cuenta_registros > 0){				
$contenido.='	<button class="btn btn-primary" type="button" onclick="agregarCajaChica('.$idProyecto.')"><i class="icon-plus icon-white"></i> Ingresar</button>';
}
$contenido.='  </td>
			</tr>		
             <tr height="25">
				<td width="100%" align="center" colspan="6"><div id="detalle"></div></td>
			</tr>
			</table>
			</div>';

?>