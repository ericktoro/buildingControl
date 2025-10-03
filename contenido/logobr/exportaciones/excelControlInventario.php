<?php 
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo_".date('d-m-Y H:m:i').".xls");
header("Pragma: no-cache");
header("Expires: 0");

$fechaHasta=$_GET['fecha'];
$idProyecto=$_GET['idProyecto'];


$sql="SELECT 
	  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
	  ".$prefijo."GESPRO.proyecto.proyecto_nombrecorto,
	  ".$prefijo."GESPRO.proyecto.proyecto_sigla,
	  ".$prefijo."GESPRO.proyecto.proyecto_codigo, 
	  ".$prefijo."remuneracion.empresa.empresa_nombre,
	  ".$prefijo."remuneracion.empresa.empresa_codigo
FROM
	  ".$prefijo."GESPRO.proyecto
	  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
WHERE
  ".$prefijo."GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$results=$base8->GetArray($sql);
	foreach ($results as $result){
	$proyecto_nombre=$result[proyecto_nombre];
	$empresa_nombre=$result[empresa_nombre]; 
	$empresa_codigo=$result[empresa_codigo];


}


$sql=" SELECT 
		  ".$prefijo."LOGOBR.movimientobodegadetalle.recurso_id,
		  ".$prefijo."LOGABA.recurso.recurso_nombre,
		  MAX(".$prefijo."LOGOBR.movimientobodega.tipomovimiento_id) AS tipomovimiento_id,
		  MAX(DATE_FORMAT(".$prefijo."LOGOBR.movimientobodega.movimientobodega_fecha, '%d-%m-%Y')) AS movimientobodega_fecha,
		  ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor AS preciounitario,
		  SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)) AS stock,
		  ".$prefijo."LOGABA.umedida.umedida_corto,
		  
		  (".$prefijo."LOGABA.recursoumedida.recursoumedida_factor * ".$prefijo."LOGOBR.movimientobodegadetalle.movimientobodegadetalle_punitario * (SUM(if(tipomovimiento.tipomovimiento_es = 'S', movimientobodegadetalle.movimientobodegadetalle_cantidadbase *-1, movimientobodegadetalle.movimientobodegadetalle_cantidadbase)))) AS precio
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


   <table width="100%" border="1">
      <tr>
	     <td colspan="9" align="center">CONTROL DE INVENTARIO</td>
	  </tr>
	  <tr>
		 <td width="20%">NOMBRE EMPRESA </td>
		 <td width="30%" colspan="3"><?= $empresa_nombre; ?></td>
		 <td width="20%">OBRA </td>
		 <td width="30%" colspan="4"><?= $proyecto_nombre; ?></td>
	  </tr>
	  <tr>
		 <td width="20%">CONTROL DE STOCK AL </td>
		 <td width="30%" colspan="8"><?= substr($fechaHasta,"8","2")."-".substr($fechaHasta,"5","2")."-".substr($fechaHasta,"0","4") ?></td>
	  </tr>
      <tr>
		 <td width="100%" colspan="9" align="center">INVENTARIO </td>
	  </tr>
	</table>
	<table width="100%" border="1">
	  <tr bgcolor="<?= $color1?>">
	     <td >CODIGO</td>
		 <td colspan="2">DETALLE DEL INSUMO</td>
		 <td >VALOR $</td>
		 <td >TOTAL STOCK EN BODEGA</td>
		 <td >U.M.</td>
		 <td >VALORIZACION DE STOCK</td>
		 <td >TIPO</td>
		 <td >FECHA ULTIMO MOVIMIENTO</td>
	  </tr>
<?


foreach ($results as $result){							
							
						
							//$saldoMonetario = $result['movimientobodegadetalle_punitario'] * $result['stock'];
							
							
							 $sumaValorizado=$sumaValorizado+$result['precio'];
							 
							 
							 ?>
							  <tr>
								 <td ><?=$result['recurso_id']?></td>
								 <td colspan="2"><?=$result['recurso_nombre']?></td>
								 <td ><?=number_format($result['preciounitario'],0,",",".")?></td>
								 <td ><?=number_format($result['stock'],2,",",".")?></td>
								 <td ><?=$result['umedida_corto']?></td>
								 <td ><?=number_format($result['precio'],0,",",".")?></td>
								 <td ><?=$result['tipomovimiento_id']?></td>
								 <td ><?=$result['movimientobodega_fecha']?></td>
							  </tr>
							 
							 <?				 

}

?>

								<tr>
								 <td ></td>
								 <td colspan="2"></td>
								 <td ></td>
								 <td >TOTAL</td>
								 <td ></td>
								 <td ><?=number_format($sumaValorizado,0,",",".")?></td>
								 <td ></td>
								 <td ></td>
							  </tr>
<?

?>