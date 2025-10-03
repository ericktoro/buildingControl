<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	

	$sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '14'";
	$perfilCodigo=$base->GetOne($sql);
	
	//print $sql;
	//if($cargoPersonal == 81 || $cargoPersonal == 194){  //gerente construccion = 81
	if($perfilCodigo == 80 || $perfilCodigo == 150 || $perfilCodigo == 81 || $perfilCodigo == 10 ){  //gerente construccion = 81	
		$visa = 10;
		$query=" estado = 10 OR estado = ";
	}
	//if($cargoPersonal == 172) { //encargado abastecimiento = 131 / 172
	if($perfilCodigo == 70 || $perfilCodigo == 140){
		$visa = 9; $visa2 = 12;
	}	 

	 $sql=" SELECT 
			  procesocompra.procesocompra_id,
			  procesocompra.procesocompra_fecha,
			  MAX(procesocompravisacion.procesocompravisacion_id) as procesocompravisacion_id
			FROM
			  procesocompra
			  INNER JOIN procesocompravisacion ON (procesocompra.procesocompra_id = procesocompravisacion.procesocompra_id)
			WHERE
			  procesocompra.proyecto_codigo = '$idProyecto'
			GROUP BY
			  procesocompra.procesocompra_id
			";
	 $results=$base2->GetArray($sql);
	//print $sql;
	
	
	
	
	//print $sql;
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
?>
<fieldset>
<legend>Detalle: <?=$proyecto;?></legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="20">
	  		<th width="10%">Proceso Compra</th>
	  		<th width="30%">Fecha</th>
	  		<th width="10%"></th>
	  		<th width="10%"></th>
			<th width="10%"></th>
			<th width="15%"></th>
			<th width="15%"></th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     if($nombreUsuario != ""){
	 foreach($results AS $result) 
     {	
	 
	    $sql="SELECT tipovisacion_id FROM procesocompravisacion WHERE procesocompravisacion_id = ".$result['procesocompravisacion_id']."";
		$visacion=$base2->GetOne($sql);
		
		if($visa == $visacion){
		
		$sql="SELECT COUNT(LOGABA.ordencompra.procesocompra_id) FROM ordencompra WHERE ordencompra.procesocompra_id = '".$result['procesocompra_id']."'";
		$existeOC=$base2->GetOne($sql);
		
		if($existeOC == 0){
		
		$sql="SELECT COUNT(cotizacion_id) FROM cotizacion WHERE procesocompra_id = '".$result['procesocompra_id']."'";
		$cantidadCotizaciones=$base2->GetOne($sql);
		
		$sql="SELECT * FROM procesocomprabotones WHERE procesocompra_id = '".$result['procesocompra_id']."' AND usuario_id = '$nombreUsuario' AND pantalla = 1 order by procesocomprabotones_id desc";
		$botones=$base2->GetRow($sql);
		//print $sql;
		if($botones['boton1'] == 1){ $boton1='<input type="button" class="boton" id="verCotizaciones" value="Ver Cotizacion(es)" onClick="ventana(31,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"/>'; }
     	if($botones['boton2'] == 1){ $boton2='<input type="button" class="boton" id="analisisPrecio" value="Analis. de Precio" onClick="ventana(34,'.$result['procesocompra_id'].')"/>'; }
     	if($botones['boton3'] == 1){ $boton3='<input type="button" class="boton" id="boton" value="Ver" onClick="ventana(21,'.$result['procesocompra_id'].')"/>'; }
     	if($botones['boton4'] == 1){ $boton4='<input type="button" class="boton" id="generaSolicitud" value="Gen. Sol. Cot." onClick="ventana(23,'.$result['procesocompra_id'].'); vaciarTempCotizacion(\''.$nombreUsuario.'\')"/>'; }
    	if($botones['boton5'] == 1){ $boton5='<input type="button" class="boton" id="ingresarCotizacion" value="Ing. Cotizacion" onClick="ventana(28,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"/>';  }
     	if($botones['boton6'] == 1){ $boton6='<input type="button" class="boton" id="ordenCompra" value="Gen. Orden Compra" onClick="ventana(31,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"/>'; }
		
     	if($botones['boton1'] == 0){ $boton1=''; }
     	if($botones['boton2'] == 0){ $boton2=''; }
     	if($botones['boton3'] == 0){ $boton3=''; }
     	if($botones['boton4'] == 0){ $boton4=''; }
    	if($botones['boton5'] == 0){ $boton5=''; }
     	if($botones['boton6'] == 0){ $boton6=''; }
	
     						   
     	?>
			
	<tr height="20">
	           <td class="total"><?=$result['procesocompra_id'];?></td>
	           <td class="total"><?=$result['procesocompra_fecha'];?>  -   (<?=$cantidadCotizaciones;?>) <?=$boton1;?> </td>
			   <td class="total" align="center"><?=$boton2;?></td>
			   <td class="total" align="center"><?=$boton3;?></td>
			   <td class="total" align="center"><?=$boton4;?></td>
			   <td class="total" align="center"><?=$boton5;?></td>
			   <td class="total" align="center"></td>
	</tr>
				  
<?php 			  
	$x++;
	
}
	}
	}
   }
?>

<tr><td colspan="8" class="total" align="center" height="20">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	
</fieldset>
<?
}
?>
