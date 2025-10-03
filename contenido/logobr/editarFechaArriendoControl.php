<?php
//include("../../lib/config.php");
$idProyecto=$_COOKIE['Obra'];
//session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');


	$arriendoControl = $_GET['arriendo_control'];
	$arriendo = $_GET['arriendo_id'];
	
	//print 'ddd'.$arriendoControl;
	
   $sql="SELECT 
	arriendocontrol.arriendocontrol_fdesde,
	arriendocontrol.arriendocontrol_fhasta,
	arriendocontrol.presupuestopartida_id,
	`".$prefijo."LOGPRE`.`partida`.partida_nombre,
	`".$prefijo."LOGPRE`.`partida`.partida_codigo
	FROM
	arriendocontrol
	INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (arriendocontrol.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
	INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
	WHERE
	arriendocontrol.arriendocontrol_id = $arriendoControl";
	$fechas=$base8->GetRow($sql);
	
	$sql="  SELECT 
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
			  `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id as partida_codigo
			FROM
			  `".$prefijo."LOGPRE`.`presupuesto`
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGPRE`.`presupuesto`.presupuesto_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuesto_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `".$prefijo."LOGPRE`.`presupuesto`.proyecto_codigo = $idProyecto 
			ORDER BY
			   `".$prefijo."LOGPRE`.`partida`.partida_nombre";
$partida = $base2->Execute($sql);

		
$sql="  SELECT 
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre
			FROM
			  `".$prefijo."LOGPRE`.`presupuesto`
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGPRE`.`presupuesto`.presupuesto_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuesto_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			WHERE
			  `".$prefijo."LOGPRE`.`presupuesto`.proyecto_codigo = $idProyecto AND `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id = ".$fechas['presupuestopartida_id']."
			ORDER BY
			   `".$prefijo."LOGPRE`.`partida`.partida_nombre";		
		
		
$partidaNombre = $base2->GetOne($sql);	
	
if($arriendo>0 && $arriendoControl>0)
{
$script_body='onload="fechasValida()"';	
$contenido.='
<br><br>
			
		<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
		    <tr>
				<td align="left">Partida</td>
				<td align="left">'.$partida->GetMenu('partida_codigo',$partidaNombre,true,'','','id="partida" ').'</td>
			</tr>
			<tr>
				<td align="left">Nueva Fecha Inicio :</td>
				
				<td  align="left">
					<input name="start_date" id="start_date" onkeydown="return false" value="'.$fechas['arriendocontrol_fdesde'].'"/>
				</td>
			</tr>
			<tr>
				<td  align="left">Nueva Fecha de Termino :</td>
				
				<td  align="left">
					<input name="end_date" id="end_date" onkeydown="return true"  value="'.$fechas['arriendocontrol_fhasta'].'"  />
				</td>
				
				</tr>
		</table><br><br>
		<center><button class="btn btn-primary" type="button" id="Guardar" onclick="editarFechaArriendoControl('.$arriendoControl.','.$arriendo.')"><i class="icon-ok icon-white"></i> Aceptar</button></center>

';
}



?>