<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;

	 $sql=" SELECT 
			  personal.personal_codigo,
			  personal.personal_rut,
			  personal.personal_dv,
			  personal.personal_nombres,
			  personal.personal_apaterno,
			  personal.personal_amaterno,
			  personal.personal_fnacimiento,
			  personal.personal_direccion,
			  personal.comuna_codigo,
			  personal.nacionalidad_codigo,
			  nacionalidad.nacionalidad_nombre
			FROM
			  nacionalidad
			  INNER JOIN personal ON (nacionalidad.nacionalidad_codigo = personal.nacionalidad_codigo)
			WHERE
			  personal.personal_apaterno LIKE '%$var2temp%' OR 
			  personal.personal_nombres LIKE '%$var2temp%'
			ORDER BY
			  personal.personal_apaterno,
			  personal.personal_nombres";

	 $resultado= $base3->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();

	 $results= $base3->GetArray($sql);

?>


<table class="table table-bordered table-striped">
	<tr>
	  		<th width="20%"  style="text-align: center">Nombres / Apellidos</th>
	  		<th width="10%" style="text-align: center">Rut</th>
			<th width="10%" style="text-align: center">Fecha Nacimiento</th>

			<th width="20%" style="text-align: center">Ingresos / Salidas</th>

	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {
     $conten='';	
		
       $sql="SELECT 
			  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
			  ingresosalida_fingreso,
			  ingresosalida_fegreso,
			  DATE_FORMAT(ingresosalida_fingreso, '%d-%m-%Y') AS ingresosalida_fingreso2,
			  DATE_FORMAT(ingresosalida_fegreso, '%d-%m-%Y') AS ingresosalida_fegreso2,
			  ingresosalida.ingresosalida_codigo
			FROM
			  ".$prefijo."GESPRO.proyecto
			  INNER JOIN ingresosalida ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = ingresosalida.proyecto_codigo)
			WHERE
			  ingresosalida.personal_codigo = ".$result['personal_codigo']."
			ORDER BY
			  ingresosalida.ingresosalida_codigo"; 	
	   $resultadox= $base3->Execute($sql);
	   $cuenta_registrosx=$resultadox->RecordCount();
	   $resultsx= $base3->GetArray($sql);
	   
	   foreach($resultsx as $resultx){
	   		
	   	   $conten.= $resultx['proyecto_nombre'].' - '.$resultx['ingresosalida_fingreso2'].' - '.$resultx['ingresosalida_fegreso2'].' <button class="btn btn-primary" type="button" onclick="mantenerPersonal2('.$result['personal_codigo'].','.$pagina.',1,'.$resultx['ingresosalida_codigo'].')"><i class="icon-edit icon-white"></i></button><br>';
	   }	
	   
			
?>
  <tr >
       <td style="text-align: left"><?=$result['personal_nombres']; ?> <?=$result['personal_apaterno']; ?> <?=$result['personal_amaterno']; ?></td>
	   <td style="text-align: center"><?=$result['personal_rut']; ?> - <?=$result['personal_dv']; ?> </td>
	   <td style="text-align: center"><?=$result['personal_fnacimiento']; ?></td>	   
	   <td style="text-align: left"><?=$conten?>  </td>
   </tr>
<?	
     }
	
?>
<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	



<?

?>
