<?php
include('lib/config.php');
//$base4->debug= true;

$sql="SELECT * FROM presupuestobase ";
if($id_get != "undefined") { $sql.=" WHERE presupuestobase_id = '$id_get' "; }
$sql.=" ORDER BY presupuestobase_nombre ";
$resultado= $base4->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base4->GetArray($sql);

$html.='<table width="100%">
			<tr>
				<td align="center" width="100%">Listado de Presupuestos</td>
			</tr></table>';		 
			 			 
$html.='<center><table width="100%" cellpadding="0" cellspacing="0" >
               <tr bgcolor="'.$color6.'" height="25">
				  <td width="20%" colspan="2">Codigo</td>
                  <td width="45%" colspan="3">Presupuesto</td>
				  <td width="20%">Estado</td>
               </tr>';
   
foreach($results AS $result)
{
if ($result['presupuestobase_activo'] == "A") { $estado="Activo"; }
else { $estado="Inactivo"; }


$html.=' <tr bgcolor="'.$color.'" height="25">
                   <td colspan="2">'.$result['presupuestobase_id'].' </td>
                   <td colspan="3">'.$result['presupuestobase_nombre'] .' </td>
				   <td>'.$estado.' </td>
				   </tr>';
				   
$sql="SELECT pa.*, um.umedida_corto FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pr JOIN ".$prefijo."LOGPRE.partida AS pa ON pr.partida_codigo = pa.partida_codigo JOIN ".$prefijo."LOGABA.umedida AS um ON pa.umedida_codigo = um.umedida_id WHERE pr.presupuestobase_id = ".$result['presupuestobase_id'];				   
$resultas= $base4->GetArray($sql);			   
		
$html.=' <tr height="25">
                <td width="30%" colspan="2"></td>
				<td bgcolor="'.$color4.'" width="10%">Codigo</td>
                <td bgcolor="'.$color4.'" width="30%" colspan="2">Partida</td>
				<td bgcolor="'.$color4.'" width="20%">U.M</td>
              </tr>';	
		foreach($resultas AS $resulta)
		{			  
		$html.=' <tr height="25" >
						<td colspan="2"></td>
						<td bgcolor="'.$color7.'">'.$resulta['partida_codigo'].' </td>
						<td bgcolor="'.$color7.'" colspan="2">'.$resulta['partida_nombre'] .' </td>
						<td bgcolor="'.$color7.'">'.$resulta['umedida_corto'] .' </td>
					   </tr>';		 
					   
					   $html.=' <tr height="25">
										<td width="30%" colspan="3"></td>
										<td bgcolor="'.$color5.'" width="10%">Codigo</td>
										<td bgcolor="'.$color5.'" width="30%">Recurso</td>
										<td bgcolor="'.$color5.'" width="20%">Rendimiento</td>
									  </tr>';    
									 
						$sql="SELECT re.*, pa.partidarecurso_rendimiento FROM LOGABA.recurso AS re JOIN LOGPRE.partidarecurso AS pa ON re.recurso_id = pa.recurso_codigo WHERE pa.partida_codigo = ".$resulta['partida_codigo'];		         
			         	$resultes= $base4->GetArray($sql);
						
						foreach($resultes AS $resulte)
						{			  
						$html.=' <tr height="25">
										<td colspan="3"></td>
										<td bgcolor="'.$color8.'">'.$resulte['recurso_id'].' </td>
										<td bgcolor="'.$color8.'">'.$resulte['recurso_nombre'] .' </td>
										<td bgcolor="'.$color8.'">'.$resulte['partidarecurso_rendimiento'] .' </td>
									   </tr>';	
					    }					 		
		}			  						   
}
$html .='<tr><td colspan="7" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

///////////////////////////////////////////////////////////////////////////////////////////////////////


$html.='</body>
        </html>';

// ���� Texto Html ������

$pdf = new HTML2FPDF(); // Creamos una instancia de la clase HTML2FPDF
$pdf -> AddPage(); // Creamos una p�gina
$pdf -> WriteHTML($html);//Volcamos el HTML html en la variable $html para crear el html del PDF
$pdf -> Output('operacionPresupuesto.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  

?>
