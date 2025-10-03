<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['rut']))
     {
          $rut = $_REQUEST['rut'];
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
     
	 $sql=" SELECT 
			  proveedor.proveedor_id,
			  proveedor.proveedor_nombre,
			  proveedor.proveedor_rut,
			  proveedor.proveedor_dv
			FROM
			  proveedor
			WHERE
			  proveedor.proveedor_rut LIKE '$rut%'
			ORDER BY proveedor.proveedor_nombre";

	 //print $sql;

	 $resultado= $base9->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base9->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>

<table class="table table-bordered table-striped">
    <tr >
	  		<th width="60%" style="text-align: center">Nombre</th>
	  		<th width="35%" style="text-align: center">Rut</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	

	 ?>
  <tr >
	   <td style="text-align: left" onClick="cargarProveedorBusqueda(<?=$result['proveedor_id']; ?>,'<?=$result['proveedor_nombre']; ?>')"><?=$result['proveedor_nombre']; ?> </td>
	   <td style="text-align: left" onClick="cargarProveedorBusqueda(<?=$result['proveedor_id']; ?>,'<?=$result['proveedor_nombre']; ?>')"><?=formatoNumero($result['proveedor_rut']); ?> - <?=$result['proveedor_dv']; ?></td>
  </tr>
<?	
     }
	
?>
</table>	
<? include_once('paginacionTablaAjaxBuscarProveedores.php'); ?>


<?
}
?>
