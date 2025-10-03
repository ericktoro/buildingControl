<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
     $idProyecto=$_COOKIE['Obra']; 
	 //if (isset($_REQUEST['fechaOperacion']))
    // {
          $fechaOperacion = date('Y-m-d');
    // }    
	//print $idCargo;
	
	 $sql="        SELECT 
					  ".$prefijo."innet.usuario.usuario_nombreapellido as nombre,
					  ".$prefijo."innet.usuario.usuario_nombre as personal_usuariosistema
					FROM
					  ".$prefijo."innet.usuario
					  INNER JOIN ".$prefijo."innet.acceso ON (".$prefijo."innet.usuario.usuario_nombre = ".$prefijo."innet.acceso.usuario_nombre)
					  INNER JOIN accesobras ON (".$prefijo."innet.usuario.usuario_nombre = accesobras.usuario_id)
					WHERE
					  ".$prefijo."innet.acceso.sistema_id = 10 AND 
					  (".$prefijo."innet.acceso.perfil_id = 10 OR 
					  ".$prefijo."innet.acceso.perfil_id = 20 OR 
					  ".$prefijo."innet.acceso.perfil_id = 70 OR 
					  ".$prefijo."innet.acceso.perfil_id = 130 OR 
					  ".$prefijo."innet.acceso.perfil_id = 140) AND 
					  accesobras.proyecto_codigo = $idProyecto
					ORDER BY
					  ".$prefijo."innet.usuario.usuario_nombreapellido
             ";
	
	$results = $base2->GetArray($sql);
	 

?>

<p>Procesos Generados</p>
<table class="table table-bordered table-striped">
	<tr height ="25">
			<th style="text-align: center">Personal Asignado</th>
			<th style="text-align: center">Procesos de Compras Asignados</th>
	</tr>
<?php 
	
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     { 
		$procesosCompra=array();
     	$sql="SELECT procesocompra_id FROM procesocompra 
     		  WHERE usuario_id = '".$result['personal_usuariosistema']."' AND procesocompra_fecha >= '$fechaOperacion'";
     	$results2 = $base2->GetArray($sql);
     	 foreach($results2 AS $result2) 
     	 {
     		array_push($procesosCompra, $result2['procesocompra_id']);
     	 }
     ?>
	<tr>
	           <td style="text-align: left"><?=$result['nombre']?></a></td>
			   <td style="text-align: left"><?= implode(' - ',$procesosCompra);?></td>
	</tr>
				  
	<?php 			  
	}
	
?>

</table>	

<?
}
?>
