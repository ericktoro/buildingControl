<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     $idProyecto=$_COOKIE['Obra'];
	 $var2temp=$_REQUEST['var2temp'];
     
     //paginar
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  
		
	$sql = "SELECT
			".$prefijo."GESPRO.proyecto.empresa_codigo
			FROM
			".$prefijo."GESPRO.proyecto
			WHERE
			".$prefijo."GESPRO.proyecto.proyecto_codigo = $idProyecto";
	$empresaCodigo= $base3->GetOne($sql);
		
     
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
			  personal.personal_nombres LIKE '%$var2temp%' OR
			  personal.personal_rut LIKE '%$var2temp%'
			ORDER BY
			  personal.personal_apaterno,
			  personal.personal_nombres";

	 $resultado= $base3->Execute($sql);
	// $cuenta_registros=$resultado->RecordCount();
	// $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	// $results= $base3->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
       $results= $base3->GetArray($sql);
?>

<p>Detalle</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr>
			<td width="100%" align="right"><a href="contenido/logobr/exportaciones/excelMantenedorPersonal.php"><img src="imagenes/xls.png" width="50px" height="50px" border="0" /></a></td>
	</tr>
	 <tr>
			<td width="100%" align="left"><button class="btn btn-primary" type="button" onclick="mantenerPersonal(0,<?= $pagina; ?>,0)"><i class="icon-plus icon-white"></i></button></td>
	</tr>
</table>
<table class="table table-bordered table-striped">
	<tr>
	  		<th width="20%"  style="text-align: center">Nombres / Apellidos</th>
	  		<th width="10%" style="text-align: center">Rut</th>
			<th width="10%" style="text-align: center">Fecha Nacimiento</th>
			<th width="7%"  style="text-align: center">Nuevo Ingreso</th>
			<th width="20%" style="text-align: center">Ingresos / Salidas</th>
			<th width="7%" style="text-align: center">Editar</th>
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
			  ingresosalida.ingresosalida_codigo,
			  ".$prefijo."GESPRO.proyecto.empresa_codigo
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
	  
	       $empresa = $resultx['empresa_codigo'];
	   }	
	   
		if($empresa == $empresaCodigo || $cuenta_registrosx == 0 ){	
?>
  <tr >
       <td style="text-align: left"><?=$result['personal_nombres']; ?> <?=$result['personal_apaterno']; ?> <?=$result['personal_amaterno']; ?></td>
	   <td style="text-align: center"><?=$result['personal_rut']; ?> - <?=$result['personal_dv']; ?> </td>
	   <td style="text-align: center"><?=$result['personal_fnacimiento']; ?></td>	   
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="mantenerPersonal2(<?= $result['personal_codigo']; ?>,<?= $pagina; ?>,0,0)"><i class="icon-plus icon-white"></i></button></td>
	   <td style="text-align: left"><?=$conten?>  </td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="mantenerPersonal(<?= $result['personal_codigo']; ?>,<?= $pagina; ?>,1)"><i class="icon-edit icon-white"></i></button></td>
   </tr>
<?	
     
     }



     if($result['personal_rut'] == $var2temp ){	
?>
  <tr >
       <td style="text-align: left"><?=$result['personal_nombres']; ?> <?=$result['personal_apaterno']; ?> <?=$result['personal_amaterno']; ?></td>
	   <td style="text-align: center"><?=$result['personal_rut']; ?> - <?=$result['personal_dv']; ?> </td>
	   <td style="text-align: center"><?=$result['personal_fnacimiento']; ?></td>	   
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="mantenerPersonal2(<?= $result['personal_codigo']; ?>,<?= $pagina; ?>,0,0)"><i class="icon-plus icon-white"></i></button></td>
	   <td style="text-align: left"><?=$conten?>  </td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="mantenerPersonal(<?= $result['personal_codigo']; ?>,<?= $pagina; ?>,1)"><i class="icon-edit icon-white"></i></button></td>
   </tr>
<?	
     
     }


     }
?>
<tr><td colspan="6" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<? //include_once('paginacionTablaAjaxMantenedorPersonal.php');
 ?>


<?
}
?>
