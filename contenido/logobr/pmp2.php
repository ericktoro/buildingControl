<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right">TIPO</td>	
    <td align="right">F_ENT</td>
    <td align="right">F_SAL</td>
	<td align="right">UM_B</td>
	<td align="right">UM_D</td>
	<td align="right">CAN_DIG</td>	
	<td align="right">SALDO $</td>
	<td align="right">SALDO F</td>
	
	<td align="right">FACTOR</td>
	<td align="right">PUNIT_DIG</td>
	<td align="right">PUNIT_FAC</td>
	<td align="right">ID</td>
  </tr>

<?
include("../../lib/config.php");




$sql="SELECT 
  `movimientobodega`.proyecto_id as proyecto,
  movimientobodegadetalle.recurso_id as recurso,
  COUNT(movimientobodegadetalle.movimientobodegadetalle_cantidad) AS FIELD_1,
  `LOGABA`.`recurso`.recurso_nombre as recursonombre
FROM
  movimientobodegadetalle
  INNER JOIN `movimientobodega` ON (movimientobodegadetalle.movimientobodega_id = `movimientobodega`.movimientobodega_id)
  INNER JOIN `LOGABA`.`recurso` ON (movimientobodegadetalle.recurso_id = `LOGABA`.`recurso`.recurso_id)



GROUP BY
  `movimientobodega`.proyecto_id,
  movimientobodegadetalle.recurso_id,
  `LOGABA`.`recurso`.recurso_nombre";  
  
  //WHERE   `movimientobodega`.proyecto_id = 1026 and
  //movimientobodegadetalle.recurso_id=100174
$results1= $base8->GetArray($sql);
foreach ($results1 as $recurso)
{




$sql="SELECT 
	  tipomovimiento.tipomovimiento_es AS tipo,
	  movimientobodegadetalle.movimientobodegadetalle_cantidadbase AS cantidad_base,
	  movimientobodegadetalle.movimientobodegadetalle_cantidad AS cantidad_digitada,
	  movimientobodegadetalle.umedida_idbase AS umedida_base,
	  movimientobodegadetalle.umedida_id AS umedida_digitada,
	  LOGABA.recursoumedida.recursoumedida_factor AS factor,
	  movimientobodegadetalle.movimientobodegadetalle_punitario AS punitario,
	  movimientobodegadetalle.movimientobodegadetalle_id AS id
	FROM
	  movimientobodegadetalle
	  INNER JOIN LOGABA.umedida ON (movimientobodegadetalle.umedida_idbase = LOGABA.umedida.umedida_id)
	  INNER JOIN LOGABA.umedida umedida1 ON (movimientobodegadetalle.umedida_id = umedida1.umedida_id)
	  INNER JOIN LOGABA.recursoumedida ON (movimientobodegadetalle.umedida_id = LOGABA.recursoumedida.umedida_id)
	  AND (movimientobodegadetalle.recurso_id = LOGABA.recursoumedida.recurso_id)
	  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
	  INNER JOIN tipomovimiento ON (`movimientobodega`.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
	WHERE
	  movimientobodegadetalle.recurso_id = ".$recurso['recurso']." AND 
	  movimientobodega.proyecto_id = ".$recurso['proyecto']."
	ORDER BY
	  movimientobodega.movimientobodega_fecha,movimientobodega.movimientobodega_digitacion";  
//$resultado= $base8->Execute($sql);
//$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);
$saldo_fisico=0;$saldo_valor=0;
$sal_fis = 0 ;
$sal_val = 0 ;
$pre_uni_movi = 0;
$pmp_base = 0;
foreach ($results as $dato)
{
  $entradaf=0;$salidaf=0;$entradav=0;$salidav=0;
  if($dato['tipo']=='E')
  {
  
    $ent_fis_base = $dato['cantidad_base'];
	$pre_uni_movi = $dato['punitario'];
	$pre_uni_base = $dato['punitario'] / $dato['factor'];
	$ent_val_base = $ent_fis_base * $pre_uni_base;
	
	// actualiza saldos
	
	$sal_fis = $sal_fis + $ent_fis_base ;
	$sal_val = $sal_val + $ent_val_base ;
	
	// pmp
	if($sal_fis>0)
	{
	  $pmp_base = $sal_val/$sal_fis;
	}  
	
  }	  
  else
  {
    $sal_fis_base = $dato['cantidad_base'];

	$pre_uni_movi = $pmp_base * $dato['factor'];
	
	   
	$sal_val_base = $dato['cantidad_digitada'] * $pre_uni_movi;
	
	// actualiza saldos
	
	$sal_fis = $sal_fis - $sal_fis_base ;
	$sal_val = $sal_val - $sal_val_base ;
  }
  
  if($dato['tipo']=='S'){$color='#33CCCC';}else{$color='#FFFF66';}


  ?>
  <tr bgcolor="<?=$color?>">
    <td align="right"><?= $dato['tipo'] ?></td>	
    <td align="right"><?=number_format($ent_fis_base,2,',','.')?></td>
    <td align="right"><?=number_format($sal_fis_base,2,',','.')?></td>
	<td align="right"><?=$dato['umedida_base']?></td>
	<td align="right"><?=$dato['umedida_digitada']?></td>
	<td align="right"><?=$dato['cantidad_digitada']?></td>	
	<td bgcolor="" align="right"><?=number_format($sal_val,0,',','.')?></td>
	<td align="right"><?=number_format($sal_fis,2,',','.')?></td>
	
	<td align="right"><?=$dato['factor']?></td>
	<td align="right"><?=number_format($dato['punitario'],2,',','.')?></td>
	<td align="right"><?=number_format($pmp_base,2,',','.')?></td>
	<td align="right"><?=$dato['id']?></td>

  </tr>
  <?
  






  if($dato['tipo']=='S')
  {
	 	$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = $pre_uni_movi WHERE movimientobodegadetalle_id = ".$dato['id'];
	 	$base8->Execute($sql);
		//echo $sql.'<br>';

  }

}
?>

<?
}
?>
</table>