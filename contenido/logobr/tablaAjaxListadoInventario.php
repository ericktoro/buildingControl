<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	$fechaHasta=$_REQUEST['start_date'];
	$idProyecto=$_COOKIE['Obra'];
	$opcion=$_REQUEST['opcion'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	if($opcion == 1)
	{
		
	    $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
        $codigo_perfil=$base->GetOne($sql);
		
		
	
	$sql=" SELECT 
			  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  MAX(".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
			  MAX(DATE_FORMAT(".$prefijo."LOGOBR.movimientobodega.movimientobodega_fecha, '%d-%m-%Y')) AS movimientobodega_fecha,
			  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
			  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, 					 	 	 		 	 	 	 		  movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  
			  (".$prefijo."LOGABA.recursoumedida.recursoumedida_factor * ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario *      	 	 	    	 	 	 	 	   	 		 (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, 				 	 						 			movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
			FROM
			  ".$prefijo."LOGOBR.movimientobodegadetalle
			  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  AND (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
			WHERE
			  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
			  `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_fecha <= '".$fechaHasta."'  
			GROUP BY `".$prefijo."LOGABA`.`recurso`.recurso_id
			ORDER BY `".$prefijo."LOGABA`.`recurso`.recurso_nombre ";
	$results=$base8->GetArray($sql);


?>
    <br><br>
	<table class="table table-bordered table-striped">
    <? if($codigo_perfil == 10 || $codigo_perfil == 190 || $codigo_perfil == 210) 
	{ ?>
	  <tr>
	     <td width="100%" colspan="8" style="text-align: right"><button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaListarInventario(2)"><i class="icon-ok icon-white"></i> Controlar Inventario</button>
	     </td>
 <? } ?>
	  </tr>
      <tr>
	     <th width="10%" style="text-align: center">CODIGO</th>
		 <th width="30%" style="text-align: center">DETALLE DEL INSUMO</th>
		 <th width="10%" style="text-align: center">VALOR $</th>
		 <th width="10%" style="text-align: center">TOTAL STOCK EN BODEGA</th>
		 <th width="10%" style="text-align: center">U.M.</th>
		 <th width="10%" style="text-align: center">VALORIZACION DE STOCK</th>
		 <th width="10%" style="text-align: center">TIPO</th>
		 <th width="10%" style="text-align: center">FECHA ULTIMO MOVIMIENTO</th>
	  </tr>
<?
$z=0;
foreach ($results as $result){							
							//$saldoMonetario = $result['movimientobodegadetalle_punitario'] * $result['stock'];
							 $sumaValorizado=$sumaValorizado+$result['precio'];
							 ?>
							  <tr>
								 <td style="text-align: center" ><?=$result['recurso_id']?></td>
								 <td style="text-align: left"><?=$result['recurso_nombre']?></td>
								 <td style="text-align: right"><?=number_format($result['preciounitario'],0,",",".")?></td>
								 <td style="text-align: right"><?=number_format($result['stock'],2,",",".")?></td>
								 <td style="text-align: center"><?=$result['umedida_corto']?></td>
								 <td style="text-align: right"><?=number_format($result['precio'],0,",",".")?></td>
								 <td style="text-align: center"><?=$result['tipomovimiento_id']?></td>
								 <td style="text-align: center"><?=$result['movimientobodega_fecha']?></td>
							  </tr>
							 
							 <?				 

$z++;
}
?>
								<tr height="20px">
								 <td ></td>
								 <td ></td>
								 <td ></td>
								 <td style="text-align: center">TOTAL</td>
								 <td ></td>
								 <td style="text-align: right"><?=number_format($sumaValorizado,0,",",".")?></td>
								 <td ></td>
								 <td ></td>
							  </tr>
                              <tr>
                              	<td colspan="8" style="text-align: center">Registros Encontrados : <?=$z?></td>
                              </tr>
<?
}

//////////////////////////////////////////////////////////////// GUARDAR CONTROL DE INVENTARIO /////////////////////////////////////////



if($opcion == 2)
{	
			$sql="SELECT 
				  inventario.inventario_codigo,
				  DATE_FORMAT(inventario.inventario_fecha, '%d-%m-%Y') AS inventario_fecha,
				  inventario.inventario_estado,
				  inventario.usuario_codigo
				  FROM
				  inventario
				  WHERE
				  inventario.proyecto_codigo = $idProyecto";
			$results=$base8->GetArray($sql);
			$y=0;
			foreach($results as $result)
			{
				if(($result['inventario_estado'] != 11))//si tiene inventario asociado el proyecto
				{	
					
					$mensaje="<br><br><br>Imposible Generar un Nuevo Control de Inventario,
							  Ya existe un folio anterior sin Finalizar en este Proyecto. <br> 
							  FOLIO N:".$result['inventario_codigo']." ";
					$y++;
				}		
			}

     //print 'Cantidad por proyecto '.$y;
	
	
	
	
	//si no hay un inventario asociado a la obra 
	if($y == 0)
	{
	
			$sql="SELECT 
				  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
				  ".$prefijo."LOGABA.recurso.recurso_nombre,
				  MAX(".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
				  MAX(".$prefijo."LOGOBR.movimientobodega.movimientobodega_fecha) AS movimientobodega_fecha,
				  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
				  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1,movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
				  ".$prefijo."LOGABA.umedida.umedida_corto,
				  (".$prefijo."LOGABA.recursoumedida.recursoumedida_factor * ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1,movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
				  FROM
				  ".$prefijo."LOGOBR.movimientobodegadetalle
				  INNER JOIN ".$prefijo."LOGOBR.movimientobodega ON (".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodega_id = ".$prefijo."LOGOBR.movimientobodega.movimientobodega_id)
				  INNER JOIN ".$prefijo."LOGABA.recurso ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
				  INNER JOIN tipomovimiento ON (".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
				  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_idbase = ".$prefijo."LOGABA.umedida.umedida_id)
				  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
				  AND (".$prefijo."LOGOBR.movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
				  WHERE
				  `".$prefijo."LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
				  `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_fecha <= '".$fechaHasta."'  
				  GROUP BY `".$prefijo."LOGABA`.`recurso`.recurso_id 
				  ORDER BY `".$prefijo."LOGABA`.`recurso`.recurso_nombre ";
			$results=$base8->GetArray($sql);
	
			$sql="  SELECT 
					MAX(inventario.inventario_codigoproyecto) + 1 AS inventario_codigoproyecto			  
					FROM
					inventario
					WHERE
					inventario.proyecto_codigo = $idProyecto
					GROUP BY
					inventario.inventario_codigoproyecto";
			$idFolio=$base8->GetOne($sql);
    		if($idFolio == ''){ $idFolio = 1; }
	
	
			$sql = "INSERT INTO inventario(inventario_fecha, usuario_codigo, inventario_estado, proyecto_codigo, inventario_codigoproyecto) 
					VALUES ('".date("Y-m-d")."', '$nombreUsuario', 1, '$idProyecto', $idFolio)";
			$base8->Execute($sql);
			//print $sql;

			$sql="SELECT MAX(inventario_codigo) FROM inventario";
			$idInventario=$base8->GetOne($sql);
	
			 $sql = "INSERT INTO inventariovisacion (inventario_codigo, inventario_estado, inventariovisacion_fecha, usuario_codigo, proyecto_codigo) 
					 VALUES ($idInventario, 1, '".date("Y-m-d")."', '$nombreUsuario','$idProyecto')";
			$base8->Execute($sql);
	
			foreach($results as $result)
			{
				
				
				   $sql="INSERT INTO inventariodetalle 
				   (inventario_codigo, recurso_codigo, inventariodetalle_punitario, inventariodetalle_cantidad, inventariodetalle_total, 
				   tipomovimiento_codigo, umedida_corto, recurso_nombre, inventariodetalle_fechaumov, proyecto_codigo)
				   VALUES 
				   ($idInventario, '".$result['recurso_id']."', '".$result['preciounitario']."', '".$result['stock']."', '".$result['precio']."', '".$result['tipomovimiento_id']."', 
				   '".$result['umedida_corto']."', '".$result['recurso_nombre']."', '".$result['movimientobodega_fecha']."','$idProyecto')";
					$base8->Execute($sql);
				
				
			}
			$mensaje='  <center><br><br><br><br>
						<div class="alert alert-info">
						    Control de Inventario Realizado !!, FOLIO N '.$idInventario.'
						</div>';
	}  
	?>
    
    <center><?=$mensaje?>
    
    
    <?
	
	
}
	
	
}

?>