<?
include("../../lib/config.php");
//include("../../lib/funciones.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
    
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		
	 $fechaActual=date('Y-m-d');	
	 
	 $sql="SELECT 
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
			WHERE proyecto_id = '$idProyecto' ";  			 
	 if (isset($_REQUEST['start_date']) && isset($_REQUEST['end_date']) ){ $sql.=" AND arriendo_fdesde >= '".$_REQUEST['start_date']."' AND arriendo_fdesde <= '".$_REQUEST['end_date']."' "; }		 
	 if ($_REQUEST['arriendo_id'] != ""){ $sql.=" AND arriendo_id = '".$_REQUEST['arriendo_id']."' "; }
	 if ($_REQUEST['estado'] == 0){ $sql.=" "; }		
	 if ($_REQUEST['estado'] == 1){ $sql.=" AND arriendo_estado = 1 "; }	 
	 if ($_REQUEST['estado'] == 2){ $sql.=" AND arriendo_estado = 2 "; }
     $sql.=" ORDER BY arriendo_nombre ";

    $resultado= $base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql);
	//print $sql;
	//contar 


?>
<br><br>
<p>Detalle</p>
<table width="100%" >
	<tr height="25">
    	<td style="text-align: right">  
			<a href="pdfExaminadorArriendos.php?arriendo_id=<?=$_REQUEST['arriendo_id']?>&start_date=<?=$_REQUEST['start_date']?>&end_date=<?=$_REQUEST['end_date']?>&estado=<?=$_REQUEST['estado']?>"><img border="0" src="imagenes/pdf.png" alt="Exportar a Pdf" height="45px" width="45px" /></a>

			<a href="contenido/logobr/exportaciones/examinadorArriendosExcel.php?arriendo_id=<?=$_REQUEST['arriendo_id']?>&start_date=<?=$_REQUEST['start_date']?>&end_date=<?=$_REQUEST['end_date']?>&estado=<?=$_REQUEST['estado']?>"><img border="0" src="imagenes/xls.png" height="45px" width="45px" alt="Exportar a Excel" /></a>
		</td>
	</tr>		
</table>
<table class="table table-bordered table-striped">			
			
<?php 
			
			foreach ($results as $result){
			
			$totalConsumoFinal=0;
			$totalDias=0;
			$total = $result['dias'] * $result['arriendo_valordia'];
			if($result['arriendo_estado'] == 1) { $estado = 'Activo'; }
			else { $estado='Terminado'; }			
?>
        <tr >
				<th width="5%" style="text-align: center">Folio</th>
				<th width="15%" style="text-align: center">Arriendo</th>
				<th width="5%" style="text-align: center">O.C</th>
				<th width="5%" style="text-align: center">Valor O.C</th>
				<th width="5%" style="text-align: center">Valor Dia</th>
				<th width="10%" style="text-align: center">Fecha Desde / Hasta</th>
				<th width="5%" style="text-align: center">Periodo</th>
				<th width="5%" style="text-align: center">Dias</th>
				<th width="5%" style="text-align: center">Total</th>
			    <th width="7%" style="text-align: center">Estado</th>				
		</tr>
		<tr>
			<td style="text-align: center"><?=$result['arriendo_id'];?> </td>			
			<td style="text-align: left"><?=$result['arriendo_nombre'];?></td>
			<td style="text-align: center"><?=$result['ordencompra_id'];?></td>
			<td style="text-align: right">$ <?=formatoNumero($result['detallecotizacion_precio']);?></td>
			<td style="text-align: right">$ <?=formatoNumero($result['arriendo_valordia']);?></td>
			<td style="text-align: center"><?=$result['arriendo_fdesde'];?> / <?=$result['arriendo_fhasta'];?></td>
			<td style="text-align: left"><?=$result['arriendoperiodo_nombre'];?></td>
			<td style="text-align: center"><?=$result['dias'];?></td>
			<td style="text-align: right">$ <?=formatoNumero($total);?></td>
			<td style="text-align: left"><?=$estado;?> ( <?=$result['diasRest']?> )</td>
			
		</tr>	
		
	    <tr>
			<td colspan="10" style="text-align: left">Consumos</td>				
		</tr>		
		   <tr>
				<td width="5%" style="text-align: center">Folio</td>
				<td width="15%" style="text-align: center">Fecha Desde</td>
				<td width="15%" colspan="3" style="text-align: center">Fecha Hasta</td>
				<td width="5%" colspan="2" style="text-align: center">Partida</td>
				<td width="5%" style="text-align: center">Valor Dia</td>
				<td width="10%" style="text-align: center">Dias</td>
				<td width="5%" style="text-align: center">Total</td>			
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
				 <tr>
					<td width="5%" style="text-align: center"><?=$resultx['arriendocontrol_id'];?></td>
					<td width="15%" style="text-align: center"><?=$resultx['arriendocontrol_fdesde'];?></td>
					<td width="15%" colspan="3" style="text-align: center"><?=$resultx['arriendocontrol_fhasta'];?></td>
					<td width="5%" colspan="2" style="text-align: left"><?=$resultx['partida_nombre'];?></td>
					<td width="5%" style="text-align: right">$ <?=formatoNumero($resultx['arriendo_valordia']);?></td>
					<td width="10%" style="text-align: center"><?=$resultx['dias'];?></td>
					<td width="5%" style="text-align: right">$ <?=formatoNumero($totalConsumo);?></td>			
				 </tr>
			
			<?php
			       $totalConsumoFinal = $totalConsumoFinal + $totalConsumo;
				   $totalDias = $totalDias + $resultx['dias'];
			
			}
			
			
			?>
			
			<tr>
					<td colspan="8" style="text-align: center"></td>
					<td style="text-align: center"><?=$totalDias;?></td>
					<td style="text-align: right">$ <?=formatoNumero($totalConsumoFinal);?></td>			
				 </tr>

<?php
	}		
?>
		<td colspan="10" style="text-align: center">Cantidad de Registros Encontrados: <?=$cuenta_registros;?></td></tr></tbody></table>
<? 
}
?>
