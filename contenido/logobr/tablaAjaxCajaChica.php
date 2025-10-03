<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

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
			  cajachica_id DESC";

	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>

<p>Detalle Ingresado</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="9"><a href="contenido/logobr/exportaciones/excelCajaChica.php"><img src="imagenes/xls.png" width="50px" height="50px" border="0" /></a></td>
	</tr>
</table>
<table class="table table-bordered table-striped">
	<tr  height="20">
	  		<th width="5%"  style="text-align: center">Codigo</th>
	  		<th width="10%" style="text-align: center">Fecha</th>
			<th width="10%" style="text-align: center">Documento</th>
			<th width="7%"  style="text-align: center">Folio</th>
			<th width="7%"  style="text-align: center">Cantidad</th>
            <th width="7%"  style="text-align: center">P. Unitario</th>
            <th width="7%"  style="text-align: center">Total</th>
			<th width="20%" style="text-align: center">Partida</th>
			<th width="20%" style="text-align: center">Recurso</th>

	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
      $total = $result['cajachica_cantidad'] * $result['cajachica_monto'];
?>
  <tr >
       <td style="text-align: center"><?=$result['cajachica_id']; ?></td>
	   <td style="text-align: center"><?=$result['cajachica_fecha']; ?> </td>
	   <td style="text-align: center"><?=$result['documento_id']; ?></td>
	   <td style="text-align: center"><?=$result['cajachica_foliodocto']; ?></td>
	   <td style="text-align: right"><?=formatoNumero($result['cajachica_cantidad']); ?></td>
       <td style="text-align: right"><?=formatoNumero($result['cajachica_monto']); ?></td>
       <td style="text-align: right"><?=formatoNumero($total); ?></td>
	   <td style="text-align: left"><?=$result['partida_nombre']; ?> </td>
	   <td style="text-align: left"><?=$result['recurso_nombre']; ?> </td>
	     </tr>
<?	
     }
	
?>
<tr><td colspan="9" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAjaxCajaChica.php'); ?>


<?
}
?>
