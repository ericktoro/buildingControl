<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=estados_de_pago.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;
	 if (isset($_GET['start_date']))
     {
          $start_date = $_GET['start_date'];
     }
	 if (isset($_GET['end_date']))
     {
          $end_date = $_GET['end_date'];
     }
	 if (isset($_GET['busqueda']))
     {
          $busqueda = $_GET['busqueda'];
     }
	
     $idProyecto=$_COOKIE['Obra'];
	 	  
     
	 $sql=" SELECT 
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopagoF_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.presupuestopartida_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_valor,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_folio,
			  `".$prefijo."LOGOBR`.`estadopagoF`.subcontratodetalle_id,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_porcentaje,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_estado,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_comentario,
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_retencionvalor,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_descripcion,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_cantidad,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_punitario,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_total,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
			  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
			  ".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
			  `".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_id
			FROM
			  `".$prefijo."LOGOBR`.`subcontratodetalle`
			  INNER JOIN `".$prefijo."LOGOBR`.`estadopagoF` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.subcontratodetalle_id = `".$prefijo."LOGOBR`.`estadopagoF`.subcontratodetalle_id)
			  INNER JOIN `".$prefijo."LOGOBR`.`subcontratoF` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.subcontrato_id = `".$prefijo."LOGOBR`.`subcontratoF`.subcontrato_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`".$prefijo."LOGOBR`.`subcontratodetalle`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
			  INNER JOIN `".$prefijo."logistica`.`proveedor` ON (`".$prefijo."LOGOBR`.`subcontratoF`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id)
			WHERE
			  `".$prefijo."LOGOBR`.`subcontratoF`.proyecto_id = $idProyecto AND
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha >= '$start_date' AND 
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_fecha <= '$end_date' ";	 
			  
	 if($busqueda != ""){ $sql.=" AND (`".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion = '$busqueda' "; }	
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$busqueda%' "; }
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '$busqueda%') "; }

	 $sql.="ORDER BY
			  `".$prefijo."LOGOBR`.`estadopagoF`.estadopago_transaccion";
	 	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);
	 $resultsTot= $base8->GetArray($sql);



?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="5%" align="center">N E.P.</th>
			<th width="5%" align="center">N S.C.</th>
			<th width="1%" align="center">VPT</th>
			<th width="1%" align="center">VPO</th>
			<th width="1%" align="center">VJA</th>
			<th width="1%" align="center">VS</th>
			<th width="1%" align="center">VGC</th>
			<th width="15%" align="center">Descripcion </th>
			<th width="10%" align="center">Partida</th>
			<th width="10%" align="center">Proveedor</th>
			<th width="10%" align="center">Rut</th>
			<th width="8%" align="center">% a Pago</th>
			<th width="10%" align="center">$ a Pago</th>
			<th width="10%" align="center">$ Acumulado</th>
			<th width="10%" align="center">$ Total</th>
	</tr>

<?     
     $x=1;
 	 ////////////////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////////////////		 
     foreach($results AS $result) 
     {	
	 
	 $sql="SELECT 
			  SUM(`estadopagoF`.estadopago_valor) AS valor
			FROM
			  `subcontratodetalle`
			  INNER JOIN `subcontratoF` ON (`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id)
			  INNER JOIN `estadopagoF` ON (`subcontratodetalle`.subcontratodetalle_id = `estadopagoF`.subcontratodetalle_id)
			WHERE
			  `subcontratodetalle`.subcontratodetalle_id = ".$result['subcontratodetalle_id']." AND
  			  estadopagoF.estadopago_fecha <= '".$result['estadopago_fecha']."'";
	 $acumulado=$base8->GetOne($sql);
	 
	 if($result['estadopago_estado'] == 1){ 
	    $vpt='NO';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 2){  
	 	$vpt='SI';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 3){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 4){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 5){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['estadopago_estado'] == 6){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='SI';
	 }

     
?>
  <tr height="25">
       <td class="total" align="center"><?=$result['estadopago_transaccion']; ?></td>
	   <td class="total" align="center"><?=$result['subcontrato_id']; ?></td>
	   <td class="total" align="right"><?=$vpt?></td>
	   <td class="total" align="right"><?=$vpo?></td>
	   <td class="total" align="right"><?=$vs?></td>
	   <td class="total" align="right"><?=$vja?></td>
	   <td class="total" align="right"><?=$vgc?></td>
	   <td class="total" align="left"><?=$result['subcontratodetalle_descripcion']; ?> </td>
	   <td class="total" align="left"><?=$result['partida_nombre']; ?> </td>
	   <td class="total" align="left"><?=$result['proveedor_nombre']; ?> </td>
	   <td class="total" align="center"><?=formatoNumero($result['proveedor_rut']); ?>-<?=$result['proveedor_dv']; ?></td>
	   <td class="total" align="right"><?=formatoNumero2($result['estadopago_porcentaje'],2); ?> %</td>
	   <td class="total" align="right">$ <?=formatoNumero($result['estadopago_valor']); ?> </td>
	   <td class="total" align="right">$ <?=formatoNumero($acumulado); ?></td>
	   <td class="total" align="right">$ <?=formatoNumero($result['subcontratodetalle_total']); ?></td>
  </tr>
         
<?
     $total = $total + $result['estadopago_valor'];
	 $epcursadosT = $epcursadosT + $acumulado;
	 $epcursadosTR = $epcursadosTR + $result['subcontratodetalle_total'];
	 if($result['estadopago_estado'] == 6){ $total2 = $total2 + $result['estadopago_valor']; }

     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
  <tr height="25">
       <th align="center"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="left"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right">TOTAL CURSADOS: </td>
	   <td class="total" align="right">$ <?=formatoNumero($total); ?></td>
	   <td class="total" align="left"></td>
	   <td class="total" align="right">$ <?=formatoNumero($epcursadosTR); ?></td>
  </tr>
  <tr height="25">
       <th align="center"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="left"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right" colspan="2">TOTAL CARGADOS: </td>
	   <td class="total" align="right">$ <?=formatoNumero($total2); ?></td>
	   <td class="total" align="left"></td>
	   <td class="total" align="right"></td>
  </tr>
</table>	
<?  // include_once('paginacionTablaAjaxExaminadorSubcontratos.php'); 


?>
