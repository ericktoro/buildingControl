<?php
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

$idProyecto=$_COOKIE['Obra'];

	 if (isset($_REQUEST['periodo']))
     {
          $periodo = $_REQUEST['periodo'];
     }
	 
if($idProyecto > 0){	 

	//$fechaIngreso = date('2010-10-01');
	//$periodo = date('m-Y');
	//$periodo = date('m-Y', strtotime(date($fechaIngreso)." -1 month"));
	//$periodo = date('10-2010');
	//print $periodo;
	list($per1,$per2) = explode("-",$periodo);
	$fechaIngreso=$per2.'-'.$per1.'-01';
    $fechaIngreso2=$per2.'-'.$per1.'-28';

	?>
	   <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="20">
					<th width="10%" align="center">NIF</th>
					<th width="35%" align="center">Nombre</th>
					<th width="10%" align="center">Haberes</th>
					<th width="10%" align="center">Leyes Soc.</th>
					<th width="10%" align="center">Prov. Finiq.</th>
					<th width="5%" align="center">Cargo Tipo</th>
					<th width="10%" align="center">Cod. Proyecto</th>
					<th width="10%" align="center">Fecha</th>
			</tr>
     <?	   
	   
	 $sql="DELETE FROM manoobrasuperior WHERE manoobrasuperior_fecha = '$fechaIngreso'";
	$base8->Execute($sql);
	
	$sql="DELETE FROM manoobrasuperior WHERE manoobrasuperior_fecha = '$fechaIngreso2'";
	$base8->Execute($sql);
	
	$sql=" SELECT 
			  `GESPRO`.`proyecto`.proyecto_codigo
			FROM
			  `GESPRO`.`proyecto`
			WHERE
			  `GESPRO`.`proyecto`.proyecto_inicioobra <> '' AND 
			  `GESPRO`.`proyecto`.proyecto_terminoobra <> ''  ";
	$results= $base8->GetArray($sql);
	
	foreach ($results as $result){
		
		$sql="  SELECT
				  a.personal_nif,
				  CONCAT(p.personal_apaterno, ' ', p.personal_amaterno, ' ', p.personal_nombre) AS nombre,
				  (`remuneracion`.trae_costoempresa_haberes_final(a.proyecto_codigo, '$periodo', a.personal_nif)) AS thaberes,
				  (`remuneracion`.trae_costoempresa_leyessociales_final(a.proyecto_codigo, '$periodo', a.personal_nif)) AS leyessoc,
				  (`remuneracion`.trae_costoempresa_provfiniquito_final(a.proyecto_codigo, '$periodo', a.personal_nif)) AS provfini,
				  c.cargos_st,
				  c.cargos_codigo				  
				FROM
				  remuneracion.altabajaproyecto ab1
				  INNER JOIN remuneracion.altabaja a ON (ab1.altabaja_folio = a.altabaja_folio)
				  INNER JOIN remuneracion.cargos c ON (a.cargos_codigo = c.cargos_codigo)
				  INNER JOIN remuneracion.personal p ON (a.personal_codigo = p.personal_codigo)
				  INNER JOIN GESPRO.proyecto ON (ab1.proyecto_codigo = GESPRO.proyecto.proyecto_codigo)
				  INNER JOIN remuneracion.periodo ON (DATE_FORMAT(GESPRO.proyecto.proyecto_inicioobra, '%m-%Y') = remuneracion.periodo.periodo_codigo)
				WHERE
				  ab1.proyecto_codigo = ".$result['proyecto_codigo']." AND				  
                  ab1.periodo_codigo = '$periodo'
				ORDER BY
				  nombre";
		$datos= $base8->GetArray($sql);
		//print $sql;
	//c.cargos_st = 'S' AND
		foreach ($datos as $dato){
		         
			 if($dato['thaberes'] > 0){	 
		         $sql="INSERT INTO manoobrasuperior (manoobrasuperior_fecha, proyecto_codigo, personal_nif, manoobrasuperior_valor, manoobrasuperior_prov1, manoobrasuperior_prov2, manoobrasuperior_prov3, cargos_st, cargos_codigo) 
				 	   VALUES('$fechaIngreso', ".$result['proyecto_codigo'].", ".$dato['personal_nif'].", ".$dato['thaberes'].", ".$dato['leyessoc'].", ".$dato['provfini'].", 0, '".$dato['cargos_st']."', '".$dato['cargos_codigo']."')";
               $base8->Execute($sql);
	   		//	 print '<br> nif: '.$dato['personal_nif'].' nombre: '.$dato['nombre'].' haberes: '.$dato['thaberes'].' leyes: '.$dato['leyessoc'].' provision: '.$dato['provfini'].' cargo: '.$dato['cargos_st'].' proyecto: '.$result['proyecto_codigo'];
		     
			 ?>		     
			 <tr height="20">
					<td class="total" align="center"><?=$dato['personal_nif']?></td>
					<td class="total" align="left"><?=$dato['nombre']?></td>
					<td class="total" align="right"><?=formatoNumero($dato['thaberes'])?></td>
					<td class="total" align="right"><?=formatoNumero($dato['leyessoc'])?></td>
					<td class="total" align="right"><?=formatoNumero($dato['provfini'])?></td>
					<td class="total" align="center"><?=$dato['cargos_st']?></td>
					<td class="total" align="center"><?=$result['proyecto_codigo']?></td>
					<td class="total" align="center"><?=$fechaIngreso?></td>
			 </tr>
			 
		     <?		
			 
			 }
		}
      
		
	}
	 ?> </table><?
}
else{

print '<center>Favor Seleccionar Proyecto !!</center>';

}


}



?>