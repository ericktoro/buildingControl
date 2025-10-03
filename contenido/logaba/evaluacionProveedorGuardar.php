<?PHP

//recuperacion de variables
$usuario_codigo = $_SESSION["datos_user"]["personal_usuariosistema"];


$proveedor_id = $_POST['proveedor_id'];
$proyecto_codigo = $_POST['proyecto_codigo'];
$evaluacion_periodo = $_POST['evaluacion_periodo'];
$evaluacion_fecha = date('Y-m-d');

/////////////ITEM 1///////////////

$input1 = $_POST["input1"];
$input2 = $_POST["input2"];
$input3 = $_POST["input3"];
$input4 = $_POST["input4"];
$input5 = $_POST["input5"];
$promedio1 = $_POST["promedio1"];
$ponderado1 = $_POST["ponderado1"];

//////////////ITEM 2//////////////

$input6 = $_POST["input6"];
$input7 = $_POST["input7"];
$input68 = $_POST["input8"];
$promedio2 = $_POST["promedio2"];
$ponderado2 = $_POST["ponderado2"];

//////////////ITEM 3//////////////

$input9 = $_POST["input9"];
$promedio3 = $_POST["promedio3"];
$ponderado3 = $_POST["ponderado3"];

//////////////ITEM 4//////////////

$input10 = $_POST["input10"];
$input11 = $_POST["input11"];
$promedio4 = $_POST["promedio4"];
$ponderado4 = $_POST["ponderado4"];

//////////////ITEM 5//////////////

$input12 = $_POST["input12"];
$promedio5 = $_POST["promedio5"];
$ponderado5 = $_POST["ponderado5"];

/////////////FINAL////////////////

$resultado = $_POST["resultado"];
$comentario = $_POST["comentario"];


  $sql="INSERT INTO evaluacionproveedor (usuario_codigo, proyecto_codigo, proveedor_codigo, evaluacionproveedor_fecha, evaluacionproveedor_periodo,
							   nota1, nota2, nota3, nota4, nota5, nota6, 
							   nota7, nota8, nota9, nota10, nota11, nota12,
							   promedio1, promedio2, promedio3, promedio4, promedio5, 
							   ponderado1, ponderado2, ponderado3, ponderado4, ponderado5, 
							   notafinal, comentario)   
  
        VALUES 				  ('$usuario_codigo', $proyecto_codigo, $proveedor_id, '$evaluacion_fecha', '$evaluacion_periodo',
							   '$input1', '$input2', '$input3', '$input4', '$input5', '$input6', 
							   '$input7', '$input8', '$input9', '$input10', '$input11', '$input12',
							   '$promedio1', '$promedio2', '$promedio3', '$promedio4', '$promedio5', 
							   '$ponderado1', '$ponderado2', '$ponderado3', '$ponderado4', '$ponderado5', 
							   '$resultado', '$comentario')";
  $base12->Execute($sql);
  //print '<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>'.$sql;
  //  header("Location: ?go=proveedores");

  $sql="SELECT MAX(evaluacionproveedor_codigo) AS evaluacionproveedor_codigo FROM evaluacionproveedor";
  $evaluacion_codigo=$base12->GetOne($sql);

  //$script_body='onload="ventana(1,'.$evaluacion_codigo.')"';
  
  $sql="SELECT personal_email FROM personal WHERE personal_usuariosistema = '$usuario_codigo'";
  $correocopia=$base3->GetOne($sql);
  
  $sql="SELECT 
		  `proveedor`.proveedor_rut,
		  `proveedor`.proveedor_dv,
		  `proveedor`.proveedor_nombre,
		  `proveedor`.proveedor_nombrefantasia,
		  `proveedor`.proveedor_direccion,
		  `proveedor`.proveedor_contacto,
		  `proveedor`.proveedor_email
		FROM
		  `proveedor`
		WHERE
		  `proveedor`.proveedor_id = $proveedor_id";
  $proveedor=$base9->GetRow($sql);
  
  
  if(date('m') <= 7){ $semestre='Primer'; }
  if(date('m') > 7){ $semestre='Segundo'; }
  
  $sql="SELECT 
		  IF(`".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,NULL,'Por Abastecimiento') AS proyecto_nombre,
		  `evaluacionproveedor`.evaluacionproveedor_periodo,
		  `evaluacionproveedor`.evaluacionproveedor_fecha,
		  `evaluacionproveedor`.evaluacionproveedor_codigo,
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
		  `evaluacionproveedor`.comentario
		FROM
		  `".$prefijo."GESPRO`.`proyecto`
		  RIGHT JOIN `evaluacionproveedor` ON (`".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = `evaluacionproveedor`.proyecto_codigo) 
		WHERE 
		   `evaluacionproveedor`.evaluacionproveedor_codigo = $evaluacion_codigo";
  $evaluacion=$base12->GetRow($sql);
 
  
  $cuerpo='Se�or (es) <br><br>

			'.$proveedor['proveedor_nombrefantasia'].' <br>
			'.$proveedor['proveedor_contacto'].'<br><br>
			
			Estimados<br><br>
			
			Como   es   de   su   conocimiento   el   grupo   '.DOMINIO_NOM.'   realiza   evaluaciones    semestrales   a sus     proveedores, <br>
			con  el  fin  de  analizar  aspectos  relacionados   con  los  productos  y  servicios  prestados   durante  el   periodo. <br>
			El mes de '.date('F').'. se efectua la evaluacion del '.$semestre.' semestre del ano '.date('Y').' a nuestros proveedores,  <br>
			el motivo de esta es informar a usted los resultados de dicha evaluacion. <br>
			Para nuestra empresa es de gran importancia que se analicen los  aspectos  evaluados  especialmente  aquellos  <br>
			en los que se obtuvieron calificaciones menores a "3"(si los hubiera); para que asi en conjunto generemos acciones de mejora. <br>
			Agradecemos su colaboracion durante este semestre y esperamos seguir contando con ustedes. <br>
			<br>
			Atentamente.<br>
			<br>
			Grupo maestra.<br>
			<br>
			Nota: Se incluye planilla de evaluaciones.<br><br><br><br><br><br>';
			
			
			
	$cuerpo.='<center>
            <div STYLE="width:980px">
            <fieldset>
			
			<table width="100%" border="1" align="center" cellpadding="0" cellspacing="0" align="center">
			   <tr height="25" bgcolor="#B4D8F5">
                 <td width="100%" align="left" colspan="3">Proyecto: '.$evaluacion['proyecto_nombre'].'  </td>
				 <td width="100%" align="left" colspan="2"> Folio Evaluacion: '.$evaluacion_codigo.' </td>
			   </tr>
               <tr height="25 bgcolor="#B4D8F5">
                 <td width="100%" align="left" colspan="3">Proveedor: '.$proveedor['proveedor_nombrefantasia'].'</td>
				 <td width="100%" align="left" colspan="2">Periodo: '.$evaluacion['evaluacionproveedor_periodo'].'</td>
			   </tr>
			   <tr height="25">
                 <td width="100%" align="left" colspan="5">Se debe evaluar con Nota de 1 a 7 cada uno de los puntos indicados en el cuadro a continuaci�n</td>
			   </tr>
			   <tr height="25" bgcolor="#B4D8F5">
				 <th width="10%" align="center" >ITEM</th>
				 <th width="50%" align="center" >PARAMETRO EVALUACI�N</th>
				 <th width="10%" align="center" >EVALUACION</th>
				 <th width="10%" align="center" >PROMEDIO</th>
				 <th width="10%" align="center" >RESULTADO PONDERADO</th>
		       </tr>
			   <tr height="25" bgcolor="#B4D8F5">
				 <th align="center" >1</th>
				 <th align="left" >Calidad</th>
				 <th align="center" >30% <input type="hidden" name="porcentaje1" id="porcentaje1" value="0.3" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center">1.1</td>
				 <td class="total1" align="left">Producto o Servicio acorde a Especificaci�n</td>
				 <td class="total1" align="center">'.$evaluacion['nota1'].'</td>
				 <td class="total1" align="left"></td>
				 <td class="total1" align="left"></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >1.2</td>
				 <td class="total1" align="left" >Productos sin Reclamos</td>
				 <td class="total1" align="center" >'.$evaluacion['nota2'].'</td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >1.3</td>
				 <td class="total1" align="left" >Ante Problemas o Fallas del Producto o Servicio el Proveedor Responde Rapidamente</td>
				 <td class="total1" align="center" >'.$evaluacion['nota3'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['promedio1'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['ponderado1'].'</td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >1.4</td>
				 <td class="total1" align="left" >Entrega Supervisor Tecnica antes Durante o Despues de la Venta</td>
				 <td class="total1" align="center" >'.$evaluacion['nota4'].'</td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >1.5</td>
				 <td class="total1" align="left" >Entrega Certificaci�n de los Recursos que Provee</td>
				 <td class="total1" align="center" >'.$evaluacion['nota5'].'</td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   
			   
			    <tr height="25" bgcolor="#B4D8F5">
				 <th align="center" >2</th>
				 <th align="left" >Costos</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje2" id="porcentaje2" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >2.1</td>
				 <td class="total1" align="left" >Valores cotizados estan acorde al PPTO.</td>
				 <td class="total1" align="center" >'.$evaluacion['nota6'].'</td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >2.2</td>
				 <td class="total1" align="left" >Al Momento de la Negociaci�n es Flexible a los cambios de Precios</td>
				 <td class="total1" align="center" >'.$evaluacion['nota7'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['promedio2'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['ponderado2'].'</td>
		       </tr>
			   <tr height="25">
				 <td class="total1" align="center" >2.3</td>
				 <td class="total1" align="left" >Lineas de Credito y Forma de Pago Acorde a las Compras Realizadas</td>
				 <td class="total1" align="center" >'.$evaluacion['nota8'].'</td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
		       </tr>
			   
			   
			    <tr height="25" bgcolor="#B4D8F5">
				 <th align="center" >3</th>
				 <th align="left" >Plazos</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje3" id="porcentaje3" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >3.1</td>
				 <td class="total1" align="left" >Cumplimiento Plazos de Entrega Acordados del Producto o Servicio</td>
				 <td class="total1" align="center" >'.$evaluacion['nota9'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['promedio3'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['ponderado3'].'</td>
		       </tr>			   
			   
			   
			   <tr height="25" bgcolor="#B4D8F5">
				 <th align="center" >4</th>
				 <th align="left" >Servicio al Cliente</th>
				 <th align="center" >20% <input type="hidden" name="porcentaje4" id="porcentaje4" value="0.2" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>			   		   
			    <tr height="25">
				 <td class="total1" align="center" >4.1</td>
				 <td class="total1" align="left" >Entrega Servicio Post Venta de sus Productos o Servicios</td>
				 <td class="total1" align="center" >'.$evaluacion['nota10'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['promedio4'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['ponderado4'].'</td>
		       </tr>
			    <tr height="25">
				 <td class="total1" align="center" >4.2</td>
				 <td class="total1" align="left" >Flexibilidad para Cambio de Productos ante Fallas Presentadas por Estos al Momento de la Utilizaci�n</td>
				 <td class="total1" align="center" >'.$evaluacion['nota11'].'</td>
				 <td class="total1" align="center" ></td>
				 <td class="total1" align="center" ></td>
		       </tr>
			   
			   
			   <tr height="25" bgcolor="#B4D8F5">
				 <th align="center" >5</th>
				 <th align="left" >Atenci�n del Vendedor</th>
				 <th align="center" >10% <input type="hidden" name="porcentaje5" id="porcentaje5" value="0.1" size="2" ></th>
				 <th align="left" ></th>
				 <th align="left" ></th>
		       </tr>			   
			    <tr height="25">
				 <td class="total1" align="center" >5.1</td>
				 <td class="total1" align="left" >Atenci�n del Vendedor</td>
				 <td class="total1" align="center" >'.$evaluacion['nota12'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['promedio5'].'</td>
				 <td class="total1" align="center" >'.$evaluacion['ponderado5'].'</td>
		       </tr>
			   
			    <tr height="25">
				 <td class="total1" align="center" ></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" ></td>
				 <td class="total1" align="left" >Resultado</td>
				 <td class="total1" align="center" >'.$evaluacion['notafinal'].'</td>
		       </tr>
			   
			   <tr height="25" bgcolor="#B4D8F5">
				  <th align="left">Comentarios</th>
				  <th align="left" colspan="4">'.$evaluacion['comentario'].'</th>
			   </tr> 
			
		    </table>
			</form>
			</fieldset>
			</div>
			<br>';		
			
			
			
			
			
			
  
  $email='sistemas@perseverancia.cl';
 // $email=$proveedor['proveedor_email'];
  
  $mensaje="Evaluacion de Proveedor ".date('d-m-Y');
  $asunto= $mensaje;
  
  //para el envío en formato HTML 
  $headers= "MIME-Version: 1.0\r\n"; 
  $headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
 
  //dirección del remitente 
  $headers.= "From: Sistema de Logistica <robot@perseverancia.cl>\r\n"; 
  
  //--------------------------------mail($email,$asunto,$cuerpo,$headers);
  
  
  	

?>