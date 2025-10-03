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
			  `subcontratoF`.subcontrato_id,
			  `subcontratoF`.subcontrato_nombre,
			  `subcontratoF`.subcontrato_fecha,
			  `subcontratoF`.subcontrato_estado,
			  `subcontratoF`.subcontrato_fechainicio,
			  `subcontratoF`.subcontrato_fechafinal,
			  `subcontratoF`.subcontrato_retencion,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
			  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
			  (SELECT
				  SUM(`subcontratodetalle`.subcontratodetalle_total)
			   FROM
					`subcontratodetalle`
			   WHERE
					`subcontratodetalle`.subcontrato_id = `subcontratoF`.subcontrato_id
			   GROUP BY `subcontratodetalle`.subcontrato_id) AS monto
			FROM
			  `".$prefijo."logistica`.`proveedor`
			  INNER JOIN `subcontratoF` ON (`".$prefijo."logistica`.`proveedor`.proveedor_id = `subcontratoF`.proveedor_id) 
			WHERE
  			  subcontratoF.proyecto_id = $idProyecto AND
			  subcontratoF.subcontrato_fecha >= '$start_date' AND 
			  subcontratoF.subcontrato_fecha <= '$end_date' ";
			  
	 if($busqueda != ""){ $sql.=" AND (`subcontratoF`.subcontrato_id = '$busqueda' "; }	
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$busqueda%' "; }
	 if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '$busqueda%') "; }

	 $sql.="ORDER BY
			  subcontratoF.subcontrato_id";
	 	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql);
	 $resultsTot= $base8->GetArray($sql);



?>
<br> 
<p>Detalle </p>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
	<tr height="25">
		<td width="100%" align="right"><a href="pdfExaminadorSubContratos.php?start_date=<?=$start_date?>&end_date=<?=$end_date?>&busqueda=<?=$busqueda?>"><img src="imagenes/pdf.png" width="45px" height="45px" border="0" /></a>
									   <a href="contenido/logobr/exportaciones/excelExaminadorsubcontratos.php?start_date=<?=$start_date?>&end_date=<?=$end_date?>&busqueda=<?=$busqueda?>"><img src="imagenes/xls.png" width="45px" height="45px" border="0" /></a>
		</td>
	</tr>
</table>

<table class="table table-bordered table-striped">
    <tr>
	  		<th width="5%" style="text-align: center">N S.C.</th>
			<th width="5%" style="text-align: center"></th>
			<th width="10%" style="text-align: center">Anexos</th>
			<th width="1%" style="text-align: center">VJA</th>
			<th width="1%" style="text-align: center">VPT</th>
			<th width="1%" style="text-align: center">VPO</th>
			<th width="1%" style="text-align: center">VS</th>
			<th width="1%" style="text-align: center">VGC</th>
			<th width="1%" style="text-align: center">VGG</th>
			<th width="10%" style="text-align: center">Subcontratista</th>
			<th width="10%" style="text-align: center">Rut</th>
			<th width="10%" style="text-align: center">Subcontrato</th>
			<th width="8%" style="text-align: center">Costo</th>
			<th width="8%" style="text-align: center">Total</th>
			<th width="8%" style="text-align: center">E.P Cursados</th>
			<th width="8%" style="text-align: center">Retenciones Acum.</th>
	</tr>

<?     
     $x=1;
	 
 	 ////////////////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////////////////		 
     foreach($results AS $result) 
     {	
	 $versiones='';
	 $sql="SELECT 
			  SUM(`estadopagoF`.estadopago_valor) AS valor,
			  SUM(`estadopagoF`.estadopago_retencionvalor) AS retencion
			FROM
			  `estadopagoF`
			  INNER JOIN subcontratodetalle ON (`estadopagoF`.subcontratodetalle_id = subcontratodetalle.subcontratodetalle_id)
			WHERE
			  subcontratodetalle.subcontrato_id = ".$result['subcontrato_id']."
			GROUP BY
			  subcontratodetalle.subcontrato_id";
	 $epcursados=$base8->GetRow($sql);
	 
	 if($result['subcontrato_estado'] == 1){ 
	    $vpt='<i class="icon-ban-circle"></i>';
		$vpo='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 2){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 3){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 4){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 5){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 6){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ok"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
	 if($result['subcontrato_estado'] == 7){  
	 	$vpt='<i class="icon-ok"></i>';
		$vpo='<i class="icon-ok"></i>';
		$vs='<i class="icon-ok"></i>';
		$vja='<i class="icon-ok"></i>';
		$vgc='<i class="icon-ok"></i>';
		$vgg='<i class="icon-ok"></i>';
	 }
	 if($result['subcontrato_estado'] == 11){  
	 	$vpt='<i class="icon-ban-circle"></i>';
		$vpo='<i class="icon-ban-circle"></i>';
		$vs='<i class="icon-ban-circle"></i>';
		$vja='<i class="icon-ban-circle"></i>';
		$vgc='<i class="icon-ban-circle"></i>';
		$vgg='<i class="icon-ban-circle"></i>';
	 }
     
	 $sql=" SELECT 
			  `subcontratodetalleversion`.subcontratodetalle_version
			FROM
			  `subcontratodetalleversion`
			WHERE
			  `subcontratodetalleversion`.subcontrato_id = ".$result['subcontrato_id']."
			GROUP BY
			  `subcontratodetalleversion`.subcontratodetalle_version";
	 $resultadox= $base8->Execute($sql);
	 $cuenta_registrosx=$resultadox->RecordCount();
	 $resultsx= $base8->GetArray($sql);
	 
	 if($cuenta_registrosx > 0){
		 
		 foreach($resultsx as $resultx){		 
			 $versiones.='<a href="anexoSubContratoPdf.php?idProceso='.$result['subcontrato_id'].'&version='.$resultx['subcontratodetalle_version'].'"><img src="'.IMAGENES_DIR.'pdf.png" width="25px" height="25px" border="0" /></a>';
		 }
	 }
	 
?>
  <tr>
       <td style="text-align: center"><?=$result['subcontrato_id']; ?></td>
	   <td style="text-align: center"><a href="subContratoPdf.php?idProceso=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a> </td>
	   <td style="text-align: left"><?=$versiones?></td>
	   <td style="text-align: center"><?=$vpt?> <? if($result['subcontrato_estado'] == 11){ ?> NULO <? } ?></td>
	   <td style="text-align: center"><?=$vpo?></td>
	   <td style="text-align: center"><?=$vs?></td>
	   <td style="text-align: center"><?=$vja?></td>
	   <td style="text-align: center"><?=$vgc?></td>
	   <td style="text-align: center"><?=$vgg?></td>
	   <td style="text-align: left"><?=$result['proveedor_nombre']; ?> </td>
	   <td style="text-align: left"><?=$result['proveedor_rut']; ?>-<?=$result['proveedor_dv']; ?> </td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($result['monto']); ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($result['monto']); ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($epcursados['valor']); ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($epcursados['retencion']); ?></td>
  </tr>
         
<?
     $total = $total + $result['monto'];
	 $epcursadosT = $epcursadosT + $epcursados['valor'];
	 $epcursadosTR = $epcursadosTR + $epcursados['retencion'];

     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
  <tr>
       <td class="total" align="center"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="left"></td>
	   <td style="text-align: right">$ <?=formatoNumero($total); ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($total); ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($epcursadosT); ?> </td>
	   <td style="text-align: right">$ <?=formatoNumero($epcursadosTR); ?></td>
  </tr>
</table>	
<?  // include_once('paginacionTablaAjaxExaminadorSubcontratos.php'); 

}
?>
