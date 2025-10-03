<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');
	
	$sql="  SELECT p.partida_nombre, pp.presupuestopartida_id,
	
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
		
		
		/****************/
		
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A' AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
    $rs=$base8->GetArray($sql3);
    $periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	//print $sql;
$script_body='onload="refrescarTablaArriendos(1); fechasValida(); periodosDate();"';	

$contenido.='
			<div id="alerta" style="width: 280px; float: right; position: fixed; right: 2%; z-index: 1; bottom: 2%; display: none">				
			</div>
<div class="hero-unit">
             <p>Arriendos</p>
            <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center">Busqueda: <input type="text" id="busqueda" />
				<button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaArriendos(1)"><i class="icon-search icon-white"></i> Buscar</button>
				<button class="btn btn-primary" type="button" id="limpiar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
				</td>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="detalle" class="div_ajax"></div></td>
			</tr>

			 <tr height="25">
				<td align="right" width="10%">Desde: <input id="idArriendo" type="hidden" size="4"  /></td>
				<td align="left" width="15%"><input name="start_date" id="start_date" onkeydown="return false" />
											 </td>
				<td align="right" width="10%">Hasta: </td>
				<td align="left" width="15%"><input name="end_date" id="end_date" onkeydown="return false" /></td>
				<td align="right" width="10%">Partida: </td>
				<td align="left" width="30%">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,true,'','','id="presupuestopartida_id"').'</td>
				<td align="right" width="10%"><button class="btn btn-primary" type="button" onclick="agregarArriendoControlFinal(\''.$nombreUsuario.'\')"><i class="icon-plus icon-white"></i></button></td>
			</tr>		

			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="detalleArriendo"></div></td>
			</tr>
			</table>
			</div>';
//<a href="javascript:agregarArriendoControlFinal(\''.$nombreUsuario.'\')">.</a>
?>