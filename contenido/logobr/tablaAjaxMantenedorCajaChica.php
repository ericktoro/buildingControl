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


$idProyecto=$_COOKIE['Obra'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fechaActual=date('Y-m-d');
	

$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
$resultado= $base8->Execute($sql3);
$cuenta_registros=$resultado->RecordCount();
$rs=$base8->GetArray($sql3);
//print $contenido.=$sql3;
$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");

list($mes,$ano,) = explode("-",$periodo);


$sql=" SELECT *,
	     date_format(cajachica_fecha, '%d-%m-%Y') AS cajachica_fecha,
	     ".$prefijo."LOGPRE.partida.partida_nombre,
	     `".$prefijo."LOGABA`.`recurso`.recurso_nombre
	   FROM
		 ".$prefijo."LOGPRE.presupuestopartida
		 INNER JOIN cajachica ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = cajachica.presupuestopartida_id)
		 INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		 INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (cajachica.recurso_id = `".$prefijo."LOGABA`.`recurso`.recurso_id) 
	   WHERE cajachica.proyecto_id = $idProyecto 
	   	AND date_format(cajachica_fecha, '%Y%m') >= '".$ano.$mes."' ";
if($var2temp != ''){ $sql.=" AND cajachica_foliodocto LIKE '".$var2temp."'"; }
$sql.=" ORDER BY cajachica_id DESC";

$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
//print $sql;

//}




?>
	   <p>Detalle Ingresado</p>
       <table class="table table-bordered table-striped">
               <tr >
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
                        <th width="5%"  style="text-align: center"></th>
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
                   <td style="text-align: right"><?=$result['cajachica_foliodocto']; ?></td>
                   <td style="text-align: right"><?=formatoNumero($result['cajachica_cantidad']); ?></td>
                   <td style="text-align: right"><?=formatoNumero($result['cajachica_monto']); ?></td>
                   <td style="text-align: right"><?=formatoNumero($total); ?></td>
                   <td style="text-align: left"><?=$result['partida_nombre']; ?> </td>
                   <td style="text-align: left"><?=$result['recurso_nombre']; ?> </td>
	   	     	   <td style="text-align: center"><a href="valeCajaChica.php?cajachica_foliodocto=<?=$result['cajachica_foliodocto']?>"><img src="<?=IMAGENES_DIR?>pdf.png" width="25px" height="25px" border="0" /></a></td>
                   <td class="total" align="center"><button class="btn btn-primary" type="button" onclick="ventana(92,<?=$result['cajachica_id'];?>,<?=$pagina;?>)"><i class="icon-edit icon-white"></i></button> </td>
				   <td class="total" align="center"><button class="btn btn-primary" type="button" onclick="ventanaDialegs10(<?= $result['cajachica_id']; ?>,<?= $pagina; ?>)"><i class="icon-minus icon-white"></i></button></td>

              </tr>
<?php 
}

?>
	             <tr><td colspan="12" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
			 
<?php  include_once('paginacionTablaAjaxMantenedorCajaChica.php'); ?> 
		
<?php 

}

?>
		
		
		
		
		
	