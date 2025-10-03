<?
include("../../lib/config.php");
include("../../lib/funciones_BD.php");

//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
	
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
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql);
	 $resultsTot= $base8->GetArray($sql);



?>
<br>
<p>Detalle Ingresado</p>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr height="25">
		<td width="100%" align="right"><a href="pdfExaminadorEstadosPagos.php?start_date=<?=$start_date?>&end_date=<?=$end_date?>&busqueda=<?=$busqueda?>"><img src="imagenes/pdf.png" width="45px" height="45px" border="0" /></a>
									   <a href="contenido/logobr/exportaciones/excelExaminadorEstadosPagos.php?start_date=<?=$start_date?>&end_date=<?=$end_date?>&busqueda=<?=$busqueda?>"><img src="imagenes/xls.png" width="45px" height="45px" border="0" /></a>
		</td>
	</tr>
</table>

<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="5%" style="text-align: center">N E.P.</th>
			<th width="5%" style="text-align: center">N S.C.</th>
			<th width="5%" style="text-align: center"></th>
			<th width="1%" style="text-align: center">VPT</th>
			<th width="1%" style="text-align: center">VPO</th>
			<th width="1%" style="text-align: center">VJA</th>
			<th width="1%" style="text-align: center">VS</th>
			<th width="1%" style="text-align: center">VGC</th>
			<th width="15%" style="text-align: center">Descripcion </th>
			<th width="10%" style="text-align: center">Partida</th>
			<th width="20%" style="text-align: center">Proveedor</th>
			<th width="8%" style="text-align: center">% a Pago</th>
			<th width="8%" style="text-align: center">$ a Pago</th>
			<th width="8%" style="text-align: center">$ Acumulado</th>
			<th width="8%" style="text-align: center">$ Total</th>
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
	    $vpt='<i class="icon-ban-circle"></i>';
		$vpo='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['estadopago_estado'] == 2){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['estadopago_estado'] == 3){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['estadopago_estado'] == 4){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['estadopago_estado'] == 5){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['estadopago_estado'] == 6){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ok"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }

     
?>
  <tr>
       <td style="text-align: center"><?=$result['estadopago_transaccion']; ?></td>
	   <td style="text-align: center"><?=$result['subcontrato_id']; ?></td>
	   <td style="text-align: center"><a href="estadoPagoPdf.php?estadopago_id=<?= $result['estadopago_transaccion']?>&idSubContrato=<?=$result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
	   <td style="text-align: center"><?=$vpt?></td>
	   <td style="text-align: center"><?=$vpo?></td>
	   <td style="text-align: center"><?=$vs?></td>
	   <td style="text-align: center"><?=$vja?></td>
	   <td style="text-align: center"><?=$vgc?></td>
	   <td style="text-align: left"><?=$result['subcontratodetalle_descripcion']; ?> </td>
	   <td style="text-align: left"><?=$result['partida_nombre']; ?> </td>
	   <td style="text-align: left"><?=$result['proveedor_nombre']; ?> </td>
	   <td style="text-align: right"><?=formatoNumero2($result['estadopago_porcentaje'],2); ?> %</td>
	   <td style="text-align: right">$ <?=formatoNumero($result['estadopago_valor']); ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($acumulado); ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($result['subcontratodetalle_total']); ?></td>
  </tr>
         
<?
     $total = $total + $result['estadopago_valor'];
	 $epcursadosT = $epcursadosT + $acumulado;
	 $epcursadosTR = $epcursadosTR + $result['subcontratodetalle_total'];
	 if($result['estadopago_estado'] == 6){ $total2 = $total2 + $result['estadopago_valor']; }

     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
  <tr height="20">
       <th align="center"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="left"></td>
	   <th align="right"></td>
	   <th style="text-align: right" colspan="2">TOTAL CURSADOS: </td>
	   <td style="text-align: right">$ <?=formatoNumero($total); ?></td>
	   <td class="total" align="left"></td>
	   <td style="text-align: right">$ <?=formatoNumero($epcursadosTR); ?></td>
  </tr>
  <tr height="20">
       <th align="center"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th align="right"></td>
	   <th style="text-align: right" colspan="2">TOTAL CARGADOS: </td>
	   <td style="text-align: right">$ <?=formatoNumero($total2); ?></td>
	   <td class="total" align="left"></td>
	   <td class="total" align="right"></td>
  </tr>
</table>	
<?  // include_once('paginacionTablaAjaxExaminadorSubcontratos.php'); 
?>


<?
}
?>
