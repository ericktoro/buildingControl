<?php 
//$base8->debug=true;
$idPartida=$_GET['idPartida'];
$pagina=$_GET['pagina'];
$idProyecto=$_COOKIE['Obra'];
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


$sql="SELECT 
	  presupuestopartida.presupuestopartida_partidacantidad,
	  `".$prefijo."LOGABA`.`umedida`.umedida_corto
	  FROM
	  presupuestopartida
	  INNER JOIN partida ON (presupuestopartida.partida_id = partida.partida_codigo)
	  INNER JOIN `".$prefijo."LOGABA`.`umedida` ON (partida.umedida_codigo = `".$prefijo."LOGABA`.`umedida`.umedida_id)
	  WHERE
	  presupuestopartida.presupuestopartida_id = $idPartida";
$results= $base4->GetRow($sql);	  

$script_body='onload="fechaCargar(); periodosDate();"';	

$contenido='<table width="100%">
				<tr height="25"><input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
					<td align="right" width="30%"> Fecha: </td>
					<td align="left" width="70%"><input type="text" name="start_date" id="start_date" onkeydown="return false" value="'.$fechaActual.'" /></td>
				</tr>
				<tr height="25">
					<td align="right"> % Avance: </td>
					<td align="left"><input type="text" id="avance"></td>
				</tr>
				<tr height="25">
					<td align="right"> Presupuestado: </td>
					<td align="left">'.formatoNumero2($results['presupuestopartida_partidacantidad'],2).' - '.$results['umedida_corto'].'</td>
				</tr>
				<tr height="25">
					<td align="right"> Cantidad Avance: </td>
					<td align="left"><input type="text" id="cantidad"> - '.$results['umedida_corto'].'</td>
				</tr>
				<tr height="25">
					<td align="right"> Observacion: </td>
					<td align="left"><textarea cols=23 rows=3 id="observacion">
									 </textarea> </td>
				</tr>
				<tr height="25">
					<td align="right"> Comentario Reabrir Partida : </td>
					<td align="left"><textarea cols=23 rows=3 id="comentario">
									 </textarea> </td>
				</tr>
				<tr height="25">
	  				<td align="center" colspan="2"><button class="btn btn-primary" '.$accion.' type="button" id="aceptar" onclick="generarAvancePartida2('.$idPartida.','.$idProyecto.','.$pagina.')"><i class="icon-ok icon-white"></i> Aceptar</button></td>
  				</tr>
			</table>';




?>