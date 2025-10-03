<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	
	$idInventario=$_REQUEST['idInventario'];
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
		  INNER JOIN inventariodetalle ON (inventario.inventario_codigo = inventariodetalle.inventario_codigo)
		  INNER JOIN inventariotemp ON (inventariodetalle.recurso_codigo = inventariotemp.recurso_codigo)
		  LEFT JOIN `inventariotempregularizacion` ON (inventariodetalle.recurso_codigo = `inventariotempregularizacion`.recurso_codigo)
		  AND (`inventariotempregularizacion`.usuario_codigo = inventariotemp.usuario_codigo)
		WHERE
		  inventario.inventario_codigo = $idInventario AND 
		  inventariotemp.proyecto_codigo = $idProyecto AND 
		  inventariotemp.usuario_codigo = '$nombreUsuario'
		GROUP BY
		  inventariodetalle.recurso_codigo
		HAVING
		  inventariodetalle.inventariodetalle_cantidad <> inventariotemp.inventariotemp_cantidad
		ORDER BY
		  inventariodetalle.recurso_nombre ";
		$resultado= $base8->Execute($sql);
		$cuenta_registros=$resultado->RecordCount();
		$results=$base8->GetArray($sql);


?>
    <br><br>

	<table class="table table-bordered table-striped">
     
    <tr>
	     <td width="100%" colspan="11" style="text-align: right"><a href="contenido/logobr/exportaciones/excelControlInventarioDetalle2.php?idInventario=<?= $idInventario?>"><img src="<?=IMAGENES_DIR ?>xls.png" width="45px" height="45px" border="0" /></a></td>
	  </tr>
    <tr>
	     <th width="90%" colspan="8" style="text-align: center">INFORMACION SISTEMA LOGISTICA</th>
         <th width="10%" style="text-align: center" colspan="3">INVENTARIO</th>
	  </tr>

      <tr>
	     <th width="5%" style="text-align: center">CODIGO</th>
		 <th width="20%" style="text-align: center">DETALLE DEL INSUMO</th>
		 <th width="10%" style="text-align: center">VALOR $</th>
		 <th width="10%" style="text-align: center">TOTAL STOCK EN BODEGA</th>
		 <th width="10%" style="text-align: center">U.M.</th>
		 <th width="10%" style="text-align: center">VALORIZACION DE STOCK</th>
		 <th width="10%" style="text-align: center">TIPO</th>
		 <th width="10%" style="text-align: center">FECHA ULTIMO MOVIMIENTO</th>         
         <th width="5%" style="text-align: center">CANTIDAD EN BODEGA</th>
         <th width="5%" style="text-align: center">DIFERENCIA</th>
         <th width="5%" style="text-align: center"></th>
	  </tr>
<?


foreach ($results as $result){							
							
						
							//$saldoMonetario = $result['movimientobodegadetalle_punitario'] * $result['stock'];
							
							$sql = "INSERT INTO inventariotemp (recurso_codigo, inventariotemp_cantidad, usuario_codigo) 
									VALUES (".$result['recurso_codigo'].", '".$result['inventariodetalle_punitario']."', '$nombreUsuario')";
							$base8->Execute($sql);
							
							 $sumaValorizado=$sumaValorizado+$result['inventariodetalle_total'];
 
							 ?>
							  <tr>
								 <td style="text-align: center"><?=$result['recurso_codigo']?> <input type="hidden" id="proyecto" value="<?=$idProyecto?>" /></td>
								 <td style="text-align: left"><?=$result['recurso_nombre']?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_punitario'],0,",",".")?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_cantidad'],2,",",".")?></td>
								 <td style="text-align: center"><?=$result['umedida_corto']?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_total'],0,",",".")?></td>
								 <td style="text-align: center"><?=$result['tipomovimiento_codigo']?></td>
								 <td style="text-align: center"><?=$result['inventariodetalle_fechaumov']?></td>                                 
                                 <td style="text-align: right"><?=number_format($result['inventariotemp_cantidad'],2,",",".")?></td>
                                 <td style="text-align: right"><?=number_format($result['diferencia'],2,",",".")?></td>
                                 <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(88,<?=$result['recurso_codigo']?>,<?=$idInventario?>)"><i class="icon-edit icon-white"></i> Regularizar</button>  </td>
							  </tr> 
							 <?
}
?>
								<tr>
								 <td ></td>
								 <td ></td>
								 <td ></td>
								 <td style="text-align: center">TOTAL</td>
								 <td ></td>
								 <td style="text-align: right"><?=number_format($sumaValorizado,0,",",".")?></td>
								 <td ></td>
								 <td ></td>
                                 <td style="text-align: center" ></td>
                                 <td ></td>
                                 <td ></td>
							  </tr>
                               <tr >								 
                                 <td style="text-align: center" colspan="11">Total de Registros Encontrados: <?=$cuenta_registros?></td>
							  </tr>

                              <tr>								 
                                 <td style="text-align: center" colspan="11"><button class="btn btn-primary" id="buscar" type="button" onclick="ventanaDialegs7(<?=$idInventario?>,'<?=$nombreUsuario?>')"><i class="icon-ok icon-white"></i> Finalizar</button>  </td>
							  </tr>
                              </table>
<?
}
?>