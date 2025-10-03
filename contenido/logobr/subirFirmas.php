<?
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$idProyecto=$_COOKIE['Obra'];
$sql="SELECT 
		  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre
		FROM
		  `".$prefijo."GESPRO`.`proyecto`
		  INNER JOIN `accesobras` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `accesobras`.proyecto_codigo)
		WHERE
		  `accesobras`.usuario_id = '$nombreUsuario' AND `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = '$idProyecto'
		ORDER BY
		  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre";
$nombreObra=$base2->GetOne($sql);
$contenido.='
			<div class="hero-unit">
             <center>
			 <p>Subir Firmas</p>
			<form action="administrador.php?go=subirFirmas" name="form1" method="post" enctype="multipart/form-data">
			<table width="50%" align="center">
			    <tr>
					<th colspan="2" align="center">Subir Firma Obra :  '.strtoupper($nombreObra).'</td>
				</tr>
				<tr height="50">	
					<td align="left">Profesional</td>
					<td align="left"><input name="profesional" type="file" size="40"></td>
				</tr>
			   <tr height="50">	
					<td align="left">Administrativo</td>
					<td align="left"><input name="administrativo" type="file" size="40"></td>
				</tr>
			    <tr height="50">
					<td align="left">Sub-Gerente</td>
					<td align="left"><input name="subgerente" type="file" size="40"></td>
				</tr>
				
				<tr height="50">
					<td align="left" width="50%">Gerente</td>
					<td align="left"><input name="gerente" type="file" size="40"></td>
				</tr>
				<tr height="50">
					<td align="center" colspan="2"><button class="btn btn-primary" type="submit" ><i class="icon-ok icon-white"></i> Subir</button></td>
				</tr>
			</table>
			</form>';



				$ruta = WEB_DIR.IMAGENES_DIR.'firmas/';
				$gerente = $_FILES["gerente"]['name'];
				$subGerente = $_FILES["subgerente"]['name'];
				$administrativo = $_FILES["administrativo"]['name'];
				$profesional = $_FILES["profesional"]['name'];
				
				
				$extension1 = explode('.',$gerente);
				$extension2 = explode('.',$subGerente);
				$extension3 = explode('.',$administrativo);
				$extension4 = explode('.',$profesional);
				
				$extension1= $extension1[1];
				$extension2= $extension2[1];
				$extension3= $extension3[1];
				$extension4= $extension4[1];
				
				
				$tipo_gerente = $_FILES["gerente"]['type'];
				$tipo_subGerente = $_FILES["subgerente"]['type'];
				$tipo_administrativo = $_FILES["administrativo"]['type'];
				$tipo_profesional = $_FILES["profesional"]['type'];
	
	
				if($extension1=='jpg')
				{
					$respuesta='<font>Firma Gerente Compatible y subida con exito!!</font><br>';
				}
				else
				{
					$respuesta='<font color="#FF0000">Firma Gerente Nula o No Compatible con Formato jpg</font><br>';
				}
				if($extension2=='jpg')
				{
					$respuesta.='<font>Firma SubGerente Compatible y subida con exito!!</font><br>';
				}
				else
				{
					$respuesta.='<font color="#FF0000">Firma SubGerente Nula o No Compatible con Formato jpg</font><br>';
				}
				if($extension3=='jpg')
				{
					$respuesta.='<font>Firma Admistrativa Compatible y subida con exito!!</font><br>';
				}
				else
				{
					$respuesta.='<font color="#FF0000">Firma Admistrativa Nula o No Compatible con Formato jpg</font><br>';
				}
				if($extension4=='jpg')
				{
					$respuesta.='<font>Firma Profesional Compatible y subida con exito!!</font>';
				}
				else
				{
					$respuesta.='<font color="#FF0000">Firma Profesional Nula o No Compatible con Formato jpg</font>';
				}
				
				
				
				if($tipo_gerente != "" || $tipo_subGerente!="" || $tipo_administrativo!="" || $tipo_profesional!="") 
				{
						if($extension1=='jpg' || $extension2=='jpg' || $extension3=='jpg' || $extension4=='jpg')
						{
							if($tipo_gerente=='image/jpeg')
							{
								$id_cargo = 6;
								$nuevo_nombre1 = $idProyecto.'-'.$id_cargo.'.'.$extension1;
							}
						
							if($tipo_subGerente=='image/jpeg')
							{
								$id_cargo = 4;
								$nuevo_nombre2 = $idProyecto.'-'.$id_cargo.'.'.$extension2;
							}
						
							if($tipo_administrativo=='image/jpeg')
							{
								$id_cargo = 5;
								$nuevo_nombre3 = $idProyecto.'-'.$id_cargo.'.'.$extension3;
							}
						
							if($tipo_profesional=='image/jpeg')
							{
								$id_cargo = 3;
								$nuevo_nombre4 = $idProyecto.'-'.$id_cargo.'.'.$extension4;
							}
				
								move_uploaded_file($_FILES['gerente']['tmp_name'],$ruta.$nuevo_nombre1);        
								move_uploaded_file($_FILES['subgerente']['tmp_name'],$ruta.$nuevo_nombre2);     
								move_uploaded_file($_FILES['administrativo']['tmp_name'],$ruta.$nuevo_nombre3); 
								move_uploaded_file($_FILES['profesional']['tmp_name'],$ruta.$nuevo_nombre4);
								$contenido.='<center>'.$respuesta.'</center>';
						}/*
						else
						{
							$contenido.=$respuesta;
						}  */ 
				}


$contenido.='</center>
			 </div>';






?>