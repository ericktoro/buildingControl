<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     
     //paginar
	 	$TAMANO_PAGINA = 500;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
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
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>
<fieldset> 
<legend>Detalle Ingresado</legend>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="5"><a href="contenido/logobr/exportaciones/excelManoObraCosto.php"><img src="imagenes/xls.png" width="23px" height="23px" border="0" /></a></td>
	</tr>
	<tr  height="20">
	  		<th width="5%" align="center">Codigo</th>
	  		<th width="10%" align="center">Fecha</th>
            <th width="7%" align="center">P. Unitario</th>
			<th width="20%" align="center">Partida</th>
			<th width="5%" align="center"></th>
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
	   <td class="total" align="center"><a href="javascript:eliminarManoObraCosto(<?= $result['manoobracosto_id']; ?>,<?= $pagina; ?>)"><img src="<?= IMAGENES_DIR ?>delete.png" width="17px" height="17px" border="0" /></a> </td>
  </tr>
<?	

     }
	
?>
<tr><td class="total" colspan="5" align="center" height="20">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAjaxManoObraCosto.php'); ?>
</fieldset>

<?
}
?>
