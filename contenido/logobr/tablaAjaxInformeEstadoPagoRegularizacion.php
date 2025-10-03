<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['ordenCompra']))
     {
          $ordenCompra = $_REQUEST['ordenCompra'];
     }	
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
 	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	      
	 $idProyecto=$_COOKIE['Obra'];
	 
	 //print $idProveedor;
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
	 
if($idProyecto!=""){
	
		$sql="  SELECT 
				  estadopago.estadopago_valor,
				  subcontrato.subcontrato_id,
				  estadopago.estadopago_id,
				  estadopago.estadopago_fecha,
				  subcontrato.subcontrato_nombre,
				  subcontrato.subcontrato_fechainicio,
				  subcontrato.subcontrato_fechatermino,
				  subcontrato.ordencompra_id,
				  ".$prefijo."LOGPRE.partida.partida_nombre
				FROM
				  estadopago
				  INNER JOIN subcontratopartida ON (estadopago.subcontratopartida_id = subcontratopartida.subcontratopartida_id)
				  INNER JOIN subcontrato ON (subcontratopartida.subcontrato_id = subcontrato.subcontrato_id)
				  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida ON (subcontratopartida.presupuestopartida_id = ".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id)
				  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
				WHERE
				  subcontrato.proyecto_id = $idProyecto ";
		if($idPartida != ''){ $sql.=" AND subcontratopartida.presupuestopartida_id = $idPartida "; }
		if($ordenCompra != ''){ $sql.=" AND subcontrato.ordencompra_id = $ordenCompra "; }
        if($start_date != ''){ $sql.=" AND estadopago.estadopago_fecha BETWEEN '$start_date' AND '$end_date'  "; }
		$sql.="	HAVING estadopago.estadopago_valor > 0
				ORDER BY estadopago.estadopago_id ";
	    $resultado= $base8->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();		
		$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	$results= $base8->GetArray($sql);
		//print $sql;
?>
<fieldset>
<legend>Informe</legend>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
  <tr height="20px">
	<td width="5%" colspan="9" align="right"><a href="contenido/logobr/exportaciones/excelEstadoPagoRegularizacion.php?idPartida=<?=$idPartida?>&ordenCompra=<?=$ordenCompra?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>"><img src="imagenes/xls.png" alt="xls" border="0" width="25" height="25" /></a></td>
  </tr>
    <tr height="20">
            <th width="5%" align="center">Codigo</th>
            <th width="5%" align="center">N EP</th>
  			<th width="18%" align="center">SubContrato</th>
  			<th width="25%" align="center">Partida</th> 
  			<th width="5%" align="center">O.C</th>
  			<th width="15%" align="center">Fecha de Pago</th>
  			<th width="15%" align="center">Valor </th>
  			
            		
	</tr>
<?php 

foreach ($results as $result){
?>
  <tr height="20">
       <td class="total" align="center"><?=$result['subcontrato_id']?></td>
       <td class="total" align="center"><?=$result['estadopago_id']?></td>
	   <td class="total" align="left"><?=$result['subcontrato_nombre']?></td>
	   <td class="total" align="left"><?=$result['partida_nombre']?></td>
	   <td class="total" align="right"><?=$result['ordencompra_id']?></td>
	   <td class="total" align="center"><?=$result['estadopago_fecha']?></td>
	   <td class="total" align="right">$ <?=formatoNumero2($result['estadopago_valor'],0)?></td>
      
  </tr>
  
<?php 
}

?>
  <tr height="20">
       <td class="total" align="center" colspan="7">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>	

</fieldset>
<?php
}
else{
?>
<center><br><br><br>SELECCIONE PROYECTO!!</center>
<?php 
}	
}
?>
