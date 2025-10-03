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
	 
	 
	////////////////////////////////////////////////////VISAR SUBCONTRATO////////////////////////////////////////////////////	
    
	 $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 0 ";
     if($perfilCodigo == 200){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 1 "; }
	 if($perfilCodigo == 60){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 2 "; }
	 if($perfilCodigo == 50){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 3 "; }
	 if($perfilCodigo == 150){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 3 "; }
	 if($perfilCodigo == 120){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 4 "; }
	 if($perfilCodigo == 80){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 6 "; }
	 if($perfilCodigo == 150 && $gerenteConstr == $nombreUsuario){ $query=" AND ".$prefijo."LOGOBR.subcontratoF.subcontrato_estado = 5 "; }
  // print $perfilCodigo;
$sql=" SELECT 
		  ".$prefijo."LOGOBR.subcontratoF.subcontrato_id,
		  ".$prefijo."LOGOBR.subcontratoF.subcontrato_nombre,		  
		  date_format(".$prefijo."LOGOBR.subcontratoF.subcontrato_fecha,'%d-%m-%Y') AS subcontrato_fecha,
		  DATEDIFF('$fecha',".$prefijo."LOGOBR.subcontratoF.subcontrato_fecha) AS diferencia
		FROM
		  ".$prefijo."LOGOBR.subcontratoF
		WHERE
		  ".$prefijo."LOGOBR.subcontratoF.proyecto_id = $idProyecto $query";
$results=$base6->GetArray($sql);
//print $sql;

 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     
		  <p>Subcontratos</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">N Subcon.</th>
	        	<th style="text-align: center">Fecha Solicitud</th>
				<th style="text-align: center">Dias en Asig.</th>
	  		</tr>
	  <?
	 $subcontratos=0; 
     foreach($results as $result) 
     {				
	
	$subcontratos++;
	
	?>
	  <tr >
	        <td ><?=$result['subcontrato_id']?></td>
	        <td ><?=$result['subcontrato_fecha']?></td>
			<td ><?=$estado['diferencia']?></td>
	  </tr>
	<?
 
	}

    ?><tr height="25px">
	        <th colspan="2" style="text-align: center">Cantidad de Subcontratos: <?=$subcontratos?></th>
			<th ><? if($subcontratos > 0){ ?><a href="?go=visarSubContrato" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  
	 
<?	 
	 
	 
	 
	 
}


?>	 
