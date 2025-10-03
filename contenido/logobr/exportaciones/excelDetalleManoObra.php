<?php 
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=detalleManoObra_".date('d-m-Y').".xls");
header("Pragma: no-cache");
header("Expires: 0");

$idProyecto=$_COOKIE['Obra'];


	//print 'dddd'.$_GET["start_date"];
	 if ($_GET["start_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') >= '".$_GET["start_date"]."' AND";
     }
	 
	 if ($_GET["end_date"])
     {
	$condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') <= '".$_GET["end_date"]."' AND";
     }


	 if ($_GET["recurso"]){
	 $condicion.="  concat(`".$prefijo."remuneracion`.`personal`.personal_apaterno,' ',`".PREFIJO."remuneracion`.`personal`.personal_amaterno,' ',`".PREFIJO."remuneracion`.`personal`.personal_nombre) LIKE '%".$_GET['recurso']."%' AND";
	 }
	

	 if ($_GET["partida"]){
	$condicion.=" partida.partida_nombre LIKE '%".$_GET['partida']."%' AND";
	}
	
	if ($_GET["cargo"]){
	$condicion.=" `".PREFIJO."remuneracion`.`cargos`.cargos_nombre LIKE '%".$_GET['cargo']."%' AND";
	}
	
				$sql="  SELECT 
						  obraspresupuesto.presupuesto_id
						FROM
						  obraspresupuesto
						WHERE
						  obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base4->GetOne($sql);
					 
				$sql="  SELECT 
						  obraspresupuesto.proyecto_codigo
						FROM
						  obraspresupuesto
						WHERE
						  obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base4->GetArray($sql);
						
				$x=0;
				$results = array();
						  
				foreach($proyectosCodigos as $proyectoCodigo){
	

					  	$sql="
					SELECT
						".PREFIJO."remuneracion.personal.personal_nombres,
						".PREFIJO."remuneracion.personal.personal_apaterno,
						".PREFIJO."remuneracion.personal.personal_amaterno,
						".PREFIJO."remuneracion.cargos.cargos_nombre,
						".PREFIJO."LOGOBR.manoobra.turno_id,
						".PREFIJO."LOGOBR.manoobra.manoobra_valor,
						".PREFIJO."LOGPRE.partida.partida_nombre,
						".PREFIJO."LOGOBR.manoobra.manoobra_fecha
					FROM
						".PREFIJO."remuneracion.personal
						INNER JOIN ".PREFIJO."remuneracion.ingresosalida ON ".PREFIJO."remuneracion.ingresosalida.personal_codigo = ".PREFIJO."remuneracion.personal.personal_codigo
						INNER JOIN ".PREFIJO."remuneracion.cargos ON ".PREFIJO."remuneracion.cargos.cargos_codigo = ".PREFIJO."remuneracion.ingresosalida.cargos_codigo
						INNER JOIN ".PREFIJO."LOGOBR.manoobra ON ".PREFIJO."LOGOBR.manoobra.proyecto_codigo = ".PREFIJO."remuneracion.ingresosalida.proyecto_codigo AND ".PREFIJO."LOGOBR.manoobra.personal_codigo = ".PREFIJO."remuneracion.personal.personal_rut
						INNER JOIN ".PREFIJO."LOGPRE.presupuestopartida ON ".PREFIJO."LOGPRE.presupuestopartida.presupuestopartida_id = ".PREFIJO."LOGOBR.manoobra.presupuestopartida_id
						INNER JOIN ".PREFIJO."LOGPRE.partida ON ".PREFIJO."LOGPRE.partida.partida_codigo = ".PREFIJO."LOGPRE.presupuestopartida.partida_id
					WHERE $condicion
						".PREFIJO."remuneracion.ingresosalida.proyecto_codigo = $idProyecto
					GROUP BY
						".PREFIJO."LOGOBR.manoobra.personal_codigo,
						".PREFIJO."LOGOBR.manoobra.turno_id,
						".PREFIJO."LOGOBR.manoobra.manoobra_fecha
					ORDER BY manoobra.manoobra_fecha"; 
		$resultado=$base8->Execute($sql);
		//$resultado=$base8->Execute($sql);
		//print $sql;
		//break;
		$results=$base8->GetArray($sql);
  

        
   
?>
<table width="800" border="0">


  <tr bgcolor="#0099FF">
    <td align="left" width="200">Nombre</td>
    <td align="left" width="200">Cargo</td>
    <td align="left" width="60">Turno</td>
    <td align="left" width="250">Partida</td>
    <td align="right" width="130">Costo</td>
    <td align="center" width="110">Fecha</td>
  </tr>
  <?php  	
	//	$resultado=$base8->Execute($sql);
	//	$results=$base8->GetArray($sql);	
		
		foreach ($results as $result){


?>

   <tr height="20">							
				<td class="total"  align="left"><?=$result['personal_apaterno']?> <?=$result['personal_amaterno']?> <?=$result['personal_nombres']?> </td>
				<td class="total"  align="left"><?=$result['cargos_nombre']?></td>
				<td class="total"  align="left"><?=$result['turno_id']?></td>
				<td class="total"  align="left"><?=$result['partida_nombre']?></td>
				<td class="total"  align="right">$ <?=number_format($result['manoobra_valor'],0,",",".")?></td>				
				<td class="total"  align="center"><?=$result['manoobra_fecha']?></td>
			</tr>

<?php
          $sumaCosto = $sumaCosto + $result['manoobra_valor'];
}

?>
 <tr bgcolor="#CCCCCC">
    <td colspan="4">TOTAL</td>

    <td><?=number_format($sumaCosto,0,",",".");?></td>
    <td>&nbsp;</td>
  </tr>
  
  </table>
  
  
  <?
  }
  ?>
