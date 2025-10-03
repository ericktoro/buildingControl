<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informeValesBodega.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;


     $idProyecto=$_COOKIE['Obra'];
       
     
	 $sql=" SELECT *,
			  date_format(cajachica_fecha, '%d-%m-%Y') AS cajachica_fecha,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  `".$prefijo."LOGABA`.`recurso`.recurso_nombre
			FROM
			  ".$prefijo."LOGPRE.presupuestopartida
			  INNER JOIN cajachica ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = cajachica.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (cajachica.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
			WHERE
			  proyecto_id = '$idProyecto'
			ORDER BY
			  cajachica_fecha";

	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);

?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">

	<tr  height="20">
	  		<th width="5%" align="center">Codigo</th>
	  		<th width="10%" align="center">Fecha</th>
			<th width="10%" align="center">Documento</th>
			<th width="7%" align="center">Folio</th>
			<th width="7%" align="center">Cantidad</th>
            <th width="7%" align="center">P. Unitario</th>
            <th width="7%" align="center">Total</th>
			<th width="20%" align="center">Partida</th>
			<th width="20%" align="center">Recurso</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
      $total = $result['cajachica_cantidad'] * $result['cajachica_monto'];
?>
  <tr height="20">
       <td class="total" align="center"><?=$result['cajachica_id']; ?></td>
	   <td class="total" align="center"><?=$result['cajachica_fecha']; ?> </td>
	   <td class="total" align="center"><?=$result['documento_id']; ?></td>
	   <td class="total" align="right"><?=$result['cajachica_foliodocto']; ?></td>
	   <td class="total" align="right"><?=formatoNumero($result['cajachica_cantidad']); ?></td>
       <td class="total" align="right"><?=formatoNumero($result['cajachica_monto']); ?></td>
       <td class="total" align="right"><?=formatoNumero($total); ?></td>
	   <td class="total" align="left"><?=$result['partida_nombre']; ?> </td>
	   <td class="total" align="left"><?=$result['recurso_nombre']; ?> </td>
</tr>
<?	
     $totalF = $totalF + $total;
     }
	
?>
   <tr height="25">
       <td class="total" align="center"></td>
	   <td class="total" align="center"></td>
	   <td class="total" align="center"></td>
	   <td class="total" align="right"></td>
       <td class="total" align="right"></td>
       <td class="total" align="right"></td>
	   <td class="total" align="right"><?=formatoNumero($totalF); ?></td>
	   <td class="total" align="left"></td>
	   <td class="total" align="left"></td>
  </tr>
</table>	
<? 

?>
