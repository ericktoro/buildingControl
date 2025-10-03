<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 
	 
	 //////////////////////////////////////////////////////////////


	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
	
	if($cuenta_registros == 0){ $accion="-1"; }
	else{ $accion="1"; } 
	 
	 
	list($mes,$ano,) = explode("-",$periodo);
	 
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);
	// print $perfilCodigo;
     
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
     
	 $sql="SELECT *, date_format(subcontrato_fechainicio,'%d-%m-%Y') AS subcontrato_fechainicio
	 	   , date_format(subcontrato_fechatermino,'%d-%m-%Y') AS subcontrato_fechatermino
	 	   , subcontrato_nombre
			FROM subcontrato  
			WHERE subcontrato_nombre LIKE '%$busqueda%' AND proyecto_id = '$idProyecto' AND date_format(subcontrato_fechainicio, '%Y%m') >= '".$ano.$mes."' 
			AND subcontrato_estado = $accion  
			ORDER BY subcontrato_nombre";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");

?>
<br><br> 
<p>Detalle Ingresado</p>

<table class="table table-bordered table-striped">
<tr><td style="text-align: right"><button class="btn btn-primary" type="button" onclick="ventana(50)"><i class="icon-plus icon-white"></i></button>
	</td>
</tr>
</table>

<table class="table table-bordered table-striped">
    <tr>
	  		<th width="10%" style="text-align: center">Folio</th>
	  		<th width="35%" style="text-align: center">Sub Contrato</th>
			<th width="10%" style="text-align: center">O.C.</th>
			<th width="20%" style="text-align: center">Fecha Desde / Hasta</th>
			<th width="15%" style="text-align: center">Monto Facturacion</th>
			<th width="5%"  style="text-align: center">Anular</th>
            <th width="15%" style="text-align: center"></th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
     
?>
  <tr>
       <td style="text-align: center" OnClick="refrescarTablaCargarSubContrato(<?=$result['subcontrato_id']; ?>)"><?=$result['subcontrato_id']; ?></td>
	   <td style="text-align: left" OnClick="refrescarTablaCargarSubContrato(<?=$result['subcontrato_id']; ?>)"><?=$result['subcontrato_nombre']; ?> </td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarSubContrato(<?=$result['subcontrato_id']; ?>)"><?=$result['ordencompra_id']; ?> </td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarSubContrato(<?=$result['subcontrato_id']; ?>)"><?=$result['subcontrato_fechainicio']; ?> / <?=$result['subcontrato_fechatermino']; ?></td>
	   <td style="text-align: center" OnClick="refrescarTablaCargarSubContrato(<?=$result['subcontrato_id']; ?>)"><?=formatoNumero($result['subcontrato_facturacion']); ?> </td>
	   <td style="text-align: center"><? if($perfilCodigo == 10 || $perfilCodigo == 190){ ?> <button class="btn btn-primary" type="button" onclick="ventanaDialegs14(<?= $result['subcontrato_id']; ?>,<?= $pagina; ?>,'<?=$nombreUsuario?>')"><i class="icon-minus icon-white"></i></button> <? } ?></td>
 	 
     <td style="text-align: center"><a href="pdfEstadoPagos.php?id_get=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a></td></td>
 
 </tr>
<?	
     }
	
?>
 <tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr>
</table>	
<? include_once('paginacionTablaAjaxSubContratos.php'); ?>


<?
}
?>
