<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;
/*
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
	 */
     
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql= " SELECT p.partida_nombre, p.partida_codigo
			FROM presupuestopartida AS pp
			JOIN partida AS p ON pp.partida_id = p.partida_codigo
			JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
			WHERE pr.proyecto_codigo = '$idProyecto'
			AND presupuesto_version = (SELECT
			MAX(presupuesto_version) FROM presupuesto  WHERE
			proyecto_codigo = '$idProyecto')
			ORDER BY p.partida_nombre";
	//print $sql;		
	$results= $base4->GetArray($sql);	
	 	 	

?>

<table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<th width="25%">Codigo</th>
	  		<th width="75%">Partida</th>
	</tr>
<?     
 	 $x=0;
	 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
		?>
		<tr height="25">
		           <td class="total" align="center"><?=$result['partida_codigo'];?></td>
		           <td class="total" align="left"><?=$result['partida_nombre'];?></td>	
		</tr>
				  
		<?php 	
		$x++;
     }

?>

</table>	

<?
//}

/*
    <td class="total" align="center"><a href="javascript:borrarMovimientoBodega(<?=$result['movimientobodega_id'];?>,<?=$pagina;?>,'<?=$nombreUsuario;?>')"><img src="<?= IMAGENES_DIR ?>delete.png" width="23px" height="23px" border="0" /></a></td>
*/


?>
