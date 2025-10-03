<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
     }
     
	 $idProyecto=$_COOKIE['Obra'];
	 
	 $cantDias = diferenciaDias($start_date, $end_date);
	 $diaComenzar = fechaNumero(1,$start_date);
	 //print $diaComenzar;
	 	$TAMANO_PAGINA = 10;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	 
	 
if($idProyecto!=""){

        $sql="  SELECT 
				  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id
				FROM
				  ".$prefijo."LOGPRE.obraspresupuesto
				WHERE
				  ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
		$idPresupuesto=$base3->GetOne($sql);
			 
		$sql="  SELECT 
				 ".$prefijo."LOGPRE.obraspresupuesto.proyecto_codigo
				FROM
				  ".$prefijo."LOGPRE.obraspresupuesto
				WHERE
				  ".$prefijo."LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
		$proyectosCodigos=$base3->GetArray($sql);
				
		$x=0;
		$results = array();
		//$cuenta_registros = $cuenta_registros + $cuenta_registros;		  
		foreach($proyectosCodigos as $proyectoCodigo){
	
		$sql="SELECT CONCAT(personal.personal_apaterno,' ',personal.personal_nombre) AS nom, altabaja.personal_nif as id 
			  FROM personal JOIN altabaja ON personal.personal_codigo = altabaja.personal_codigo 
			  WHERE altabaja.personal_ingreso <= '$end_date' AND altabaja.personal_egreso >= '$start_date' AND 
			  altabaja.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." 
			  ORDER BY personal.personal_apaterno" ;
	    $resultado= $base3->Execute($sql);	
		$cuenta_registros=$resultado->RecordCount();	
		$cuenta_registros2=$cuenta_registros2+$cuenta_registros;	
		$total_paginas = ceil($cuenta_registros2 / $TAMANO_PAGINA);
	 	$resultas= $base3->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
		//print '<br>'.$sql;
		//print 'dddd'.$cuenta_registros;
						foreach($resultas as $result){
						
							if($proyectoCodigo['proyecto_codigo'] != $idProyecto){
							
							  $sql="SELECT 
									  `GESPRO`.`proyecto`.proyecto_nombre
									FROM
									  `GESPRO`.`proyecto`
									WHERE
									  `GESPRO`.`proyecto`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
							  $pertenece= $base3->GetOne($sql);
							  $pertenece = " - (".$pertenece.")";
							}
							else{ $pertenece = ""; }
						
							 $results[$x] = array();
							 $results[$x]['nom'] = $result['nom'].' '.$pertenece;
							 $results[$x]['id'] = $result['id'];
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
		
		}
        //print $sql;
$ancho = 300 + (45 * $cantDias);
	
?>
<div id="caja_scroll">
<fieldset>
<legend>Datos</legend>
<table width="<?=$ancho;?>px" border="0" cellpadding="1" cellspacing="1" align="center">

    <tr bgcolor="<?=$color1;?>" height="25">
	  		<th width="300px" align="center">Personal</th>
	  		<?php for($x=0;$x<$cantDias;$x++) {	?>
	  			<th width="45px" align="center"><?=$diaComenzar;?></th>
	  		<?php $diaComenzar++; }	?>

	</tr>
<?php 

foreach ($results as $result){
?>
  <tr height="25">
       <td class="total" align="left" valign="top"><?=$result['nom']?><?= $result['id']?></td>
	   <?php for($x=0;$x<$cantDias;$x++) {	
	   	$colorDia = $color3; $colorAM = $color3; $colorPM = $color3; $idManoObra = 0;
	   		 $sql="SELECT turno_id, manoobra_id FROM manoobra 
	   		 WHERE manoobra_fecha = '".sumarFecha(1,$start_date,$x)."' AND 
  			 personal_nif = '".$result['id']."' AND proyecto_codigo = ".$result['obra']."";
	   		 $personals=$base8->GetArray($sql);
	   		 //print $sql;
	   		 
	   		 foreach ($personals as $personal){
	   		 	
	   		 	if($personal['turno_id'] == 3){ $colorDia = $color4; $idManoObra3 = $personal['manoobra_id']; } //DIA
	   		 	if($personal['turno_id'] == 1){ $colorAM = $color4; $idManoObra1 = $personal['manoobra_id']; } //AM
	   		 	if($personal['turno_id'] == 2){ $colorPM = $color4; $idManoObra2 = $personal['manoobra_id']; } //PM
	   		 }
	   ?>
	  			<td align="center" class="total">
	  						<table width="45px" border="0" cellpadding="1" cellspacing="1" align="center">
	  						    <tr>
	  						       <td colspan="2" width="45px" bgcolor="<?=$colorDia?>" align="center" onClick="ventana(44,<?=$result['id'];?>,<?=$pagina;?>,'<?=sumarFecha(1,$start_date,$x);?>',<?=$idManoObra3;?>,3,<?=$result['obra'];?>)">Dia</td>
	  						    </tr>   
	  						    <tr>
	  						       <td width="22px" bgcolor="<?=$colorAM?>" align="center" onClick="ventana(44,<?=$result['id'];?>,<?=$pagina;?>,'<?=sumarFecha(1,$start_date,$x);?>',<?=$idManoObra1;?>,1,<?=$result['obra'];?>)">AM</td>
	  						       <td width="23px" bgcolor="<?=$colorPM?>" align="center" onClick="ventana(44,<?=$result['id'];?>,<?=$pagina;?>,'<?=sumarFecha(1,$start_date,$x);?>',<?=$idManoObra2;?>,2,<?=$result['obra'];?>)">PM</td>
	  						    </tr>
	  						</table>
	  			
	  			</td>
	   <?php 
	   $idManoObra3 = 0;
	   $idManoObra2 = 0;
	   $idManoObra1 = 0;
	    }	?>
 </tr>
<?php 
}
?>
</table>	
<? include_once('paginacionTablaAjaxExaminadorManoObra.php'); ?>
</fieldset>
</div>
<?php
}
else{
?>
<center><br><br><br>SELECCIONE PROYECTO!!</center>
<?php 
}	
}
?>
