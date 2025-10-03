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
	 
	 
	////////////////////////////////////////////////////VISAR ESTADO DE PAGO////////////////////////////////////////////////////
     $query=" AND estadopagoF.estadopago_estado = 0 ";
     if($perfilCodigo == 120){ $query=" AND estadopagoF.estadopago_estado = 1 "; }
	 if($perfilCodigo == 60){ $query=" AND estadopagoF.estadopago_estado = 2 "; }
	 if($perfilCodigo == 50){ $query=" AND estadopagoF.estadopago_estado = 3 "; }
	 if($perfilCodigo == 150){ $query=" AND estadopagoF.estadopago_estado = 3 "; }
	 if($perfilCodigo == 200){ $query=" AND estadopagoF.estadopago_estado = 4 "; }
	 if($perfilCodigo == 80){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND estadopagoF.estadopago_estado = 6 "; }
	 if($perfilCodigo == 150 && $gerenteConstr == $nombreUsuario){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
   
$sql=" SELECT 
			  SUM(estadopagoF.estadopago_valor) AS valor,
			  SUM(estadopagoF.estadopago_porcentaje) / COUNT(estadopagoF_id) AS porcentaje,
			  estadopagoF.estadopago_transaccion,
			  DATE_FORMAT(estadopagoF.estadopago_fecha,'%d-%m-%Y') as estadopago_fecha,
			  subcontratodetalle.subcontrato_id,
			  subcontratoF.subcontrato_nombre,
			  subcontratoF.proveedor_id,
			  ".$prefijo."logistica.`proveedor`.proveedor_nombre,
			  estadopagoF.estadopago_estado
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN ".$prefijo."logistica.`proveedor` ON (subcontratoF.proveedor_id = ".$prefijo."logistica.`proveedor`.proveedor_id)
			WHERE
			   subcontratoF.proyecto_id = $idProyecto $query 
		    GROUP BY
  			  estadopagoF.estadopago_transaccion";
$results=$base8->GetArray($sql);


 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     
		  <p>Estados de Pago</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">Folio E.P.</th>
	        	<th style="text-align: center">Fecha</th>
				<th style="text-align: center">Dias en Asig.</th>
	  		</tr>
	  <?	 
	 $estadosdepago=0;
     foreach($results as $result) 
     {	

			
	
	$estadosdepago++;
	
	?><tr>
	        <td ><?=$result['estadopago_transaccion']?></td>
	        <td ><?=$result['estadopago_fecha']?></td>
			<td ><?=$estado['diferencia']?></td>
	  </tr><?
 
	}

    ?><tr>
	        <th colspan="2" style="text-align: center">Cantidad de Estados de Pago: <?=$estadosdepago?></th>
			<th ><? if($estadosdepago > 0){ ?><a href="?go=visarSubContrato" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	
	 
<?	 
	 
	 
	 
	 
}


?>	 
