<table width="100%" border="0" cellspacing="0" cellpadding="0">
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

  WHERE   `movimientobodega`.proyecto_id = 1040 and
  movimientobodegadetalle.recurso_id=108149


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
  movimientobodegadetalle.movimientobodegadetalle_cantidadbase AS cantidadbase,
  LOGABA.umedida.umedida_corto,
  movimientobodegadetalle.movimientobodegadetalle_cantidad,
  umedida1.umedida_corto as um_mov,
  movimientobodegadetalle.movimientobodegadetalle_punitario,
  LOGABA.recursoumedida.recursoumedida_factor AS factor,
  movimientobodegadetalle.movimientobodegadetalle_punitario AS pu,
  tipomovimiento.tipomovimiento_es as tipo,
  movimientobodegadetalle.movimientobodegadetalle_id AS iddet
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
foreach ($results as $dato)
{
  $entradaf=0;$salidaf=0;$entradav=0;$salidav=0;
  if($dato['tipo']=='E')
  {
    $entradaf=$dato['cantidadbase'];
    $saldo_fisico=$saldo_fisico+$entradaf;	
	$unitario=$dato['pu']*$dato['factor'];
    $entradav=$unitario*$entradaf;
    $saldo_valor=$saldo_valor+$entradav;
	if($saldo_fisico>0)
	{
	  $pmp=($saldo_valor/$saldo_fisico);
	}
	
  }else
  {
    $salidaf=$dato['cantidadbase'];
	$saldo_fisico=$saldo_fisico-$salidaf;  
	$salidav=($pmp*$dato['factor'])*$salidaf;
	$saldo_valor=$saldo_valor-$salidav;
  }



  ?>
  <tr>
    <td align="right"><?= $dato['tipo'] ?></td>	
    <td align="right"><?=number_format($entradaf,2,',','.')?></td>
    <td align="right"><?=number_format($salidaf,2,',','.')?></td>
	<td align="right"><?=$dato['um_mov']?></td>
    <td align="right" bgcolor="#FFFF33" ><?=number_format($saldo_fisico,2,',','.')?></td>
    <td align="right"><?=number_format($entradav,0,',','.')?></td>
    <td align="right"><?=number_format($salidav,0,',','.')?></td>
    <td align="right" bgcolor="#FFFF33"><?=number_format($saldo_valor,0,',','.')?></td>
    <td align="right"><?=number_format($dato['pu'],0,',','.')?></td>
    <td align="right"><?=number_format($pmp,0,',','.')?></td>
  </tr>
  <?
  

if(number_format($pmp,0,',','.')-number_format($dato['unitario'],0,',','.')>1)
{

?>
  <tr>
    <td align="left"><?=//$dato['tipo']?></td>
    <td align="left"><?=//number_format($dato['unitario'],0,',','.')?></td>
    <td align="left"><?=//number_format($pmp,0,',','.')?></td>
	<td align="left"><?=//number_format($pmp,0,',','.')-number_format($dato['unitario'],0,',','.')?></td>
  </tr>
<?
}





  if($dato['tipo']=='S')
  {
	 	$sql="UPDATE movimientobodegadetalle SET movimientobodegadetalle_punitario = $pmp WHERE movimientobodegadetalle_id = ".$dato['iddet'];
	 	$base8->Execute($sql);
		echo $sql.'<br>';

  }

}
?>

<?
}
?>
</table>