<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['tipomovimiento_id']))
     {
          $tipomovimiento_id = $_REQUEST['tipomovimiento_id'];
     }
	 if (isset($_REQUEST['documento_id']))
     {
          $documento_id = $_REQUEST['documento_id'];
     }
	 if (isset($_REQUEST['folio_id']))
     {
          $folio_id = $_REQUEST['folio_id'];
     }
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
	 if (isset($_REQUEST['ordencompra_id']))
     {
          $ordencompra_id = $_REQUEST['ordencompra_id'];
     }
     
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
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
	
	$sql= " SELECT 
			  movimientobodega.movimientobodega_id,
			  IF(tipomovimiento_es='E','ENTRADA ','SALIDA ') AS tipomovimiento_nombre, 
			  tipomovimiento.tipomovimiento_es,
			  movimientobodega.proyecto_obraid, 
			  date_format(movimientobodega.movimientobodega_fecha,'%d-%m-%Y') AS movimientobodega_fecha, 
			  movimientobodega.movimientobodega_foliodoc
			FROM
			  tipomovimiento
			  INNER JOIN movimientobodega ON (tipomovimiento.tipomovimiento_id = movimientobodega.tipomovimiento_id)
			WHERE
			  movimientobodega.proyecto_id = $idProyecto ";
	if($documento_id != ''){ $sql.=" AND documento_id = '$documento_id' "; } 
	if($folio_id != ''){ $sql.=" AND movimientobodega_foliodoc = '$folio_id' "; }  
	if($ordencompra_id != ''){ $sql.=" AND movimientobodega.ordencompra_id = '$ordencompra_id' "; } 
	if($end_date != ''){ $sql.=" AND movimientobodega_fecha BETWEEN '$start_date' AND '$end_date' "; } 
	$sql.=" ORDER BY movimientobodega.movimientobodega_id";
	//print $sql;		
	
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	
	 	 	

?>
<br><br>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="10%" style="text-align: center">N Movimiento</th>
	  		<th width="10%" style="text-align: center">Folio documento</th>
            <th width="30%" style="text-align: center">Tipo Movimiento</th>
			<th width="15%" style="text-align: center">Fecha</th>
			<th width="5%"  style="text-align: center">Ver</th>
			<th width="5%"  style="text-align: center">Editar</th>
			<th width="5%"  style="text-align: center">Anular</th>
	</tr>
<?     
 	 $x=0;
	 /*<button class="btn btn-primary" type="button" onclick="ventanaDialegs11(<?=$result['movimientobodega_id'];?>,<?=$pagina;?>,'<?=$nombreUsuario;?>')"><i class="icon-minus icon-white"></i></button>*/
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
		?>
		<tr>
		           <td style="text-align: center"><?=$result['movimientobodega_id'];?></td>
		           <td style="text-align: center"><?=$result['movimientobodega_foliodoc'];?></td>	
		           <td style="text-align: left"><?=$result['tipomovimiento_nombre'];?> </td>
				   <td style="text-align: center"><?=$result['movimientobodega_fecha'];?></td>				   
				   <td style="text-align: center"><a href="valeBodega.php?id_get=<?=$result['movimientobodega_id'];?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a></td>
      			   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(61,<?=$result['movimientobodega_id'];?>,<?=$pagina;?>)"><i class="icon-edit icon-white"></i></button>   </td>
      			   <td style="text-align: center"> 
      			   </td> 
	   </tr>
				  
		<?php 	
		$x++;
     }

?>

<tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros; ?></td></tr>
</table>	
<? include_once('paginacionTablaAjaxMantenedorMovBod.php'); ?>	
</fieldset>
<?
}

/*
    <td class="total" align="center"><a href="javascript:borrarMovimientoBodega(<?=$result['movimientobodega_id'];?>,<?=$pagina;?>,'<?=$nombreUsuario;?>')"><img src="<?= IMAGENES_DIR ?>delete.png" width="23px" height="23px" border="0" /></a></td>
*/


?>
