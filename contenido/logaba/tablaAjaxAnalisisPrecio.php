<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	$perfilCodigo=$base->GetOne($sql);
	
	//print $sql;
	//if($cargoPersonal == 81 || $cargoPersonal == 194){  //gerente construccion = 81
	if($perfilCodigo == 80 || $perfilCodigo == 150 || $perfilCodigo == 81 || $perfilCodigo == 10 )
	{  
		//gerente construccion = 81	
		$visa = 10;
		$query=" estado = 10 OR estado = ";
	}
	
	$sql="SELECT proyecto_jefeabastecimiento FROM proyecto WHERE proyecto_codigo = '$idProyecto' and proyecto_jefeabastecimiento='$nombreUsuario'";
	$jefe_abastecimiento = $base6->GetOne($sql);
	
	
	
	//if($cargoPersonal == 172) { //encargado abastecimiento = 131 / 172
	if(($perfilCodigo == 70 || $perfilCodigo == 140 || $perfilCodigo == 10) && $nombreUsuario==$jefe_abastecimiento)
	{
		$visa = 9; 
		$visa2 = 12;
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
<p>Detalle: <?=$proyecto;?></p>
<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="10%" style="text-align: center">Proceso Compra</th>
	  		<th width="30%" style="text-align: center">Fecha</th>
	  		<th width="15%"></th>
	  		<th width="15%"></th>
			<th width="15%"></th>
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
	   // print $visa;
	    $perfilCodigo;
	    $sql="SELECT tipovisacion_id FROM procesocompravisacion WHERE procesocompravisacion_id = ".$result['procesocompravisacion_id']."";
		$visacion=$base2->GetOne($sql);
		//print $visacion;
		if($visacion == 9 || $visacion == 10){
		
		$sql="SELECT COUNT(".$prefijo."LOGABA.ordencompra.procesocompra_id) FROM ordencompra WHERE ordencompra.procesocompra_id = '".$result['procesocompra_id']."'";
		$existeOC=$base2->GetOne($sql);
		//print '<br>'.$sql;
		if($existeOC == 0){
		
		$sql="SELECT COUNT(cotizacion_id) FROM cotizacion WHERE procesocompra_id = '".$result['procesocompra_id']."'";
		$cantidadCotizaciones=$base2->GetOne($sql);
		
		$sql="SELECT * FROM procesocomprabotones WHERE procesocompra_id = '".$result['procesocompra_id']."' AND usuario_id = '$nombreUsuario' AND pantalla = 1 order by procesocomprabotones_id desc";
		$botones=$base2->GetRow($sql);
		//print $sql;

		if($botones['boton1'] == 1){ $boton1='<button class="btn btn-primary" type="button" id="verCotizaciones" onclick="ventana(31,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"><i class="icon-search icon-white"></i> Ver Cotizacion(es)</button>'; }
     	if($botones['boton2'] == 1){ $boton2='<button class="btn btn-primary" type="button" id="analisisPrecio" onclick="ventana(34,'.$result['procesocompra_id'].')"><i class="icon-th-list icon-white"></i> Analis. de Precio</button>'; }
     	if($botones['boton3'] == 1){ $boton3='<button class="btn btn-primary" type="button" id="boton" onclick="ventana(21,'.$result['procesocompra_id'].')"><i class="icon-search icon-white"></i> Ver</button>'; }
    // 	if($botones['boton4'] == 1){ $boton4='<button class="btn btn-primary" type="button" id="generaSolicitud" onclick="ventana(23,'.$result['procesocompra_id'].'); vaciarTempCotizacion(\''.$nombreUsuario.'\')"><i class="icon-ok icon-white"></i> Gen. Sol. Cot.</button>'; }
    	if($botones['boton5'] == 1){ $boton5='<button class="btn btn-primary" type="button" id="ingresarCotizacion" onclick="ventana(28,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"><i class="icon-plus icon-white"></i> Ing. Cotizacion</button>';  }
     	if($botones['boton6'] == 1){ $boton6='<button class="btn btn-primary" type="button" id="ordenCompra" onclick="ventana(31,'.$result['procesocompra_id'].'); vaciarTempIngCotizacion(\''.$nombreUsuario.'\')"><i class="icon-thumbs-up icon-white"></i> Gen. Orden Compra</button>'; }
		
		
     	if($botones['boton1'] == 0){ $boton1=''; }
     	if($botones['boton2'] == 0){ $boton2=''; }
     	if($botones['boton3'] == 0){ $boton3=''; }
     	if($botones['boton4'] == 0){ $boton4=''; }
    	if($botones['boton5'] == 0){ $boton5=''; }
     	if($botones['boton6'] == 0){ $boton6=''; }
	
     						   
     	?>
			
	<tr height="20">
	           <td style="text-align: center"><?=$result['procesocompra_id'];?></td>
	           <td style="text-align: center"><?=$result['procesocompra_fecha'];?>  -   (<?=$cantidadCotizaciones;?>) <?=$boton1;?> </td>
			   <td style="text-align: center"><?=$boton2;?></td>
			   <td style="text-align: center"><?=$boton3;?></td>
			   <td style="text-align: center"><?=$boton4;?></td>
			   <td style="text-align: center"><?=$boton5;?></td>
			   <td style="text-align: center"></td>
	</tr>
				  
<?php 			  
	$x++;
	
}
	}
	}
   }
?>

<tr><td colspan="7" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
