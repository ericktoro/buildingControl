<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['idSubContratoPartida']))
     {
          $idSubContratoPartida = $_REQUEST['idSubContratoPartida'];
     }
     $idProyecto=$_COOKIE['Obra'];
       
      //paginar
	 	$TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
     
	 $sql = "SELECT *, date_format(estadopago_fecha,'%d-%m-%Y') AS estadopago_fecha
	         FROM estadopago
			 WHERE  subcontratopartida_id = $idSubContratoPartida ORDER BY estadopago_fecha";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>
<fieldset> 
<legend>Estado de Pago</legend>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
<tr>
	<td align="right" width="100%" valign="top"><a href="javascript:ventana(51,<?= $idSubContratoPartida; ?>)"><img src="<?= IMAGENES_DIR ?>add.png" width="23px" height="23px" border="0" /></a>
	</td>
</tr>
</table>

<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr bgcolor="<?=$color1;?>" height="25">
	  		<th width="50%" align="center">Fecha</th>
	  		<th width="45%" align="center">Valor</th>
			<th width="5%" align="center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
  <tr height="25">
       <td class="total" align="center"><?= $result['estadopago_fecha']; ?></td>
       <td class="total" align="right"><?= formatoNumero($result['estadopago_valor']); ?></td>
	   <td class="total" align="center"><a href="javascript:eliminarEstadoDePago(<?= $result['estadopago_id']; ?>,<?= $idSubContratoPartida; ?>,<?=$pagina;?>)"><img src="<?= IMAGENES_DIR ?>delete.png" width="23px" height="23px" border="0" /></a> </td>
 </tr>
<?	
     }
	
?>
</table>	
<? include_once('paginacionTablaAjaxSubContratosEstadoPago.php'); ?>
</fieldset>

<?
}
?>
