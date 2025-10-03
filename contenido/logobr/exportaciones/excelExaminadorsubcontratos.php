<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=Subcontratos.xls");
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
	 $results= $base8->GetArray($sql);
	 $resultsTot= $base8->GetArray($sql);



?>
<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="5%" align="center">N S.C.</th>
			<th width="1%" align="center">VJA</th>
			<th width="1%" align="center">VPT</th>
			<th width="1%" align="center">VPO</th>
			<th width="1%" align="center">VS</th>
			<th width="1%" align="center">VGC</th>
			<th width="1%" align="center">VGG</th>
			<th width="10%" align="center">Subcontratista</th>
			<th width="10%" align="center">Rut</th>
			<th width="15%" align="center">Subcontrato</th>
			<th width="10%" align="center">Costo</th>
			<th width="10%" align="center">Anexos</th>
			<th width="10%" align="center">Total</th>
			<th width="10%" align="center">E.P Cursados</th>

			<th width="10%" align="center">Retenciones Acum.</th>
	</tr>

<?     
     $x=1;
 	 ////////////////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////////////////		 
     foreach($results as $result) 
     {	
	 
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
	    $vpt='NO';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 2){  
	 	$vpt='SI';
		$vpo='NO';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 3){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='NO';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 4){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='NO';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 5){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='NO';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 6){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='NO';
	 }
	 if($result['subcontrato_estado'] == 7){  
	 	$vpt='SI';
		$vpo='SI';
		$vs='SI';
		$vja='SI';
		$vgc='SI';
		$vgg='SI';
	 }
     
?>
  <tr height="25">
       <td class="total" align="center"><?=$result['subcontrato_id']; ?></td>
	   <td class="total" align="right"><?=$vpt?></td>
	   <td class="total" align="right"><?=$vpo?></td>
	   <td class="total" align="right"><?=$vs?></td>
	   <td class="total" align="right"><?=$vja?></td>
	   <td class="total" align="right"><?=$vgc?></td>
	   <td class="total" align="right"><?=$vgg?></td>
	   <td class="total" align="left"><?=$result['proveedor_nombre']; ?> </td>
	   <td class="total" align="left"><?=$result['proveedor_rut']; ?>-<?=$result['proveedor_dv']; ?> </td>
	   <td class="total" align="left"><?=$result['subcontrato_nombre']; ?> </td>
	   <td class="total" align="right">$ <?=formatoNumero($result['monto']); ?> </td>
	   <td class="total" align="right">$ 0</td>
	   <td class="total" align="right">$ <?=formatoNumero($result['monto']); ?></td>
	   <td class="total" align="right">$ <?=formatoNumero($epcursados['valor']); ?> </td>

	   <td class="total" align="right">$ <?=formatoNumero($epcursados['retencion']); ?></td>
  </tr>
         
<?
     $total = $total + $result['monto'];
	 $epcursadosT = $epcursadosT + $epcursados['valor'];
	 $epcursadosTR = $epcursadosTR + $epcursados['retencion'];

     } 
	 
	 /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	 
?>
  <tr height="25">
       <td class="total" align="center"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right"></td>
	   <td class="total" align="right">TOTALES</td>
	   <td class="total" align="right">$ <?=formatoNumero($total); ?> </td>
	   <td class="total" align="right">$ 0</td>
	   <td class="total" align="right">$ <?=formatoNumero($total); ?></td>
	   <td class="total" align="right">$ <?=formatoNumero($epcursadosT); ?> </td>

	   <td class="total" align="right">$ <?=formatoNumero($epcursadosTR); ?></td>
  </tr>
</table>	
<?  // include_once('paginacionTablaAjaxExaminadorSubcontratos.php'); 

?>
