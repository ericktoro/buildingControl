<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

     
	if (isset($_REQUEST['nombre']))
     {
          $nombre = $_REQUEST['nombre'];
     }
	 if (isset($_REQUEST['partida_codigo']))
     {
          $partida_codigo = $_REQUEST['partida_codigo'];
     }
     
	 $idProyecto=$_COOKIE['Obra'];
	 
	 $cantDias = diferenciaDias($start_date, $end_date);
	 $diaComenzar = fechaNumero(1,$start_date);
	 //print $diaComenzar;
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
		
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql= " SELECT 
			  `".$prefijo."logistica`.`proveedor`.proveedor_nombre,
			  `".$prefijo."logistica`.`proveedor`.proveedor_direccion,
			  `".$prefijo."logistica`.`proveedor`.proveedor_fonoarea,
			  `".$prefijo."logistica`.`proveedor`.proveedor_fononumero,
			  `".$prefijo."logistica`.`proveedor`.proveedor_email,
			  `".$prefijo."logistica`.`proveedor`.proveedor_replegal,
			  `".$prefijo."logistica`.`proveedor`.proveedor_rut,
			  `".$prefijo."logistica`.`proveedor`.proveedor_dv,
			  (SELECT 
				  COUNT(`subcontratoF`.proveedor_id)
				FROM
				  `subcontratoF`
				  INNER JOIN `subcontratodetalle` ON (`subcontratoF`.subcontrato_id = `subcontratodetalle`.subcontrato_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`subcontratodetalle`.presupuestopartida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				WHERE `subcontratoF`.proveedor_id = `".$prefijo."logistica`.`proveedor`.proveedor_id
				GROUP BY `subcontratoF`.proveedor_id) AS existe
			FROM
			  `".$prefijo."logistica`.`proveedor` 
			WHERE
			  ".$prefijo."logistica.proveedor.proveedor_id <> 0 ";
	if($nombre != ""){	$sql.= " AND (".$prefijo."logistica.proveedor.proveedor_nombre LIKE '%$nombre%' OR `".$prefijo."logistica`.`proveedor`.proveedor_rut LIKE '%$nombre%') "; }	  
	if($partida_codigo != ""){ $sql.=" HAVING existe > 0"; }
	//print $sql;		
	 $resultado= $base8->Execute($sql);	
	 $cuenta_registros=$resultado->RecordCount();		
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 	 	

?>
<br><br>
<p>Detalle</p>
<table class="table table-bordered table-striped">

    <tr height="25">
	  		<th width="20%" style="text-align: center">Nombre</th>
	  		<th width="10%" style="text-align: center">Rut</th>
			<th width="25%" style="text-align: center">Direccion</th>
			<th width="10%" style="text-align: center">Telefono</th>
			<th width="15%" style="text-align: center">Email</th>
			<th width="20%" style="text-align: center">Representante Legal</th>
	</tr>
<?     
 	 $x=0;
	 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {		
		?>
		<tr>
		           <td style="text-align: left"><?=$result['proveedor_nombre'];?></td>
		           <td style="text-align: left"><?=formatoNumero($result['proveedor_rut']);?>-<?=$result['proveedor_dv'];?></td>	
				   <td style="text-align: left"><?=$result['proveedor_direccion'];?></td>
				   <td style="text-align: right"><?=$result['proveedor_fonoarea'];?>-<?=$result['proveedor_fononumero'];?></td>
				   <td style="text-align: left"><?=$result['proveedor_email'];?></td>
				   <td style="text-align: left"><?=$result['proveedor_replegal'];?></td>
		</tr>
				  
		<?php 	
		$x++;
     }

?>

</table>	
<? include_once('paginacionTablaAjaxExaminadorProveedores.php'); ?>
<?
}


?>
