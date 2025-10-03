<?

//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$idCajaChica = $_GET['idCajaChica'];
	$pagina = $_GET['pagina'];
	
	$fechaActual=date('Y-m-d');
	
	
	/////////////////////////////////////MODIFICAR//////////////////////////////////////
	
	
	//recuperacion de variables 
	$operacion=$_POST["operacion"];
	$cajachica_id=$_POST["cajachica_id"];
	$cajachica_foliodocto=$_POST["cajachica_foliodocto"];	
	$start_date=$_POST["start_date"];
	$documento_id=$_POST["documento_id"];
	$presupuestopartida_id=$_POST["presupuestopartida_id"];	
	$cajachica_cantidad=$_POST["cajachica_cantidad"];
	$cajachica_monto=$_POST["cajachica_monto"];
	$proveedor_id=$_POST["proveedor_id"];
	
    if($operacion == 'Modificar'){

		  $sql="UPDATE
				  `cajachica`
				SET
				  cajachica_fecha = '$start_date',
				  documento_id = '$documento_id',
				  cajachica_foliodocto = '$cajachica_foliodocto',
				  cajachica_monto = '$cajachica_monto',
				  presupuestopartida_id = '$presupuestopartida_id',
				  cajachica_cantidad = '$cajachica_cantidad',
				  proveedor_codigo = '$proveedor_id'
				WHERE
				  `cajachica`.cajachica_id = $cajachica_id";
		  $base8->Execute($sql);
		//  print $sql;
	
	}
	
	////////////////////////////////////////FIN/////////////////////////////////////////
	
    if($operacion != 'Modificar'){

    $sql = "SELECT 
			  `cajachica`.cajachica_id,
			  `cajachica`.proyecto_id,
			  `cajachica`.cajachica_fecha,
			  `cajachica`.documento_id,
			  `cajachica`.cajachica_foliodocto,
			  `cajachica`.cajachica_monto,
			  `cajachica`.presupuestopartida_id,
			  `cajachica`.recurso_id,
			  `cajachica`.cajachica_cantidad,
			  `cajachica`.proveedor_codigo
			FROM
			  `cajachica`
			WHERE
			  `cajachica`.cajachica_id = $idCajaChica";
	$resultados = $base8->GetRow($sql);
	
	$sql="SELECT p.partida_nombre, pp.presupuestopartida_id,
	
		  (SELECT 
			 ".$prefijo."LOGOBR.avance.avance_porcentaje
		 FROM
		     ".$prefijo."LOGOBR.avance
		 WHERE
		     ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
		 ORDER BY
		     ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1) as avance,
			
		 DATEDIFF('$fechaActual',(SELECT 
		     ".$prefijo."LOGOBR.avance.avance_fecha
		 FROM
			 ".$prefijo."LOGOBR.avance
		 WHERE
		 	 ".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
		 ORDER BY
			 ".$prefijo."LOGOBR.avance.avance_id DESC
		 LIMIT 1)) AS fecha	
	 
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto' 
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$idProyecto')
		
        HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)
		
        ORDER BY p.partida_nombre ";		
	$menu_partidas = $base4->Execute($sql);	
	
		/************/
	
	
	
		$sql="SELECT p.partida_nombre
		FROM presupuestopartida AS pp 
		JOIN partida AS p ON pp.partida_id = p.partida_codigo
		JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
		WHERE pr.proyecto_codigo = '$idProyecto'  AND pp.presupuestopartida_id = '".$resultados['presupuestopartida_id']."'
        AND presupuesto_version = (SELECT
		MAX(presupuesto_version) FROM presupuesto  WHERE
		proyecto_codigo = '$idProyecto') 
        ORDER BY p.partida_nombre ";		
	$partida_nombre = $base4->GetOne($sql);
	
	//	print $sql;
    $sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'BOLET' OR documento_codigo = 'FACTU' ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql = "SELECT documento_nombre FROM tipodocumento WHERE documento_codigo = '".$resultados['documento_id']."' ORDER BY documento_nombre";
	$documento_nombre = $base10->GetOne($sql);

	
	$sql = "SELECT proveedor_nombre, proveedor_id 
		    FROM proveedor ORDER BY proveedor_nombre";
	$menu_proveedor = $base9->Execute($sql);
	
	$sql = "SELECT proveedor_nombre FROM proveedor WHERE proveedor_id = ".$resultados['proveedor_id']." ";
	$proveedor_nombre = $base9->GetOne($sql);
	

	$contenido.='
				<form name="form1" method="post" action="?go=editarCajaChica" >
				<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				<tr height="25">
					<td width="25%" align="left">Folio: </td>
					<td width="75%" align="left"><input type="text" id="cajachica_foliodocto" name="cajachica_foliodocto" value ="'.$resultados['cajachica_foliodocto'].'" >
												 <input type="hidden" id="cajachica_id" name="cajachica_id" value ="'.$resultados['cajachica_id'].'" ></td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Fecha: </td>
					<td width="75%" align="left"><input type="text" id="start_date" name="start_date" value ="'.$resultados['cajachica_fecha'].'" ></td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Documento: </td>
					<td width="75%" align="left">'.$menu_tipodocumento->GetMenu('documento_id',$documento_nombre,false,'','','id="documento_id"').'</td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Partida: </td>
					<td width="75%" align="left">'.$menu_partidas->GetMenu('presupuestopartida_id',$partida_nombre,false,'','','id="presupuestopartida_id"').'</td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Cantidad: </td>
					<td width="75%" align="left"><input type="text" id="cajachica_cantidad" name="cajachica_cantidad" value ="'.$resultados['cajachica_cantidad'].'" ></td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Precio Unitario: </td>
					<td width="75%" align="left"><input type="text" id="cajachica_monto" name="cajachica_monto" value ="'.$resultados['cajachica_monto'].'" ></td>
				</tr> 
				<tr height="25">
					<td width="25%" align="left">Proveedor: </td>
					<td width="75%" align="left">'.$menu_proveedor->GetMenu('proveedor_id',$proveedor_nombre,true,'','','id="proveedor_id"').'</td>
				</tr> 
				<tr height="25">
					<td width="100%" align="center" colspan="2"><button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			    												<input name="operacion" type="hidden" value="Modificar" /></td>
					
				</tr> 
				</table>
				</form>
				';

	 
	 }


/*


*/



?>