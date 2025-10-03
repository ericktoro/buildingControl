<table width="80%" border="0" cellspacing="0" cellpadding="0" align="center">
<?
include("../../lib/config.php");


$sql="SELECT 
		  `movimientobodega`.proyecto_id as proyecto,
		  movimientobodegadetalle.recurso_id as recurso,
		  COUNT(movimientobodegadetalle.movimientobodegadetalle_cantidad) AS FIELD_1,
		  `".$prefijo."LOGABA`.`recurso`.recurso_nombre as recursonombre
		FROM
		  movimientobodegadetalle
		  INNER JOIN `movimientobodega` ON (movimientobodegadetalle.movimientobodega_id = `movimientobodega`.movimientobodega_id)
		  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
		WHERE `movimientobodega`.proyecto_id=1026 and
		movimientobodegadetalle.recurso_id=100379 
		GROUP BY
		  `movimientobodega`.proyecto_id,
		  movimientobodegadetalle.recurso_id,
		  `".$prefijo."LOGABA`.`recurso`.recurso_nombre";
$results1= $base8->GetArray($sql);
foreach ($results1 as $recurso)
{


$sql="SELECT
		`".$prefijo."LOGABA`.`recurso`.recurso_nombre as material,
		  movimientobodega.movimientobodega_id as folio,
		  `tipomovimiento`.tipomovimiento_es as tipo,
		  date_format(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') as fecha,
		  movimientobodega.movimientobodega_digitacion,
		  movimientobodegadetalle.movimientobodegadetalle_id as id,
		  (movimientobodegadetalle.movimientobodegadetalle_cantidad*`".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor) as cantidad,
		  movimientobodegadetalle.movimientobodegadetalle_punitario as unitario,
		((movimientobodegadetalle.movimientobodegadetalle_cantidad*`".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_factor)*movimientobodegadetalle.movimientobodegadetalle_punitario) as valor
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN `tipomovimiento` ON (movimientobodega.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
		  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recursoumedida`.recurso_id)
		  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (movimientobodegadetalle.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
		  AND (movimientobodegadetalle.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
		WHERE
		  movimientobodega.proyecto_id = ".$recurso['proyecto']." AND
		  movimientobodegadetalle.recurso_id = ".$recurso['recurso']."
		ORDER BY
		  movimientobodega.movimientobodega_fecha,
		  movimientobodega.movimientobodega_digitacion"  ;
//$resultado= $base8->Execute($sql);
//$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);
$saldo_fisico=0;$saldo_valor=0;
foreach ($results as $dato)
{
  $entradaf=0;$salidaf=0;
  if($dato['tipo']=='E')
  {
    $entradaf=$dato['cantidad'];
    $saldo_fisico=$saldo_fisico+$entradaf;	
  }else
  {
    $salidaf=$dato['cantidad'];
	$saldo_fisico=$saldo_fisico-$salidaf;

  }
  if($saldo_fisico<0)
  { 
  ?>
  <tr>
    <td align="left"><?=$dato['material']?></td>
    <td align="center"><?=$dato['fecha']?></td>
    <td align="right"><?=number_format($saldo_fisico,2,',','.')?></td>

  </tr>
  <?
  }

}
?>

<?
}
?>
</table>