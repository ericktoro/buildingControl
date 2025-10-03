<?php
//$base4->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$fechaIngreso=date('d-m-Y H:i:s');
$fechaActual=date('Y-m-d');

$sql = "SELECT arriendoperiodo_nombre, arriendoperiodo_id FROM arriendoperiodo ORDER BY arriendoperiodo_nombre";
$menu_periodo = $base8->Execute($sql);	

$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="disabled=disabled"; }
else{ $accion=""; } 

 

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

//print '<br><br><br><br><br><br><br><br><br><br><br>'.$sql;
$script_body='onload="periodosDate();"';
		

	  /*************/		
				
$contenido='<div class="hero-unit">
            <p>Solicitud de Materiales</p>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="20">
				<input id="idProyecto" type="hidden" value="'.$idProyecto.'" />
				<input id="idUsuario" type="hidden" value="'.$nombreUsuario.'" />
	  			<th width="20%" align="center"></th>
				<th width="30%" align="left"></th>
				<th width="20%" align="center">Fecha Ingreso: </th>
				<th width="30%" align="left">'.$fechaIngreso.'</th>
			</tr>
			<tr height="20">
	  			<th width="20%" align="center">Partida: </th>
				<th width="30%" align="left">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,true,'','','id="presupuestopartida_id" onChange="vaciarTemporales(\''.$nombreUsuario.'\','.$idProyecto.',this.options[this.selectedIndex].value)"').'</th>
				<th width="20%" align="center">Fecha Obra: </th>
				<th width="30%" align="left"><input name="start_date" id="start_date" type="text" onkeydown="return false" value="'.$fechaIngreso.'" /></th>
			</tr>
			<tr height="20">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterial"></div></td>
			</tr>
			<tr height="20">
	  			<td width="100%" align="center" colspan="4"><div id="solicitudMaterialNew"></div></td>
			</tr>
			<tr height="20">
	  			<td width="70%" align="center" colspan="3"><textarea cols="80" rows="5" id="observacion" onkeypress="return soloLetras(event)"></textarea></td>
				<td width="30%" align="center">

						<button class="btn btn-primary" id="enviar" type="button" onClick="agregarSolicitudPresupuestoObra('.$idProyecto.',\''.$nombreUsuario.'\');"><i class="icon-ok icon-white"></i> Guardar</button>
						<button class="btn btn-primary" id="cancelar" type="button" onClick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
   
				</td>
			</tr>
			</table>
			</div>';











?>
