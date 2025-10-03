<?php
include("../../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
    		  $idProyecto=$_COOKIE['Obra'];
	
    	      $sql="
			  SELECT 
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
			  HAVING (estado = 2 OR estado = 4) 
			  ORDER BY
			  s.solicitudmaterial_id";
			  
			$resultado= $base8->Execute($sql);	
			$cuenta_registros=$resultado->RecordCount();
			$results= $base8->GetArray($sql);
	
?>	
 
  
  <br>
  <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="20">
	  		<th width="10%" align="center">Nro. Solicitud</th>
            <th width="10%" align="left">Partida</th>
			<th width="10%" align="center">Fecha Solicitud</th>
            <th width="5%" align="left">Solicitado Por</th>
            <th width="5%">Visacion Codigo</th>
            <th width="10%">Estado</th>
            <th width="5%"></th>    
	</tr> 
    <?php
    foreach($resultado as $result)
    {
		
		$sql="
		      SELECT 
		      tipovisacion_nombre 
			  FROM 
		      tipovisacion WHERE tipovisacion_id = ".$result['estado']."
			  ";
			  $estado = $base8->GetOne($sql);
		?>
        <tr height="20">
                   <td class="total" align="center"><?=$result['solicitudmaterial_id'];?></td>
                   <td class="total" align="left"><?=$result['partida_nombre'];?></td>
                   <td class="total" align="center"><?=$result['solicitudmaterial_fechaingreso'];?></td>
                   <td class="total" align="left"><?=$result['usuario_id'];?></td>
                   <td class="total" align="center"><?=$result['estado']?></td>
                   <td class="total" align="left"><?=$estado?></td>
                   
				   
                   <td class="total" align="center">
                   
                   <input name="" type="button" value="Ver Detalle" 
                   onClick="ventana(102,<?=$result['solicitudmaterial_id'];?>,<?=$result['estado']?>)">
                   
                   </td>     
        </tr>
<?php
	}
	
}
?>