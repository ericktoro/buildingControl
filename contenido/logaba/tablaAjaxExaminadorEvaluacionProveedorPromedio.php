<?PHP
//$base4->debug= true;
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

	
	 if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
 	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	

	  

	$sql="	SELECT 
			  DATE_FORMAT(evaluacionproveedor.evaluacionproveedor_fecha, '%d-%m-%Y') AS evaluacionproveedor_fecha,
			  ".$prefijo."logistica.proveedor.proveedor_nombre,
			  ".$prefijo."logistica.proveedor.proveedor_dv,
			  ".$prefijo."logistica.proveedor.proveedor_rut,
			  ".$prefijo."logistica.proveedor.proveedor_id
			FROM
			  ".$prefijo."logistica.proveedor
			  INNER JOIN evaluacionproveedor ON (".$prefijo."logistica.proveedor.proveedor_id = evaluacionproveedor.proveedor_codigo)
			GROUP BY
			  ".$prefijo."logistica.proveedor.proveedor_id
			ORDER BY
			  ".$prefijo."logistica.proveedor.proveedor_nombre";
				//if($var2temp != ""){ $sql.=" WHERE rubro_nombre LIKE '%$var2temp%'"; }
	$resultado= $base12->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base12->GetArray($sql);

?>
	<div align="right"><a href="contenido/logaba/exportaciones/examinadorEvaluacionProveedorPromedioXls.php"><img src="imagenes/xls.png" width="25px" height="25px" border="0" /></a></div>
		 	 		 
	            <center><table width="97%" cellpadding="0" cellspacing="0" >
				   <tr>
					  <th width="30%">Proveedor</th>
                      <th width="20%">Rut Proveedor</th>
					  <th width="50%" colspan="3"></th>
				   </tr>

<?				   
  
	foreach($results as $result)
	{
?>
	              <tr height="20">
					   <td class="total" align="left"><?=$result['proveedor_nombre']?> </td>
                       <td class="total" align="center"><?=formatoNumero($result['proveedor_rut']) ?> - <?=$result['proveedor_dv'] ?></td>
					   <td class="total" align="right" colspan="3"><a href="javascript:envioCartaProveedor(<?=$result['proveedor_id']?>)"><img src="imagenes/documents.png" width="17px" height="17px" border="0" /></a></td>
				  </tr>
<?	

		$sql="  SELECT 
				  `evaluacionproveedor`.evaluacionproveedor_codigo,
				  `evaluacionproveedor`.usuario_codigo,
				  `evaluacionproveedor`.proyecto_codigo,
				  `evaluacionproveedor`.proveedor_codigo,
				  `evaluacionproveedor`.evaluacionproveedor_fecha,
				  `evaluacionproveedor`.evaluacionproveedor_periodo,
				  `evaluacionproveedor`.nota1,
				  `evaluacionproveedor`.nota2,
				  `evaluacionproveedor`.nota3,
				  `evaluacionproveedor`.nota4,
				  `evaluacionproveedor`.nota5,
				  `evaluacionproveedor`.nota6,
				  `evaluacionproveedor`.nota7,
				  `evaluacionproveedor`.nota8,
				  `evaluacionproveedor`.nota9,
				  `evaluacionproveedor`.nota10,
				  `evaluacionproveedor`.nota11,
				  `evaluacionproveedor`.nota12,
				  `evaluacionproveedor`.promedio1,
				  `evaluacionproveedor`.promedio2,
				  `evaluacionproveedor`.promedio3,
				  `evaluacionproveedor`.promedio4,
				  `evaluacionproveedor`.promedio5,
				  `evaluacionproveedor`.ponderado1,
				  `evaluacionproveedor`.ponderado2,
				  `evaluacionproveedor`.ponderado3,
				  `evaluacionproveedor`.ponderado4,
				  `evaluacionproveedor`.ponderado5,
				  `evaluacionproveedor`.notafinal,
				  `evaluacionproveedor`.comentario,
				  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
				FROM
				  `".$prefijo."GESPRO`.`proyecto`
				  RIGHT OUTER JOIN `evaluacionproveedor` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `evaluacionproveedor`.proyecto_codigo)
				WHERE
				  `evaluacionproveedor`.proveedor_codigo = ".$result['proveedor_id']."";
		  $resultadox= $base12->Execute($sql);	
		  $cuenta_registrosx=$resultadox->RecordCount();
		  $resultsx= $base12->GetArray($sql);
		  
		  ?>
           
           		 <tr height="20">
					   <td class="total6" align="left" colspan="2"></td>
                       <td class="total6" align="center">Proyecto</td>
					   <td class="total6" align="center">Evaluador</td>
                       <td class="total6" align="center">Nota Final</td>
				  </tr>
           
           
           
           <?
		  $notaFinal=0;
		  $x=0;
		  foreach($resultsx as $resultx)
		  {
			  
		   ?>
           
           		 <tr height="20">
					   <td class="total" align="left" colspan="2"></td>
                       <td class="total" align="left"><?=$resultx['proyecto_nombre']?></td>
					   <td class="total" align="center"><?=$resultx['usuario_codigo']?></td>
                       <td class="total" align="center"><?=formatoNumero2($resultx['notafinal'],1)?></td>
				  </tr>
           
           
           
           <?
		   $x++;
		   $notaFinal=$notaFinal + $resultx['notafinal'];

		  }
		  
		  ?>
           
           		 <tr height="20">
					   <td class="total" align="left" colspan="2"></td>
                       <td class="total" align="left"></td>
					   <td class="total" align="center"></td>
                       <td class="total7" align="center"><?=formatoNumero2($notaFinal / $x,1)?></td>
				  </tr>
           
           
           
           <?

	} ?>
	

	
	                  <tr><td colspan="5" align="center" height="20" class="total">Numero de registros encontrados:  <?=$cuenta_registros?></td></tr>
				</table>	

<?
}
?>