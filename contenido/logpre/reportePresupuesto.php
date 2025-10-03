<?PHP
//$base4->debug= true;

$id_get=$_GET['id_get'];

$sql="SELECT * FROM presupuestobase ";
if($id_get != "undefined") { $sql.=" WHERE presupuestobase_id = '$id_get' "; }
$sql.=" ORDER BY presupuestobase_nombre ";
$resultado= $base4->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base4->GetArray($sql);

$contenido.='<table width="100%">
			<tr>
				<td align="right" width="10%"><a href="operacionPdfPresupuesto.php?id_get='.$id_get.'" >
			       <img src="'.IMAGENES_DIR.'pdf.png" border="0" width="30" height="30"/></a>
			    </td>
			</tr></table>';		 
			 			 
$contenido.='<center><table width="100%" cellpadding="0" cellspacing="0" >
               <tr bgcolor="'.$color6.'" height="25">
				  <td width="20%" colspan="2">Codigo</td>
                  <td width="45%" colspan="3">Presupuesto</td>
				  <td width="20%">Estado</td>
               </tr>';
   
foreach($results AS $result)
{
if ($result['presupuestobase_activo'] == "A") { $estado="Activo"; }
else { $estado="Inactivo"; }


$contenido.=' <tr bgcolor="'.$color.'" height="25">
                   <td colspan="2">'.$result['presupuestobase_id'].' </td>
                   <td colspan="3">'.$result['presupuestobase_nombre'] .' </td>
				   <td>'.$estado.' </td>
				   </tr>';
				   
$sql="SELECT pa.*, um.umedida_corto, ca.capitulo_nombre FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pr JOIN ".$prefijo."LOGPRE.partida AS pa ON pr.partida_codigo = pa.partida_codigo JOIN ".$prefijo."LOGABA.umedida AS um ON pa.umedida_codigo = um.umedida_id JOIN ".$prefijo."LOGPRE.capitulo AS ca ON pa.capitulo_codigo = ca.capitulo_codigo WHERE pr.presupuestobase_id = ".$result['presupuestobase_id'];				   
$resultas= $base4->GetArray($sql);			   
		
$contenido.=' <tr height="25">
                <td width="30%" colspan="2"></td>
				<td bgcolor="'.$color4.'" width="10%">Codigo</td>
                <td bgcolor="'.$color4.'" width="20%">Partida</td>
				<td bgcolor="'.$color4.'" width="20%">Capitulo</td>
				<td bgcolor="'.$color4.'" width="20%">U.M</td>
              </tr>';	
		foreach($resultas AS $resulta)
		{			  
		$contenido.=' <tr height="25" >
						<td colspan="2"></td>
						<td bgcolor="'.$color7.'">'.$resulta['partida_codigo'].' </td>
						<td bgcolor="'.$color7.'">'.$resulta['partida_nombre'] .' </td>
						<td bgcolor="'.$color7.'">'.$resulta['capitulo_nombre'] .' </td>
						<td bgcolor="'.$color7.'">'.$resulta['umedida_corto'] .' </td>
					   </tr>';		 
					   
					   $contenido.=' <tr height="25">
										<td width="30%" colspan="3"></td>
										<td bgcolor="'.$color5.'" width="10%">Codigo</td>
										<td bgcolor="'.$color5.'" width="30%">Recurso</td>
										<td bgcolor="'.$color5.'" width="20%">Rendimiento</td>
									  </tr>';    
									 
						$sql="SELECT re.*, pa.partidarecurso_rendimiento FROM ".$prefijo."LOGABA.recurso AS re JOIN ".$prefijo."LOGPRE.partidarecurso AS pa ON re.recurso_id = pa.recurso_codigo WHERE pa.partida_codigo = ".$resulta['partida_codigo'];		         
			         	$resultes= $base4->GetArray($sql);
						
						foreach($resultes AS $resulte)
						{			  
						$contenido.=' <tr height="25">
										<td colspan="3"></td>
										<td bgcolor="'.$color8.'">'.$resulte['recurso_id'].' </td>
										<td bgcolor="'.$color8.'">'.$resulte['recurso_nombre'] .' </td>
										<td bgcolor="'.$color8.'">'.$resulte['partidarecurso_rendimiento'] .' </td>
									   </tr>';	
					    }					 		
		}			  						   
}
$contenido .='<tr><td colspan="7" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>