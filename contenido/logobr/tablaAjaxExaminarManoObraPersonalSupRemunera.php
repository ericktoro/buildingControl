<?php
include("../../lib/config.php");
//$base8->debug=true;
/*if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{*/

//$idProyecto=$_COOKIE['Obra'];

	 if (isset($_REQUEST['periodo']))
     {
          $periodo = $_REQUEST['periodo'];
     }
	// print 'dddd';
	$periodo = '01-2013';
	//$periodo = date('m-Y');
 

     list($per1,$per2) = explode("-",$periodo);
	 $fechaIngreso=$per2.'-'.$per1.'-01';

$sql=" 	  SELECT 
			  manoobrasuperior.manoobrasuperior_id,
			  manoobrasuperior.manoobrasuperior_fecha,
			  manoobrasuperior.proyecto_codigo,
			  manoobrasuperior.personal_nif,
			  manoobrasuperior.manoobrasuperior_valor,
			  manoobrasuperior.manoobrasuperior_prov1,
			  manoobrasuperior.manoobrasuperior_prov2,
			  manoobrasuperior.manoobrasuperior_prov3,
			  manoobrasuperior.cargos_st,
			  manoobrasuperior.cargos_codigo,
			  remuneracion.altabajaproyecto.periodo_codigo,
			  remuneracion.personal.personal_nombre,
			  remuneracion.personal.personal_apaterno,
			  remuneracion.personal.personal_amaterno,
			  remuneracion.personal.personal_rut,
			  GESPRO.proyecto.proyecto_nombre,
			  `remuneracion`.`empresa`.empresa_nombre,
			  empresa1.empresa_nombre as empresa2,
			  proy.proyecto_nombre as proyecto2,
			  remuneracion.personal.personal_usuariosistema
			FROM
			  remuneracion.altabaja
			  INNER JOIN manoobrasuperior ON (remuneracion.altabaja.personal_nif = manoobrasuperior.personal_nif)
			  INNER JOIN remuneracion.altabajaproyecto ON (remuneracion.altabaja.altabaja_folio = remuneracion.altabajaproyecto.altabaja_folio)
			  AND (manoobrasuperior.proyecto_codigo = remuneracion.altabajaproyecto.proyecto_codigo)
			  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
			  INNER JOIN GESPRO.proyecto ON (remuneracion.altabajaproyecto.proyecto_codigo = GESPRO.proyecto.proyecto_codigo)
			  INNER JOIN `remuneracion`.`empresa` ON (GESPRO.proyecto.empresa_codigo = `remuneracion`.`empresa`.empresa_codigo)
			  INNER JOIN `GESPRO`.`proyecto` as proy ON (remuneracion.altabaja.proyecto_codigo = proy.proyecto_codigo)
			  INNER JOIN `remuneracion`.`empresa` empresa1 ON (proy.empresa_codigo = empresa1.empresa_codigo)
			  
			WHERE
			  manoobrasuperior.manoobrasuperior_fecha = '$fechaIngreso' AND 
			  `remuneracion`.`altabajaproyecto`.periodo_codigo = '$periodo'
			GROUP BY
			  `remuneracion`.`personal`.personal_apaterno,
			  `remuneracion`.`personal`.personal_amaterno,
			  `GESPRO`.`proyecto`.proyecto_nombre
			ORDER BY
			  `remuneracion`.`personal`.personal_apaterno,
			  `remuneracion`.`personal`.personal_amaterno";
      $results= $base8->GetArray($sql);
	//   print $sql;
	?><br />
	   <table width="100%" border="1" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
					<th width="5%" align="center">NIF</th>
                    <th width="20%" align="center">Apellido Paterno</th>
                    <th width="20%" align="center">Apellido Materno</th>
					<th width="20%" align="center">Nombre</th>
                    <th width="20%" align="center">Empresa Contrato</th>
                    <th width="20%" align="center">Centro de Costo Contrato</th>
                    <th width="20%" align="center">Empresa</th>
                    <th width="20%" align="center">Centro de Costo</th>
					<th width="8%" align="center">Total Haberes</th>
					<th width="8%" align="center">Leyes Sociales</th>
					<th width="8%" align="center">Prov. Finiq.</th>
                    <th width="8%" align="center">Costo Empresa</th>

			</tr>
     <?	   
	
	foreach ($results as $result){
	
	$sql="SELECT 
			  SUM(`manoobrasuperior`.manoobrasuperior_valor) AS haberes,
			  SUM(`manoobrasuperior`.manoobrasuperior_prov1) AS leyessoc,
			  SUM(`manoobrasuperior`.manoobrasuperior_prov2) AS provfiniq
			FROM
			  `manoobrasuperior`
			WHERE
			  `manoobrasuperior`.personal_nif = ".$result['personal_nif']." AND 
 			  manoobrasuperior.manoobrasuperior_fecha <= '$fechaIngreso'";
    $manoobra= $base8->GetRow($sql);
	
	$acumulado = $manoobra['haberes'] + $manoobra['leyessoc'];
	
	$sql="SELECT 
			  `GESPRO`.`proyecto`.proyecto_nombre
			FROM
			  personal
			  INNER JOIN altabaja ON (personal.personal_codigo = altabaja.personal_codigo)
			  INNER JOIN `GESPRO`.`proyecto` ON (altabaja.proyecto_codigo = `GESPRO`.`proyecto`.proyecto_codigo)
			WHERE
			  date_format(altabaja.personal_ingreso, '%Y%m%d') <= date_format(NOW(), '%Y%m%d') AND 
			  date_format(altabaja.personal_egreso, '%Y%m%d') >= date_format(NOW(), '%Y%m%d') AND 
			  personal_usuariosistema = '".$result['personal_usuariosistema']."'";
   $proyecto= $base3->GetOne($sql);
	
			 ?>		     
			 <tr height="25">
					<td class="total" align="center"><?=$result['personal_nif']?></td>
					<td class="total" align="left"><?=$result['personal_apaterno']?></td>
                    <td class="total" align="left"><?=$result['personal_amaterno']?></td>
                    <td class="total" align="left"><?=$result['personal_nombre']?></td>
                    <td class="total" align="left"><?=$result['empresa2']?></td>
                    <td class="total" align="left"><?=$proyecto?></td>
                    <td class="total" align="left"><?=$result['empresa_nombre']?></td>
                    <td class="total" align="left"><?=$result['proyecto_nombre']?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_valor'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_prov1'])?></td>
					<td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_prov2'])?></td>
                    <td class="total" align="right">$ <?=formatoNumero($result['manoobrasuperior_valor'] + $result['manoobrasuperior_prov1'] )?></td>


			 </tr>
			 
		     <?		
			 
			 $haberesTot = $haberesTot  + $result['manoobrasuperior_valor'];
			 $leysocTot = $leysocTot  + $result['manoobrasuperior_prov1'];
			 $provfinTot = $provfinTot  + $result['manoobrasuperior_prov2'];
			 $costoempresaTot = $costoempresaTot  + ($result['manoobrasuperior_valor'] + $result['manoobrasuperior_prov1']);
			 $acumuladoTot = $acumuladoTot  + $acumulado;
			 $acumuladoTotProv = $acumuladoTotProv  + $manoobra['provfiniq'];

	}
?> 
			<tr height="25">
					<th align="right" colspan="8">Totales:</th>
					<th align="right">$ <?=formatoNumero($haberesTot)?></th>
					<th align="right">$ <?=formatoNumero($leysocTot)?></th>
					<th align="right">$ <?=formatoNumero($provfinTot)?></th>
                    <th align="right">$ <?=formatoNumero($costoempresaTot)?></th>
			 </tr> 
	 </table><?



/*}*/



?>