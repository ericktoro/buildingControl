<?php
include("../../lib/config.php");
include("../../lib/funciones_BD.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 $idProyecto=$_COOKIE['Obra'];
	
	 $fechaActual=date('Y-m-d');
	 if (isset($_REQUEST['busqueda']))
     {
          $busqueda = $_REQUEST['busqueda'];
     }
	  if (isset($_REQUEST['desde']))
     {
          $start_date = $_REQUEST['desde'];
     }
	 if (isset($_REQUEST['hasta']))
     {
          $end_date = $_REQUEST['hasta'];
     }  
		  
	        $sql="SELECT
			".$prefijo."LOGOBR.subcontratoF.subcontrato_nombre,
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
			".$prefijo."logistica.proveedor.proveedor_nombre,
			".$prefijo."LOGOBR.subcontratodetalleversion.subcontratodetalle_version,
			".$prefijo."LOGOBR.subcontratodetalleversion.subcontratodetalleversion_estado,
			".$prefijo."LOGOBR.subcontratodetalleversion.subcontratodetalle_total
			FROM
			".$prefijo."LOGOBR.subcontratodetalleversion
			INNER JOIN ".$prefijo."LOGOBR.subcontratoF ON ".$prefijo."LOGOBR.subcontratoF.subcontrato_id = ".$prefijo."LOGOBR.subcontratodetalleversion.subcontrato_id
			INNER JOIN ".$prefijo."logistica.proveedor ON ".$prefijo."logistica.proveedor.proveedor_id = ".$prefijo."LOGOBR.subcontratoF.proveedor_id
			WHERE
			subcontratoF.proyecto_id = $idProyecto AND
			subcontratoF.subcontrato_fecha >= '$start_date' AND 
		    subcontratoF.subcontrato_fecha <= '$end_date'";
			if($busqueda != ""){ $sql.=" AND (`subcontratoF`.subcontrato_id = '$busqueda' "; }	
	 		if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_nombre LIKE '%$busqueda%' "; }
	 		if($busqueda != ""){ $sql.=" OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '$busqueda%') "; }
			$sql.=" 
			GROUP BY
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id
			ORDER BY
			".$prefijo."LOGOBR.subcontratoF.subcontrato_id ASC";
			$resultado= $base8->Execute($sql);
	 		$cuenta_registros=$resultado->RecordCount();		
			$results= $base8->GetArray($sql);  
?>
<br> 
<p>Detalle </p>
<table class="table table-bordered table-striped">
     <tr>
	  		<th width="5%" style="text-align: center">N&deg; S.C.</th>
			<th width="5%" style="text-align: center">Sub Contrato</th>
			<th width="5%" style="text-align: center">Anexos</th>
            <th width="1%" style="text-align: center">VPT</th>
			<th width="1%" style="text-align: center">VPO</th>
			<th width="1%" style="text-align: center">VSGC</th>
			<th width="1%" style="text-align: center">VJA</th>
			<th width="1%" style="text-align: center">VGC</th>
			<th width="27%" style="text-align: center">Subcontrato</th>
			<th width="8%" style="text-align: center">Total</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO	
     foreach($results as $result) 
     {	
			  if($result['subcontratodetalleversion_estado'] == 1){ 
			  
				$vpt='<i class="icon-ban-circle"></i>';
				$vpo='<i class="icon-ban-circle"></i>';
				$vsgc='<i class="icon-ban-circle"></i>';
				$vja='<i class="icon-ban-circle"></i>';
				$vgc='<i class="icon-ban-circle"></i>';
			 }
			  if($result['subcontratodetalleversion_estado'] == 2){ 
			  
				$vpt='<i class="icon-ok"></i>';
				$vpo='<i class="icon-ban-circle"></i>';
				$vsgc='<i class="icon-ban-circle"></i>';
				$vja='<i class="icon-ban-circle"></i>';
				$vgc='<i class="icon-ban-circle"></i>';
			 }
			  if($result['subcontratodetalleversion_estado'] == 3){ 
			  
				$vpt='<i class="icon-ok"></i>';
				$vpo='<i class="icon-ok"></i>';
				$vsgc='<i class="icon-ban-circle"></i>';
				$vja='<i class="icon-ban-circle"></i>';
				$vgc='<i class="icon-ban-circle"></i>';
			 }
			 if($result['subcontratodetalleversion_estado'] == 5){  
				
				$vpt='<i class="icon-ok"></i>';
				$vpo='<i class="icon-ok"></i>';
				$vsgc='<i class="icon-ok"></i>';
				$vja='<i class="icon-ban-circle"></i>';
				$vgc='<i class="icon-ban-circle"></i>';
				
			 }
			 if($result['subcontratodetalleversion_estado'] == 7){  
			 
				$vpt='<i class="icon-ok"></i>';
				$vpo='<i class="icon-ok"></i>';
				$vsgc='<i class="icon-ok"></i>';
				$vja='<i class="icon-ok"></i>';
				$vgc='<i class="icon-ban-circle"></i>';
			 }
			 if($result['subcontratodetalleversion_estado'] == 9){  
			 	$vpt='<i class="icon-ok"></i>';
				$vpo='<i class="icon-ok"></i>';
				$vsgc='<i class="icon-ok"></i>';
				$vja='<i class="icon-ok"></i>';
				$vgc='<i class="icon-ok"></i>';
			 }
?>
  <tr>
       <td style="text-align: center"><?=$result['subcontrato_id']?></td>
	   <td style="text-align: center"><a href="subContratoPdf.php?idProceso=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a></td>
       <td style="text-align: center"><a href="anexoSubContratoPdf.php?idProceso=<?=$result['subcontrato_id'];?>&version=<?=$result['subcontratodetalle_version']?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0"/></a></td>
       <td style="text-align: center"><?=$vpt?></td>
	   <td style="text-align: center"><?=$vpo?></td>
	   <td style="text-align: center"><?=$vsgc?></td>
	   <td style="text-align: center"><?=$vja?></td>
       <td style="text-align: center"><?=$vgc?></td>
       <td style="text-align: left"><?=$result['subcontrato_nombre']?></td>
       <td style="text-align: right"><?=formatoNumero($result['subcontratodetalle_total']);?></td>
  </tr>
<?	
     }	 
?>
<tr><td colspan="10" style="text-align: center">Numero de registros encontrados:  <?=$cuenta_registros ?></td></tr></table>	
<? // include_once('paginacionTablaMantenedorAnexoSubContratoVisar.php'); ?>

<?
}
?>
