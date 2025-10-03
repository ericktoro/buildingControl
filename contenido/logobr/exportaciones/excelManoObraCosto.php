<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=manoobracosto.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;


     $idProyecto=$_COOKIE['Obra'];
       
     
	 $sql=" SELECT *,
			  date_format(manoobracosto_fecha, '%d-%m-%Y') AS manoobracosto_fecha,
			  LOGPRE.partida.partida_nombre
			FROM
			  LOGPRE.presupuestopartida
			  INNER JOIN manoobracosto ON (LOGPRE.presupuestopartida.presupuestopartida_id = manoobracosto.presupuestopartida_id)
			  INNER JOIN LOGPRE.partida ON (LOGPRE.presupuestopartida.partida_id = LOGPRE.partida.partida_codigo)
			WHERE
			  proyecto_codigo = '$idProyecto'
			ORDER BY
			  manoobracosto_fecha";

	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base8->GetArray($sql);

?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">

	<tr  height="20">
	  		<th width="5%" align="center">Codigo</th>
	  		<th width="10%" align="center">Fecha</th>
            <th width="7%" align="center">P. Unitario</th>
			<th width="20%" align="center">Partida</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
?>
  <tr height="20">
       <td class="total" align="center"><?=$result['manoobracosto_id']; ?></td>
	   <td class="total" align="center"><?=$result['manoobracosto_fecha']; ?> </td>
       <td class="total" align="right"><?=formatoNumero($result['manoobracosto_monto']); ?></td>
	   <td class="total" align="left"><?=$result['partida_nombre']; ?> </td>
</tr>
<?	
     $totalF = $totalF + $total;
     }
	
?>

</table>	
<? 

?>
