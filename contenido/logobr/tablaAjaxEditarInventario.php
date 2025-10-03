<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
$idInventario=$_REQUEST['idInventario'];
$idProyecto=$_COOKIE['Obra'];

session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

//$sql="DELETE FROM inventariotemp WHERE usuario_codigo = '$nombreUsuario'";
//$base8->Execute($sql);

//$sql="DELETE FROM inventariotempregularizacion WHERE usuario_codigo = '$nombreUsuario'";
//$base8->Execute($sql);


      $sql="SELECT 
			  `inventariodetalle`.inventariodetalle_codigo,
			  `inventariodetalle`.inventario_codigo,
			  `inventariodetalle`.recurso_codigo,
			  `inventariodetalle`.inventariodetalle_punitario,
			  `inventariodetalle`.inventariodetalle_cantidad,
			  `inventariodetalle`.inventariodetalle_total,
			  `inventariodetalle`.tipomovimiento_codigo,
			  `inventariodetalle`.umedida_corto,
			  `inventariodetalle`.recurso_nombre,
			 DATE_FORMAT(`inventariodetalle`.inventariodetalle_fechaumov, '%d-%m-%Y') AS inventariodetalle_fechaumov
			FROM
			  `inventario`
			   INNER JOIN `inventariodetalle` ON (`inventario`.inventario_codigo =
			  `inventariodetalle`.inventario_codigo) AND (`inventario`.`proyecto_codigo`=`inventariodetalle`.`proyecto_codigo`)
			WHERE
			  `inventario`.inventario_codigo = $idInventario AND 
			   inventario.usuario_codigo = '$nombreUsuario' AND
			   inventario.proyecto_codigo = $idProyecto AND
			  (inventario.inventario_estado = 1 OR
			  inventario.inventario_estado = 4 OR
			  inventario.inventario_estado = 6 OR
			  inventario.inventario_estado = 8 OR
			  inventario.inventario_estado = 10 OR
			  inventario.inventario_estado = 12)
			ORDER BY
			  `inventariodetalle`.recurso_nombre ";
$resultado= $base8->Execute($sql);
$cuenta_registros=$resultado->RecordCount();
$results=$base8->GetArray($sql);


?>
    <br><br>
	<table class="table table-bordered table-striped">
    
      <tr>
	     <th width="90%" colspan="8" style="text-align: center">INFORMACION SISTEMA LOGISTICA</th>
         <th width="10%" style="text-align: center">INVENTARIO</th>
	  </tr>

      <tr>
	     <th width="5%" style="text-align: center">CODIGO</th>
		 <th width="30%" style="text-align: center">DETALLE DEL INSUMO</th>
		 <th width="10%" style="text-align: center">VALOR $</th>
		 <th width="10%" style="text-align: center">TOTAL STOCK EN BODEGA</th>
		 <th width="10%" style="text-align: center">U.M.</th>
		 <th width="10%" style="text-align: center">VALORIZACION DE STOCK</th>
		 <th width="10%" style="text-align: center">TIPO</th>
		 <th width="10%" style="text-align: center">FECHA ULTIMO MOVIMIENTO</th>         
         <th width="5%" style="text-align: center">CANTIDAD EN BODEGA</th>
	  </tr>
<?


foreach ($results as $result){							
							
						
							//$saldoMonetario = $result['movimientobodegadetalle_punitario'] * $result['stock'];
							
							$sql = "INSERT INTO inventariotemp (recurso_codigo, inventariotemp_cantidad, usuario_codigo) 
									VALUES (".$result['recurso_codigo'].", '".$result['inventariodetalle_cantidad']."', '$nombreUsuario')";
							$base8->Execute($sql);
							
							 $sumaValorizado=$sumaValorizado+$result['inventariodetalle_total'];
							 
							 
							 ?>
							  <tr>
								 <td style="text-align: center" ><?=$result['recurso_codigo']?> <input type="hidden" id="proyecto" value="<?=$idProyecto?>" /></td>
								 <td style="text-align: left"><?=$result['recurso_nombre']?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_punitario'],0,",",".")?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_cantidad'],2,",",".")?></td>
								 <td style="text-align: center"><?=$result['umedida_corto']?></td>
								 <td style="text-align: right"><?=number_format($result['inventariodetalle_total'],0,",",".")?></td>
								 <td style="text-align: center"><?=$result['tipomovimiento_codigo']?></td>
								 <td style="text-align: center"><?=$result['inventariodetalle_fechaumov']?></td>
                                 
                                 <td style="text-align: center">
                                  <?php
                                     if($result['inventariodetalle_cantidad']>0)
                                     {?>
                                        <input type="text" class="input-small" id="cantidad" onchange="llenarTemporalCantidadInventario(<?=$result['recurso_codigo']?>,this.value,'<?=$nombreUsuario?>')"  />
                                  <?php   
                                     }
                                  ?>
                                 </td>
                                 
							  </tr>
							 
							 <?				 

}

?>

								<tr >
								 <td ></td>
								 <td ></td>
								 <td ></td>
								 <td style="text-align: center">TOTAL</td>
								 <td ></td>
								 <td style="text-align: right"><?=number_format($sumaValorizado,0,",",".")?></td>
								 <td ></td>
								 <td ></td>
                                 <td style="text-align: center"></td>
							  </tr>
                                <tr >								 
                                 <td style="text-align: center" colspan="11">Total de Registros Encontrados: <?=$cuenta_registros?></td>
							  </tr>
                              <tr >								 
                                 <td style="text-align: center" colspan="9"><? if($cuenta_registros > 0) { ?><button class="btn btn-primary" type="button" onclick="refrescarTablaEditarInventario2(<?=$idInventario?>)"><i class="icon-hand-right icon-white"></i> Siguiente</button><? } ?></td>
							  </tr>
<?

	
}

?>