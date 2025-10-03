<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=control_inventario.xls");
header("Pragma: no-cache");
header("Expires: 0");
	
	
$idInventario=$_GET['idInventario'];
$idProyecto=$_COOKIE['Obra'];

session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];


$sql=" SELECT 
		  inventariodetalle.inventariodetalle_codigo,
		  inventariodetalle.inventario_codigo,
		  inventariodetalle.recurso_codigo,
		  inventariodetalle.inventariodetalle_punitario,
		  inventariodetalle.inventariodetalle_cantidad,
		  inventariodetalle.inventariodetalle_total,
		  inventariodetalle.tipomovimiento_codigo,
		  inventariodetalle.umedida_corto,
		  inventariodetalle.recurso_nombre,
		  DATE_FORMAT(inventariodetalle.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov,
		  inventariotemp.inventariotemp_cantidad,
		  inventariodetalle.inventariodetalle_cantidad - inventariotemp.inventariotemp_cantidad AS diferencia,
		  SUM(`inventariotempregularizacion`.inventariotempregularizacion_cantidad) AS inventariotempregularizacion_cantidad
		FROM
		  inventario
		  INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo) AND (inventario.`proyecto_codigo` = `inventariodetalle`.`proyecto_codigo`)
		  INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo) AND (inventariodetalle.`proyecto_codigo` = `inventariotemp`.`proyecto_codigo`)
		  LEFT JOIN `inventariotempregularizacion` ON (inventariodetalle.recurso_codigo = `inventariotempregularizacion`.recurso_codigo)
		  AND (`inventariotempregularizacion`.usuario_codigo = inventariotemp.usuario_codigo) AND (`inventariotemp`.`proyecto_codigo` = `inventariotempregularizacion`.`proyecto_codigo`)
		WHERE
		  inventario.inventario_codigo = $idInventario AND 
		  `inventariotemp`.`proyecto_codigo` = $idProyecto AND 
		  inventariotemp.usuario_codigo = '$nombreUsuario'
		GROUP BY
		  inventariodetalle.recurso_codigo
		HAVING
		  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
		ORDER BY
		  inventariodetalle.recurso_nombre";
$results=$base8->GetArray($sql);


?>
    <br />

	<table width="100%" border="1" cellpadding="1" cellspacing="1">
     
    <tr>
	     <th width="90%" colspan="8" align="center">INFORMACION SISTEMA LOGISTICA</th>
         <th width="10%" align="center" colspan="3">INVENTARIO</th>
	  </tr>

      <tr>
	     <th width="5%">CODIGO</th>
		 <th width="20%">DETALLE DEL INSUMO</th>
		 <th width="10%">VALOR $</th>
		 <th width="10%">TOTAL STOCK EN BODEGA</th>
		 <th width="10%">U.M.</th>
		 <th width="10%">VALORIZACION DE STOCK</th>
		 <th width="10%">TIPO</th>
		 <th width="10%">FECHA ULTIMO MOVIMIENTO</th>         
         <th width="5%">CANTIDAD EN BODEGA</th>
         <th width="5%">DIFERENCIA</th>
         <th width="5%">VALORIZACION (DIFERENCIA)</th>
	  </tr>
<?


foreach ($results as $result){							
							
						
							//$saldoMonetario = $result['movimientobodegadetalle_punitario'] * $result['stock'];
							
							$sql = "INSERT INTO inventariotemp (recurso_codigo, inventariotemp_cantidad, usuario_codigo) 
									VALUES (".$result['recurso_codigo'].", '".$result['inventariodetalle_punitario']."', '$nombreUsuario')";
							$base8->Execute($sql);
							
							 $sumaValorizado=$sumaValorizado+$result['inventariodetalle_total'];
							 $valorizacion= $result['inventariodetalle_punitario'] * $result['diferencia'];
							 
							 ?>
							  <tr height="20px">
								 <td class="total" align="center" ><?=$result['recurso_codigo']?></td>
								 <td class="total" align="left"><?=$result['recurso_nombre']?></td>
								 <td class="total" align="right"><?=number_format($result['inventariodetalle_punitario'],0,",",".")?></td>
								 <td class="total" align="right"><?=number_format($result['inventariodetalle_cantidad'],2,",",".")?></td>
								 <td class="total" align="center"><?=$result['umedida_corto']?></td>
								 <td class="total" align="right"><?=number_format($result['inventariodetalle_total'],0,",",".")?></td>
								 <td class="total" align="center"><?=$result['tipomovimiento_codigo']?></td>
								 <td class="total" align="center"><?=$result['inventariodetalle_fechaumov']?></td>                                 
                                 <td class="total" align="right"><?=number_format($result['inventariotemp_cantidad'],2,",",".")?></td>
                                 <td class="total" align="right"><?=number_format($result['diferencia'],2,",",".")?></td>
                                 <td class="total" align="right"><?=number_format($valorizacion,0,",",".")?></td>
							  </tr>
							 
							 <?				
							$valorizacionT = $valorizacionT + $valorizacion;

}

?>

								<tr height="20px">
								 <td ></td>
								 <td ></td>
								 <td ></td>
								 <td align="center">TOTAL</td>
								 <td ></td>
								 <td align="right"><?=number_format($sumaValorizado,0,",",".")?></td>
								 <td ></td>
								 <td ></td>
                                 <td align="center" ></td>
                                 <td ></td>
                                 <td> <?=number_format($valorizacionT,0,",",".")?></td>
							  </tr>
                             
<?

	


?>