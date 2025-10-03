<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	
	$sql="	SELECT s.*,
			  date_format(s.solicitudmaterial_fechaingreso, '%d-%m-%Y %H:%i:%s') AS solicitudmaterial_fechaingreso,
			  p.partida_nombre,			
			  MAX(`solicitudmaterialvisacion`.tipovisacion_id) as tipovisacion_id
			FROM
			  ".$prefijo."LOGOBR.solicitudmaterial s
			  INNER JOIN ".$prefijo."LOGPRE.presupuestopartida pp ON (s.partida_id = pp.presupuestopartida_id)
			  INNER JOIN ".$prefijo."LOGPRE.partida p ON (pp.partida_id = p.partida_codigo)
			  INNER JOIN `solicitudmaterialvisacion` ON (s.solicitudmaterial_id = `solicitudmaterialvisacion`.solicitudmaterial_id)
			WHERE
			  s.obra_id = '$idProyecto'
			GROUP BY s.solicitudmaterial_id ";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
	
	
?>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="15%" style="text-align: center">Nro. Solicitud</th>
            <th width="30%" style="text-align: center">Partida</th>
			<th width="15%" style="text-align: center">Fecha Solicitud</th>
			<th width="15%"></th>
	</tr>
<?php 
$x=0;
foreach($results AS $result) 
     {	
     if($result['tipovisacion_id'] == 4){
		?>
		<tr height="20">
		           <td style="text-align: center"><?=$result['solicitudmaterial_id'];?></td>
		           <td style="text-align: left"><?=$result['partida_nombre'];?> </td>
				   <td style="text-align: center"><?=$result['solicitudmaterial_fechaingreso'];?> </td>
				   <td style="text-align: center"><button class="btn btn-primary" type="button" name="modificar" onclick="ventana(117,<?=$result['solicitudmaterial_id'];?>,'<?=$_SESSION["datos_user"]["personal_usuariosistema"];?>');"><i class="icon-ok icon-white"></i> Liberar</button>
				   </td>

				   <!--<td style="text-align: center"><button class="btn btn-primary" type="button" name="ver2" onclick="ventana(49,<?=$result['solicitudmaterial_id'];?>);"><i class="icon-list-alt icon-white"></i> Observacion</button></td>
				   <td style="text-align: center"><button class="btn btn-primary" type="button" name="ver" onclick="ventana(16,<?=$result['solicitudmaterial_id'];?>);"><i class="icon-search icon-white"></i> Ver/Editar</button></td>
				   <td style="text-align: center"><button class="btn btn-primary" type="button" name="modificar" onclick="liberarSolicitudMaterial(<?=$result['solicitudmaterial_id'];?>,'<?=$_SESSION["datos_user"]["personal_usuariosistema"];?>');"><i class="icon-ok icon-white"></i> Liberar</button>
				   </td>-->
		</tr>
					  
		<?php 	
		$x++;		  
     }
	}
	
?>

<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	
<?
	
}

?>