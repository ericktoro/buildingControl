<?php

//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];
//$idProyecto=1026;
	
$fechaActual=date('Y-m-d');


$sql3= "SELECT pe.periodo_codigo FROM remuneracion.periodo AS pe INNER JOIN LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

if($cuenta_registros == 0){ $accion="-1"; }
else{ $accion="1"; } 

list($mes,$ano,) = explode("-",$periodo);

    
	$sql = "SELECT 
	          DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%m-%Y' ) as copreqperiodo_fecha,
			  DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%m-%Y' ) as copreqperiodo_fecha2	  
			FROM
			  copreqperiodo
			WHERE
			  copreqperiodo.copreqperiodo_fecha > DATE_SUB(CURDATE(), INTERVAL 18 MONTH) AND
			  copreqperiodo.copreqperiodo_tipo = $accion AND date_format(copreqperiodo_fecha, '%Y%m') >= '".$ano.$mes."'
			GROUP BY 
			  DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%m-%Y' )
			ORDER BY
			  DATE_FORMAT(copreqperiodo.copreqperiodo_fecha, '%Y-%m' ) DESC";

	$menu_fecha = $base8->Execute($sql);	


$contenido.='<fieldset>
			<legend>Reprocesar Mano de Obra Personal Superior</legend>';

$contenido.='<table width="100%" id="demo" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				 <td align="right" width="50%">Periodo Copre:</td>
	             <td align="left" width="50%">'.$menu_fecha->GetMenu('copreqperiodo_id','',false,'','','id="copreqperiodo_id" title="Periodo a Reprocesar, el periodo se compone entre el 21 del mes anterior y el 20 del periodo seleccionado"').'</td>
			</tr>
			<tr height="25">	 
				 <td align="center" width="100%" colspan="2"><input type="button" name="Submit" class="boton" value="Aceptar" onClick="refrescarTablaReprocesarManoObraPersonalSup()" title="Presione para Reprocesar Mano de Obra Personal Superior" /></td>
			</tr>
			<tr height="25">	 
				 <td align="center" width="100%" colspan="2"><div id="detalle"></div></td>
			</tr>
			</table>			
			
			</fieldset>';






?>
