<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print 'ddd'.$nombreUsuario;
	/*
	$sql="SELECT altabaja.cargos_codigo FROM altabaja, personal 
		  WHERE personal.personal_usuariosistema = '".$_SESSION["datos_user"]["personal_usuariosistema"]."' 
		  and personal.personal_codigo = altabaja.personal_codigo 
		  and altabaja.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') 
		  and altabaja.personal_egreso>=DATE_FORMAT(NOW(),'%Y-%m-%d')";
	$idCargo=$base3->GetOne($sql);  
	*/
	
	$sql="SELECT proyecto_profesional FROM proyecto WHERE  proyecto_codigo = '$idProyecto'";
	$profesional=$base6->GetOne($sql);
	//print $sql;
	$sql="SELECT proyecto_supervisor  FROM proyecto WHERE  proyecto_codigo = '$idProyecto'";
	$supervisor=$base6->GetOne($sql);
	//print $supervisor;
	//print $idCargo;
	/*
	$sql="SELECT s.*, date_format(s.solicitudmaterial_fechaingreso,'%d-%m-%Y %H:%i:%s') AS solicitudmaterial_fechaingreso, p.partida_nombre 
		  FROM LOGOBR.solicitudmaterial AS s 
		  JOIN LOGPRE.presupuestopartida AS pp ON s.partida_id = pp.presupuestopartida_id 
		  JOIN LOGPRE.partida AS p ON pp.partida_id = p.partida_codigo 
		  WHERE s.obra_id = '$idProyecto'";
	*/
	$sql=" SELECT 
			  s.*,
			  date_format(s.solicitudmaterial_fechaingreso, '%d-%m-%Y %H:%i:%s') AS solicitudmaterial_fechaingreso,
			  p.partida_nombre,
			  MAX(`solicitudmaterialvisacion`.tipovisacion_id) AS estado
			FROM
			  ".$prefijo."LOGOBR.solicitudmaterial s
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida pp ON (s.partida_id = pp.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida p ON (pp.partida_id = p.partida_codigo)
			  INNER JOIN `solicitudmaterialvisacion` ON (s.solicitudmaterial_id = `solicitudmaterialvisacion`.solicitudmaterial_id)
			WHERE
			  s.obra_id = $idProyecto
			
			GROUP BY s.solicitudmaterial_id
			HAVING estado < 3
			ORDER BY
			  s.solicitudmaterial_id";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
	 //print $sql;
//usuario_id
?>
  <table class="table table-bordered table-striped">
    <tr height="20">
	  		<th width="10%" style="text-align: center">Nro. Solicitud</th>
            <th width="25%" style="text-align: center">Partida</th>
			<th width="11%" style="text-align: center">Fecha Solicitud</th>
            <th width="5%" style="text-align: center">Solicitado Por</th>
			<th width="13%"></th>
			<!--<th width="13%"></th>
			<th width="13%"></th>-->
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results as $result) 
     {	

	 
	 list($pro1,$pro2,$pro3) = explode(";",$profesional);
	 list($sup1,$sup2,$sup3) = explode(";",$supervisor);

	if((($pro1 == $nombreUsuario || $pro2 == $nombreUsuario || $pro3 == $nombreUsuario) && $result['estado'] == 1) || 
	(($sup1 == $nombreUsuario || $sup2 == $nombreUsuario || $sup3 == $nombreUsuario) && $result['estado'] == 2)){

	
	?>
	<tr height="20">
	           <td style="text-align: center"><?=$result['solicitudmaterial_id'];?></td>
	           <td style="text-align: left"><?=$result['partida_nombre'];?></td>
			   <td style="text-align: center"><?=$result['solicitudmaterial_fechaingreso'];?></td>
               <td style="text-align: left"><?=$result['usuario_id'];?></td>
               <td style="text-align: center"><button class="btn btn-primary" type="button" name="ver2" onclick="ventana(116,<?=$result['solicitudmaterial_id'];?>,<?=$result['estado']?>,'<?=$_SESSION["datos_user"]["personal_usuariosistema"];?>');"><i class="icon-list-alt icon-white"></i> Visar</button></td>
               <!--
			   <td style="text-align: center"><button class="btn btn-primary" type="button" name="ver2" onclick="ventana(49,<?=$result['solicitudmaterial_id'];?>);"><i class="icon-list-alt icon-white"></i> Observacion</button></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" name="ver" onclick="ventana(16,<?=$result['solicitudmaterial_id'];?>);"><i class="icon-search icon-white"></i> Ver/Editar</button></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" name="modificar" onclick="ventana(18,<?=$result['solicitudmaterial_id'];?>,<?=$result['estado']?>,'<?=$_SESSION["datos_user"]["personal_usuariosistema"];?>');"><i class="icon-ok icon-white"></i> Visar</button></td>-->
	</tr>
				  
	<?php 			  
	$x++;
	
	}
	}
	
?>

<tr><td colspan="7" align="center" class="total" height="20">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
