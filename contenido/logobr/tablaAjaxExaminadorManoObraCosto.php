<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
     $idPartida = $_REQUEST['idPartida'];
     $sqlFiltro .=($idPartida)? " AND manoobracosto.presupuestopartida_id='$idPartida'" :'';
     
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
			  proyecto_codigo = '$idProyecto' $sqlFiltro 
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

	<tr  height="20">
	  		<th width="15%" align="center">Codigo</th>
	  		<th width="15%" align="center">Fecha</th>
            <th width="20%" align="center">Costo</th>
			<th width="50%" align="center">Partida</th>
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

     }
	
?>
<tr><td class="total" colspan="4" align="center" height="20">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? include_once('paginacionTablaAjaxManoObraCosto.php'); ?>
</fieldset>

<?
}
?>
