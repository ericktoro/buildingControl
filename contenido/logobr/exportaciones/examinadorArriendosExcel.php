<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");

//$base8->debug=true;

     $idProyecto=$_COOKIE['Obra'];
    		
	 $fechaActual=date('Y-m-d');	
	 
	 $sql=" SELECT 
			  *,
			  date_format(arriendo_fdesde, '%d-%m-%Y') AS arriendo_fdesde,
			  date_format(arriendo_fhasta, '%d-%m-%Y') AS arriendo_fhasta,
			  arriendoperiodo.arriendoperiodo_nombre,
			  DATEDIFF(arriendo_fhasta, arriendo_fdesde) + 1 AS dias,
			  `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_precio,
			  DATEDIFF(arriendo_fhasta,'$fechaActual') + 1 AS diasRest
			FROM
			  arriendo
			  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detalleordencompra` ON (arriendo.detalleordencompra_id = `".$prefijo."LOGABA`.`detalleordencompra`.detalleordencompra_id)
			  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_id)
			WHERE proyecto_id = '$idProyecto' 
              ";  			 
	 if (isset($_GET['start_date']) && isset($_GET['end_date']) ){ $sql.=" AND arriendo_fdesde >= '".$_GET['start_date']."' AND arriendo_fdesde <= '".$_GET['end_date']."' "; }		 
	 if ($_GET['arriendo_id'] != ""){ $sql.=" AND arriendo_id = '".$_GET['arriendo_id']."' "; }
	 if ($_GET['estado'] == 0){ $sql.=""; }		
	 if ($_GET['estado'] == 1){ $sql.=" AND arriendo_estado = 1 "; }	 
	 if ($_GET['estado'] == 2){ $sql.=" AND arriendo_estado = 2 "; }
     $sql.=" ORDER BY arriendo_nombre";

    $resultado= $base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
	//contar 

	$sql= " SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  `".$prefijo."remuneracion`.`empresa`.empresa_nombre
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	$proyecto= $base8->GetRow($sql);

?>
<table width="100%" cellpadding="0" cellspacing="0" border="1">
	<tr height="25">
    	<td align="center" colspan="10">  
			 <h3><?=$proyecto['proyecto_nombre'] ?> - <?=$proyecto['empresa_nombre'] ?></h3>
		</td>
	</tr>		
</table>

<table width="100%" cellpadding="0" cellspacing="0" border="1">

			
<?php 
			
			foreach ($results as $result){
			
			$totalConsumoFinal=0;
			$totalDias=0;
			$total = $result['dias'] * $result['arriendo_valordia'];
			if($result['arriendo_estado'] == 1) { $estado = 'Activo'; }
			else { $estado='Terminado'; }					
?>
        <tr height="25">
				<th width="5%">Folio</th>
				<th width="15%">Arriendo</th>
				<th width="5%">O.C</th>
				<th width="5%">Valor O.C</th>
				<th width="5%">Valor Dia</th>
				<th width="10%">Fecha Desde / Hasta</th>
				<th width="5%">Periodo</th>
				<th width="5%">Dias</th>
				<th width="5%">Total</th>
			    <th width="7%">Estado</th>				
		</tr>
		<tr height="25">
			<td class="total" align="center"><?=$result['arriendo_id'];?> </td>			
			<td class="total" align="left"><?=$result['arriendo_nombre'];?></td>
			<td class="total" align="center"><?=$result['ordencompra_id'];?></td>
			<td class="total" align="right">$ <?=formatoNumero($result['detallecotizacion_precio']);?></td>
			<td class="total" align="right">$ <?=formatoNumero($result['arriendo_valordia']);?></td>
			<td class="total" align="center"><?=$result['arriendo_fdesde'];?> / <?=$result['arriendo_fhasta'];?></td>
			<td class="total" align="center"><?=$result['arriendoperiodo_nombre'];?></td>
			<td class="total" align="center"><?=$result['dias'];?></td>
			<td class="total" align="right">$ <?=formatoNumero($total);?></td>
			<td class="total" align="left"><?=$estado;?> ( <?=$result['diasRest']?> )</td>
			
		</tr>	
		
	    <tr height="25">
			<td class="total" colspan="10" align="left">Consumos</td>				
		</tr>		
		   <tr height="25">
				<td class="total3" width="5%" align="center">Folio</td>
				<td class="total3" width="15%" align="center">Fecha Desde</td>
				<td class="total3" width="15%" colspan="3" align="center">Fecha Hasta</td>
				<td class="total3" width="5%" colspan="2" align="center">Partida</td>
				<td class="total3" width="5%" align="center">Valor Dia</td>
				<td class="total3" width="10%" align="center">Dias</td>
				<td class="total3" width="5%" align="center">Total</td>			
			</tr>
 				
<?php

            $sql= " SELECT 
			          `arriendocontrol`.arriendocontrol_id,
					  date_format(`arriendocontrol`.arriendocontrol_fdesde, '%d-%m-%Y') AS arriendocontrol_fdesde,
					  date_format(`arriendocontrol`.arriendocontrol_fhasta, '%d-%m-%Y') AS arriendocontrol_fhasta,
					  `arriendo`.arriendo_valordia,
					  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
					  DATEDIFF(`arriendocontrol`.arriendocontrol_fhasta, `arriendocontrol`.arriendocontrol_fdesde) + 1 AS dias,
					  DATEDIFF(`arriendocontrol`.arriendocontrol_fhasta, `arriendocontrol`.arriendocontrol_fdesde) AS diasReal
					FROM
					  `arriendocontrol`
					  INNER JOIN `arriendo` ON (`arriendocontrol`.arriendo_id = `arriendo`.arriendo_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`arriendocontrol`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
					  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
					WHERE
					  `arriendocontrol`.arriendo_id = ".$result['arriendo_id'];
            $resultados= $base8->GetArray($sql);
          
            foreach ($resultados as $resultx){
			
			$totalConsumo = $resultx['arriendo_valordia'] * $resultx['dias'];
			
			?>
				 <tr height="25">
					<td class="total" width="5%" align="center"><?=$result['arriendo_id'];?>.<?=$resultx['arriendocontrol_id'];?></td>
					<td class="total" width="15%" align="center"><?=$resultx['arriendocontrol_fdesde'];?></td>
					<td class="total" width="15%" colspan="3" align="center"><?=$resultx['arriendocontrol_fhasta'];?></td>
					<td class="total" width="5%" colspan="2" align="left"><?=$resultx['partida_nombre'];?></td>
					<td class="total" width="5%" align="right">$ <?=formatoNumero($resultx['arriendo_valordia']);?></td>
					<td class="total" width="10%" align="center"><?=$resultx['dias'];?></td>
					<td class="total" width="5%" align="right">$ <?=formatoNumero($totalConsumo);?></td>			
				 </tr>
			
			<?php
			       $totalConsumoFinal = $totalConsumoFinal + $totalConsumo;
				   $totalDias = $totalDias + $resultx['dias'];
			
			}
			
			if($totalConsumoFinal <> $total){ $class="total4"; }
			else{ $class="total5"; }
			
			?>
			
			<tr height="25">
					<td class="total" colspan="8"></td>
					<td class="total" align="center"><h4><?=$totalDias;?></h4></td>
					<td class="<?=$class;?>" align="right"><h4>$ <?=formatoNumero($totalConsumoFinal);?></h4></td>			
				 </tr>

<?php
	}		
?>
		<th align="center" colspan="10"><?=$cuenta_registros;?> Registros Encontrados</th></tr></tbody></table>
<? 

?>
