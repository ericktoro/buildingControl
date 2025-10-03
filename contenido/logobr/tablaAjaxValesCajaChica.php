<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	 if (isset($_REQUEST['var2temp']))
     {
          $var2temp = $_REQUEST['var2temp'];
     }	

	      
	 $idProyecto=$_COOKIE['Obra'];
	 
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


$sql=" SELECT 
			  *,
			  date_format(cajachica_fecha, '%d-%m-%Y') AS cajachica_fecha,
			  ".$prefijo."LOGPRE.partida.partida_nombre,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre
			FROM
			  ".$prefijo."LOGPRE.presupuestopartida
			  INNER JOIN cajachica ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = cajachica.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (cajachica.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  LEFT OUTER JOIN `".$prefijo."logistica`.`proveedor` ON (cajachica.proveedor_codigo = `".$prefijo."logistica`.`proveedor`.proveedor_id)
	   WHERE cajachica.proyecto_id = $idProyecto ";
if($var2temp != ''){ $sql.=" AND (cajachica_foliodocto LIKE '".$var2temp."' OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$var2temp%') "; }
$sql.=" ORDER BY cajachica_fecha";

$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
//print $sql;

//}
?>
		  <p>Detalle Ingresado</p>
          <table class="table table-bordered table-striped">
               <tr>
                        <th width="5%"  style="text-align: center">Codigo</th>
                        <th width="10%" style="text-align: center">Fecha</th>
                        <th width="10%" style="text-align: center">Documento</th>
                        <th width="7%"  style="text-align: center">Folio</th>
                        <th width="7%"  style="text-align: center">Cantidad</th>
                        <th width="7%"  style="text-align: center">P. Unitario</th>
                        <th width="7%"  style="text-align: center">Total</th>
                        <th width="20%" style="text-align: center">Partida</th>
                        <th width="20%" style="text-align: center">Recurso</th>
                        <th width="5%"  style="text-align: center"></th>
                </tr>

<?php                

foreach($results as $result)
{
$total = $result['cajachica_cantidad'] * $result['cajachica_monto'];
?>

              <tr>
                   <td style="text-align: center"><?=$result['cajachica_id']; ?></td>
                   <td style="text-align: center"><?=$result['cajachica_fecha']; ?> </td>
                   <td style="text-align: center"><?=$result['documento_id']; ?></td>
                   <td style="text-align: center"><?=$result['cajachica_foliodocto']; ?></td>
                   <td style="text-align: right"><?=formatoNumero($result['cajachica_cantidad']); ?></td>
                   <td style="text-align: right"><?=formatoNumero($result['cajachica_monto']); ?></td>
                   <td style="text-align: right"><?=formatoNumero($total); ?></td>
                   <td style="text-align: left"><?=$result['partida_nombre']; ?> </td>
                   <td style="text-align: left"><?=$result['recurso_nombre']; ?> </td>
	   	     	   <td style="text-align: center"><a href="valeCajaChica.php?cajachica_foliodocto=<?=$result['cajachica_foliodocto']?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a></td>
			  </tr>
<?php 
}

?>
	          </tbody>

             <tr><td colspan="10" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
			 
<?php  include_once('paginacionTablaAjaxValeCajaChica.php'); ?> 
		
<?php 

}

?>
		
		
		
		
		
	