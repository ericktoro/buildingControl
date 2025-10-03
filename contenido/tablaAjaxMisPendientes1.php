<?PHP
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
     }
     $fecha=date('Y-m-d');
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);
	 
	 
	$sql="SELECT 
			  ".$prefijo."`remuneracion`.`empresa`.empresa_gerente
			FROM
			  ".$prefijo."`GESPRO`.`proyecto`
			  INNER JOIN ".$prefijo."`remuneracion`.`empresa` ON (".$prefijo."`GESPRO`.`proyecto`.empresa_codigo = ".$prefijo."`remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  ".$prefijo."`GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	 $gerenteConstr=$base->GetOne($sql); 	 
	 
	 $x=0;
     
	 //////////////////////////////////// VISAR SOLICITUD MATERIAL /////////////////////////////////////

	$sql="SELECT proyecto_profesional FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$profesional=$base6->GetOne($sql);
	
	$sql="SELECT proyecto_supervisor  FROM proyecto WHERE proyecto_supervisor = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$supervisor=$base6->GetOne($sql);
	
	$sql="SELECT s.*, date_format(s.solicitudmaterial_fechaingreso,'%d-%m-%Y') AS solicitudmaterial_fechaingreso, p.partida_nombre 
		  FROM ".$prefijo."LOGOBR.solicitudmaterial AS s 
		  JOIN ".$prefijo."LOGPRE.presupuestopartida AS pp ON s.partida_id = pp.presupuestopartida_id 
		  JOIN ".$prefijo."LOGPRE.partida AS p ON pp.partida_id = p.partida_codigo 
		  WHERE s.obra_id = '$idProyecto'";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
    //if($cuenta_registros > 0){
	$solicMaterial = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     
		  <p>Solicitudes de Materiales</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">N Solicitud</th>
	        	<th style="text-align: center">Fecha Solicitud</th>
				<th style="text-align: center">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {	
     $sql=" SELECT 
			  MAX(tipovisacion_id) AS tipovisacion_id,
			  solicitudmaterialvisacion.solicitudmaterialvisacion_fecha AS solicitudmaterialvisacion_fecha2,
			  DATEDIFF('$fecha',solicitudmaterialvisacion.solicitudmaterialvisacion_fecha) AS diferencia
			FROM
			  solicitudmaterialvisacion
			WHERE
			  solicitudmaterialvisacion.solicitudmaterial_id = '".$result['solicitudmaterial_id']."'";
	 $estado= $base8->GetRow($sql);
	// print $sql;
	 list($pro1,$pro2,$pro3) = explode(";",$profesional);
	 list($sup1,$sup2,$sup3) = explode(";",$supervisor);
	 
	if((($pro1 == $nombreUsuario || $pro2 == $nombreUsuario || $pro3 == $nombreUsuario) && $estado['tipovisacion_id'] == 1) || 
	(($sup1 == $nombreUsuario || $sup2 == $nombreUsuario || $sup3 == $nombreUsuario) && $estado['tipovisacion_id'] == 2)){				
	
	$solicMaterial++;
	
	?><tr>
	        <td><?=$result['solicitudmaterial_id']?></td>
	        <td><?=$result['solicitudmaterial_fechaingreso']?></td>
			<td><?=$estado['diferencia']?></td>
	  </tr><?
 
	}
	}
    ?><tr height="25px">
	        <th colspan="2" style="text-align: center">Cantidad de Solicitudes: <?=$solicMaterial?></th>
			<th ><? if($solicMaterial > 0){ ?><a href="?go=visarSolicitudObra" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  
	 
<?	 
	 
	 
	 
	 
}


?>	 
