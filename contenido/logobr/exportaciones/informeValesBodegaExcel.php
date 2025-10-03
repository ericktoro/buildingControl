<?php
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informeValesBodega.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;
$idProyecto=$_COOKIE['Obra'];
$var2temp = $_GET['var2temp'];
$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];

$sql="SELECT m.*, date_format(m.movimientobodega_digitacion,'%d-%m-%Y') AS movimientobodega_digitacion, 
	  t.tipomovimiento_nombre, t.tipomovimiento_es 
	  FROM movimientobodega m 
	  JOIN tipomovimiento t ON m.tipomovimiento_id = t.tipomovimiento_id 
	  WHERE m.proyecto_id = '$idProyecto' ";
if($var2temp != ''){ $sql.=" AND movimientobodega_foliodoc = '".$var2temp."' OR ordencompra_id = '".$var2temp."'"; }
if($start_date != '' && $end_date != ''){ $sql.=" AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') >= '".$start_date."' AND date_format(m.movimientobodega_digitacion,'%Y-%m-%d') <= '".$end_date."' "; }
$sql.=" ORDER BY movimientobodega_foliodoc";
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

$sql="	SELECT 
		  `proyecto`.empresa_codigo,
		  `proyecto`.proyecto_nombre,
		  `proyecto`.proyecto_codigo,
		  `".$prefijo."remuneracion`.`empresa`.empresa_nombre
		FROM
		  `".$prefijo."remuneracion`.`empresa`
		  INNER JOIN `proyecto` ON (`".$prefijo."remuneracion`.`empresa`.empresa_codigo = `proyecto`.empresa_codigo)
		WHERE
		  `proyecto`.proyecto_codigo = $idProyecto";
$resultx= $base6->GetRow($sql);

?>

	<table width="100%" cellpadding="0" cellspacing="0">
			<tr height="25">
				<th width="100%" colspan="7" bgcolor="<?=$color2?>">INFORME MOVIMIENTOS BODEGA</th>				
			</tr>
			<tr height="25">
				<th width="20%">NOMBRE EMPRESA:</th>
				<th width="30%"><?=$resultx['empresa_nombre'];?></th>
				<th width="20%">NOMBRE OBRA:</th>
				<th width="30%" colspan="4"><?=$resultx['proyecto_nombre'];?></th>			
			</tr>
			<tr height="25">
				<th width="20%"></th>
				<th width="30%"></th>
				<th width="20%"></th>
				<th width="30%" colspan="4"></th>			
			</tr>
	</table>
	<table width="100%" cellpadding="0" cellspacing="0" border="1">
  <?
     
    foreach($results AS $resul){   
	
	$totals=0;
  ?>
  
  			<tr height="25" bgcolor="<?=$color2?>">
				<th width="10%">N FOLIO</th>
				<th width="30%">DOCUMENTO</th>
				<th width="10%">TIPO</th>
				<th width="10%">FECHA</th>	
				<th width="40%" colspan="3"></th>		
			</tr>
   <?
	
	if($resul['tipomovimiento_es'] == 'E'){ $tipos='ENTRADA'; }
	else {$tipos='SALIDA'; }
           
   ?>
   
  			<tr height="25">
				<td align="center"><?=$resul['movimientobodega_foliodoc'];?></td>
				<td align="left"><?=$resul['tipomovimiento_nombre'];?></td>
				<td align="left"><?=$tipos;?></td>
				<td align="center"><?=$resul['movimientobodega_digitacion'];?></td>	
				<td colspan="3"></td>		
			</tr>	   
   <?
   
 $sql="SELECT 
	  ".$prefijo."LOGABA.recurso.recurso_nombre,
	  ".$prefijo."LOGABA.umedida.umedida_nombre,
	  ".$prefijo."LOGABA.moneda.moneda_nombre,
	  umedida1.umedida_nombre,
	  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
	  movimientobodegadetalle.movimientobodega_id,
	  movimientobodegadetalle.movimientobodegadetalle_id,
	  movimientobodegadetalle.movimientobodegadetalle_cantidad,
	  movimientobodegadetalle.movimientobodegadetalle_punitario,
	  ".$prefijo."LOGPRE.partida.partida_nombre, 
	  ".$prefijo."LOGABA.moneda.moneda_signo
	  FROM
	  movimientobodegadetalle
	  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
	  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
	  INNER JOIN ".$prefijo."LOGABA.moneda ON (movimientobodegadetalle.moneda_id = ".$prefijo."LOGABA.moneda.moneda_id)
	  INNER JOIN ".$prefijo."LOGABA.umedida umedida1 ON (movimientobodegadetalle.umedida_id = umedida1.umedida_id)
	  LEFT JOIN ".$prefijo."LOGPRE.presupuestopartida ON (movimientobodegadetalle.partida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
	  LEFT JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
	  WHERE movimientobodegadetalle.movimientobodega_id = '".$resul['movimientobodega_id']."'";
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

   ?>
   
  			<tr height="25" bgcolor="<?=$color1?>">
				<th width="10%">ITEM</th>
				<th width="30%">MATERIAL</th>
				<th width="10%">UM</th>
				<th width="10%">CANTIDAD</th>	
				<th width="10%">$ UNITARIO</th>	
				<th width="10%">$ TOTAL</th>	
				<th width="20%">PARTIDA</th>		
			</tr>

   <?

 foreach($results AS $result)
	{ 
	$cont++;
	$tot = $result['movimientobodegadetalle_punitario'] * 	$result['movimientobodegadetalle_cantidad'];
	
	?>
	
		    <tr height="25">
				<td align="center"><?=$cont;?></td>
				<td align="left"><?=$result['recurso_nombre'];?></td>
				<td align="center"><?=$result['umedida_nombre'];?></td>
				<td align="right"><?=number_format($result['movimientobodegadetalle_cantidad'],2,",",".");?></td>	
				<td align="right"><?=$result['moneda_signo'].number_format($result['movimientobodegadetalle_punitario'],0,",",".");?></td>	
				<td align="right"><?=$result['moneda_signo'].number_format($tot,0,",",".");?></td>	
				<td align="left"><?=$result['partida_nombre'];?></td>		
			</tr>
   <?
   $totals = $totals + $tot;
} 		 

   ?>
   
  			<tr height="25">
				<td></td>
				<td></td>
				<td></td>
				<td></td>	
				<td align="center">TOTAL</td>		
				<td align="right"><?=$result['moneda_signo'].number_format($totals,0,",",".");?></td>	
				<td></td>		
			</tr>

   <?
   
   $totalFinal = $totalFinal + $totals;
   
}
   ?>
            <tr height="25">
				<td></td>
				<td></td>
				<td></td>
				<td></td>	
				<td align="center"></td>	
				<td align="right"></td>	
				<td></td>		
			</tr>
           <tr height="25" bgcolor="<?=$color1?>">
				<td></td>
				<td></td>
				<td></td>
				<td></td>	
				<td align="center">TOTAL FINAL $</td>	
				<td align="right"><?=number_format($totalFinal,0,",",".");?></td>	
				<td></td>		
			</tr>


<?


?>