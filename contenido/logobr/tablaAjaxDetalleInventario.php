<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
     $idProyecto=$_COOKIE['Obra'];
	 
		 if (isset($_REQUEST['idInventario']) && $_REQUEST['idInventario']>0)
     {
         $idInventario = $_REQUEST['idInventario'];
		 $condicion.="  `inventario`.inventario_id='".$idInventario."' AND ";
	 }
	 
	 	 if ($_REQUEST['regularizados']==1)
     {
         $regularizados = $_REQUEST['regularizados'];
		 $condicion.="  (`inventario`.inventario_estado='V' OR `inventario`.inventario_estado='R' ) AND ";
	 }
    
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
		
	 $fechaHasta=date('Y-m-d');	
     
	
  $sql="SELECT `inventario`.inventario_id,
       `inventario`.proyecto_id,
       `inventario`.inventario_fecha,
       `inventario`.inventario_realizadopor,
       `inventario`.inventario_aprobadopor,
       `inventario`.inventario_aprobadofecha,
       `inventario`.inventario_finalizadopor,
       `inventario`.inventario_finalizadofecha,
       `inventario`.inventario_estado,
       `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
       `remuneracion`.`empresa`.empresa_nombre
FROM `inventario`
     INNER JOIN `".$prefijo."GESPRO`.`proyecto` ON (`inventario`.proyecto_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo)
     INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo  = `".$prefijo."remuneracion`.`empresa`.empresa_codigo) 
	 WHERE $condicion 
	  `inventario`.inventario_id<>0";

  
	print $sql;
	 $resultado=$base8->Execute($sql);
	$cuenta_registros=$resultado->RecordCount();
	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	$results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	$results2= $base8->GetArray($sql); 
	

	?>


	
<table width="100%" cellpadding="0" cellspacing="0">
			<tr>
				<th width="5%">N&deg; de Folio</th>
				<th width="20%">Fecha</th>
				<th width="5%">Empresa</th>
				<th width="10%">Obra</th>
				<th width="10%">Estado</th>
				<th width="10%"></th>
				<th width="5%"></th>
				
			</tr>
			
<?php 

	foreach ($results as $result){	
		
		?>
			<tr height="25" >
				<td class="total" align="center"><?=$result['inventario_id'];?></td>	
				<td class="total" align="left"><?=$result['inventario_fecha'];?></td>
				<td class="total" align="left"><?=$result['empresa_nombre'];?></td>
				<td class="total" align="left"><?=$result['proyecto_nombre'];?></td>
				<td class="total" align="left"><?=$result['inventario_estado'];?></td>
				<td class="total" align="center"><a href="pdfRegularizadoInventario.php?idProyecto=<?=$result['proyecto_id'];?>&idInventario=<?=$result['inventario_id'];?>" ><img src="imagenes/pdf.png" width="25px" height="25px" border="0" /></a></td>	
				<td class="total" align="center"><a href="contenido/logobr/exportaciones/excelRegularizadoInventario.php?idProyecto=<?=$result['proyecto_id'];?>&idInventario=<?=$result['inventario_id'];?>" ><img src="imagenes/xls.png" width="25px" height="25px" border="0" /></a></td>	
			</tr>
			
<?php		}
			
?>
			
			
			</tbody></table>
			<table width="100%"><tr><td align="center"><?=$cuenta_registros;?> Registros Encontrados</td></tr></tbody></table>
<? 
include_once('paginacionTablaAjaxDetalleInventario.php'); 
}
?>
