<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];
	 }	  
	 	//paginar
	 	$TAMANO_PAGINA = 5;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

	 //QUERY LISTADO DATOS EN LA TABLA
     $sql = "SELECT recursoumedida.*, umedida.umedida_corto FROM recursoumedida JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recurso_id = '$idRecurso' AND recursoumedida_tipo = 'S'" ;
	 $resultas= $base2->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 

//se empieza a armar la tabla:
?>
<br>
<center>
<p>U.M Secundarias Agregadas</p>
<table class="table table-bordered table-striped">
    <tr  height="25">
	  		<td width="10%" style="text-align: center">N</td>
	  		<td width="65%" style="text-align: center">U.M</td>
			<td width="10%" style="text-align: center">Factor</td>
			<td width="15%" style="text-align: center"></td>
	</tr>
<?     
     foreach($results AS $result)
     {	 
?>
    <tr height="25">
       <td style="text-align: center"><?=$result['recursoumedida_id']; ?></td>
	   <td style="text-align: left"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><input type="text" class="input-mini" value="<?=$result['recursoumedida_factor']; ?>" name="numeroFactor" size="5" onChange="enviarNumeroFactor(<?= $result['recursoumedida_id'] ?>,<?= $idRecurso ?>,this.value);"></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarUnidadMedidaSecundaria(<?= $result['recursoumedida_id']; ?>,<?= $idRecurso; ?>)"><i class="icon-minus icon-white"></i></button> </td>
   </tr>
<? 
     }
?>
</table>
</center>
<? include_once('paginacionTablaAjaxUnidadMedidaSecund.php'); ?>

<?
}
?>
