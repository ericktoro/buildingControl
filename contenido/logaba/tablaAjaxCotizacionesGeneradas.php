<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_REQUEST['idProceso'];
	 }
	 
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	
	$sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
    $perfilCodigo=$base->GetOne($sql);

	$sql="SELECT c.cotizacion_id, c.cotizacion_folio, date_format(c.cotizacion_fecha,'%d-%m-%Y') AS cotizacion_fecha, p.proveedor_nombrecorto 
		  FROM ".$prefijo."LOGABA.cotizacion c
		  JOIN ".$prefijo."logistica.proveedor p ON c.proveedor_id = p.proveedor_id
		  WHERE c.procesocompra_id = '$idProceso'";
	$results=$base2->GetArray($sql);

?>
<p>Detalle</p>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="15%" style="text-align: center">Cotizacion</th>
	  		<th width="25%" style="text-align: center">Proveedor</th>
	  		<th width="15%" style="text-align: center">Fecha</th>
	  		<th width="15%" style="text-align: center"></th>
			<th width="15%" style="text-align: center"></th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 

	 foreach($results AS $result) 
     {	
			
   	?>
			
	<tr height="25">
	           <td style="text-align: center"><?=$result['cotizacion_folio'];?></td>
	           <td style="text-align: left"><?=$result['proveedor_nombrecorto'];?></td>
	           <td style="text-align: center"><?=$result['cotizacion_fecha'];?></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" id="boton" onclick="ventana(32,<?=$idProceso;?>,<?=$result['cotizacion_id'];?>,1)"><i class="icon-search icon-white"></i> Ver</button> </td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" id="boton2" onclick="ventana(32,<?=$idProceso;?>,<?=$result['cotizacion_id'];?>,2)"><i class="icon-search icon-white"></i> Modificar</button></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" id="boton3" onclick="ventana(32,<?=$idProceso;?>,<?=$result['cotizacion_id'];?>,3)"><i class="icon-search icon-white"></i> Eliminar</button></td>
	</tr>
				  
<?php 			  
	$x++;
	
	}

?>

<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
