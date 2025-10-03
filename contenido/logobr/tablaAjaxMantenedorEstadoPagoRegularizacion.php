<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	    //paginar
		if (isset($_REQUEST['buscar']))
		{
			  $busqueda = $_REQUEST['buscar'];
		}
		$idProyecto=$_COOKIE['Obra'];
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
			WHERE subcontrato_nombre LIKE '%$busqueda%' AND proyecto_id = '$idProyecto' 
			AND subcontrato_estado = 1  
			ORDER BY subcontrato_nombre";
	//print $sql;
	 $resultado= $base8->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
}
?>
<br><br>
<p>Detalle Ingresado</p>

<table class="table table-bordered table-striped">
    <tr >
	  		<th width="10%" style="text-align: center">Folio</th>
	  		<th width="35%" style="text-align: center">Sub Contrato</th>
			<th width="10%" style="text-align: center">O.C.</th>
			<th width="20%" style="text-align: center">Fecha Desde / Hasta</th>
			<th width="15%" style="text-align: center">Monto Facturacion</th>
            <th width="5%"  style="text-align: center"></th>
            <th width="5%"  style="text-align: center"></th>
	</tr>
    <? 
	foreach($results as $result)
	{
	?>
    <tr>
       <td style="text-align: center"><?=$result['subcontrato_id'];?></td>
	   <td style="text-align: left"><?=$result['subcontrato_nombre'];?></td>
	   <td style="text-align: center"><?=$result['ordencompra_id']; ?></td>
	   <td style="text-align: center"><?=$result['subcontrato_fechainicio']; ?> / <?=$result['subcontrato_fechatermino']; ?></td>
	   <td style="text-align: right"><?=formatoNumero($result['subcontrato_facturacion']); ?> </td>
       <td style="text-align: center"><a href="pdfEstadoPagos.php?id_get=<?= $result['subcontrato_id']; ?>"><img src="<?= IMAGENES_DIR ?>pdf.png" width="25px" height="25px" border="0" /></a></td></td>
	   <td style="text-align: center">
       <button class="btn btn-primary" type="button" onclick="ventana(106,<?=$result['subcontrato_id']?>)"><i class="icon-edit icon-white"></i></button>
       </td>
	</tr>
    <? 
	}
	?>






