<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	 	 
	 //print $idProveedor;
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
		
		
//if($var2temp != '' || ($start_date != '' && $end_date != '' )){
$sql="SELECT 
		  procesocompra.procesocompra_id,
		  date_format(procesocompra.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
		  procesocompra.usuario_id,
		  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		  MAX(`procesocompravisacion`.tipovisacion_id) AS tipovisacion_idS
		FROM
		  ".$prefijo."GESPRO.proyecto
		  INNER JOIN procesocompra ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = procesocompra.proyecto_codigo)
		  INNER JOIN `procesocompravisacion` ON (procesocompra.procesocompra_id = `procesocompravisacion`.procesocompra_id)
		
		GROUP BY
		  procesocompra.procesocompra_id
		HAVING tipovisacion_idS = 9";

$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
$results= $base2->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
//print $sql;
//}
?>
				 
		 <table class="table table-bordered table-striped" >
               <tr >
				  <th width="20%" style="text-align: center">Proceso Compra</th>
                  <th width="20%" style="text-align: center">Fecha</th>
				  <th width="60%" style="text-align: center">Obra</th>
               </tr>

<?php                

foreach($results AS $result)
{

?>

              <tr height="20">
                   <td style="text-align: center"><?=$result['procesocompra_id']?> </td>
                   <td style="text-align: center"><?=$result['procesocompra_fecha']?> </td>
				   <td style="text-align: left"><?=$result['proyecto_nombre']?></td>			  
			  </tr>
<?php 

}
?>
	          </tbody>

             <tr><td colspan="3" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
		
<?php  include_once('paginacionTablaAjaxProcesoCompraPendientes.php'); ?> 


<?

}

?>
		
		
		
		
		
	