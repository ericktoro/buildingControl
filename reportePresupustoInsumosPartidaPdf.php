<?
include ("lib/config.php");
//$base4->debug=true;

$idProyecto=$_GET['idProyecto'];
$vers=$_GET['vers'];

	 $hora=date('H:m:s');
     $fecha=date('d/m/Y');

     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 $sql="SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";

	 $sql="SELECT clase_id, clase_nombre FROM clase";
	 $clases= $base2->GetArray($sql);	

$pdf = new HTML2FPDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	 
$pdf->SetTopMargin(20); 
$pdf->AddPage(); // Creamos una pagina
$pdf->SetFont("Arial","U",10);

//titulo
$pdf->Cell(190,6,"INSUMOS POR PARTIDAS",0,0,'C',0);
$pdf->Ln();
//cuerpo

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Proyecto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,strtoupper($nombrePresupuesto['proyecto_nombre']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Hora",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$hora,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Direccion",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,strtoupper($nombrePresupuesto['proyecto_direccionobra']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$fecha,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Cliente",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Moneda($)",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"1,00",0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"UF ".$press['presupuesto_fecha'],0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(35,6,formatoNumero2($press['presupuesto_uf'],2),0,0,'L',0);

$pdf->Cell(25,6,"",0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha Presupuesto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(175,6,$press['presupuesto_fecha'],0,0,'L',0);
$pdf->Ln();

///////////////////////////////////////

$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"ITEM",1,0,'L',0);
$pdf->Cell(70,6,"DESCRIPCION",1,0,'L',0);
$pdf->Cell(10,6,"UM",1,0,'L',0);
$pdf->Cell(23,6,"PRECIO FACTOR",1,0,'R',0);
$pdf->Cell(20,6,"CANT. PART.",1,0,'R',0);
$pdf->Cell(10,6,"REND.",1,0,'R',0);
$pdf->Cell(15,6,"CANTIDAD",1,0,'R',0);
$pdf->Cell(20,6,"TOTAL",1,0,'R',0);
$pdf->Ln();
	 
///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 
 	 foreach($clases as $clase)
 	 {
 	 $totaLClase=0;
 	 $precioFinalToCla=0;
 	 		
$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,$clase['clase_nombre'],0,0,'L',0);
$pdf->Ln();

		 
	if($clase['clase_id'] != 4){ 
	$sql=" SELECT pr.presupuestorecursos_id AS presupuestorecursos_id, pr.recurso_id, 
			pr.recurso_precio, pr.presupuestorecursos_recursocantidad, r.recurso_nombre, 
			u.umedida_corto, c.clase_nombre, c.clase_id 
			FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr 
			JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id 
						
			UNION
			SELECT pr.presupuestorecursos_id2 AS presupuestorecursos_id, pr.recurso_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, 
	 	    r.recurso_nombre, u.umedida_corto, c.clase_nombre, c.clase_id  
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr
	 	    JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id 
 
			UNION
			SELECT pr.presupuestorecursos_id3 AS presupuestorecursos_id, pr.recurso_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, 
	 	    r.recurso_nombre, u.umedida_corto, c.clase_nombre, c.clase_id  
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr
	 	    JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id ";
	 $resul=$base4->Execute($sql);
	 $cuentaPrecioRec=$resul->RecordCount();
	 $results= $base4->GetArray($sql);
 	 
		     foreach($results AS $result)
		     {	
		     $cantidadTo=0;
		     $precioFinalTo=0;
		     
		     $total = $result['presupuestorecursos_recursocantidad'] * $result['recurso_precio'];

$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,$result['recurso_id'],0,0,'L',0);
$pdf->Cell(70,6,$result['recurso_nombre'],0,0,'L',0);
$pdf->Cell(10,6,$result['umedida_corto'],0,0,'L',0);
$pdf->Cell(23,6,formatoNumero2($result['recurso_precio'],0),0,0,'R',0);
$pdf->Ln();


			 if ($color == $color1) $color = $color2; 
		     else $color = $color1;
		     $totaLClase=$totaLClase+$total;
		     $totaLPresu=$totaLPresu+$total;    
		     
		     ////////////////////////////////////PARTIDAS////////////////////////////////
		     
		      $sql="SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r.presupuestorecursos_recursocantidad,
		      	   r.recurso_precio 
		     	   FROM ".$prefijo."LOGPRE.partida AS pa 
		     	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		     	   WHERE r.recurso_id = '".$result['recurso_id']."' AND r.presupuesto_id = '$idPresupuesto' 
				   UNION 
				   SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON r.presupuestorecursos_id = r2.recurso_idpadre 
				   WHERE r2.recurso_id = '".$result['recurso_id']."' AND r.presupuesto_id = '$idPresupuesto' 
 				   UNION SELECT pa.* , u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r ON p.presupuestopartida_id = r.partida_codigo
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos3 AS r2 ON r.presupuestorecursos_id2 = r2.recurso_idpadre
				   WHERE r2.recurso_id = '".$result['recurso_id']."'  AND r.presupuesto_id = '$idPresupuesto'
		     	   ";
	 		 $results2= $base4->GetArray($sql);
		     //print $sql;
		     
		     foreach ($results2 as $result2) {
		     	$cantid = $result2['presupuestopartida_partidacantidad'] * $result2['presupuestorecursos_recursocantidad'];
			    $precioFinal = $cantid * $result['recurso_precio'];

$pdf->SetFont("Arial","",6);
$pdf->Cell(23,6,$result2['partida_codigo'],0,0,'L',0);
$pdf->Cell(70,6,$result2['partida_nombre'],0,0,'L',0);
$pdf->Cell(10,6,$result2['umedida_corto'],0,0,'L',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($result2['presupuestopartida_partidacantidad'],2),0,0,'R',0);
$pdf->Cell(10,6,formatoNumero2($result2['presupuestorecursos_recursocantidad'],5),0,0,'R',0);
$pdf->Cell(15,6,formatoNumero2($cantid,5),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinal,0),0,0,'R',0);
$pdf->Ln();
				
		     	$cantidadTo=$cantidadTo+$cantid;
		     	$precioFinalTo=$precioFinalTo+$precioFinal;
		     }		     
		     
		     ////////////////////////////////////////////////////////////////////////////

$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(70,6,"TOTAL ".$result['recurso_nombre'],0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,"",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,formatoNumero2($cantidadTo,5),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalTo,0),0,0,'R',0);
$pdf->Ln();
		
		     $precioFinalToCla=$precioFinalToCla+$precioFinalTo;
		     }		     

$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(70,6,"TOTAL ".$clase['clase_nombre'],0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,"$",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalToCla,0),0,0,'R',0);
$pdf->Ln();
		    
		    $precioFinalToCla3=$precioFinalToCla3+$precioFinalToCla;
		}     
		if($clase['clase_id'] == 4){
			$sql="SELECT pr.presupuestorecursos_id AS presupuestorecursos_id, pr.cargo_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, c.cargos_nombre 
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
	 	    JOIN ".$prefijo."remuneracion.cargos AS c ON pr.cargo_id = c.cargos_codigo 
	 	    WHERE pr.presupuesto_id = '$idPresupuesto' GROUP BY pr.cargo_id";
	 		$results2= $base4->GetArray($sql);
	 		
		foreach($results2 AS $result)
		     {	
		     $cantidadTo2=0;	
		     $precioFinalTo2=0;

$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,$result['cargo_id'],0,0,'L',0);
$pdf->Cell(70,6,$result['cargos_nombre'],0,0,'L',0);
$pdf->Cell(10,6,"DIA",0,0,'L',0);
$pdf->Cell(23,6,formatoNumero2($result['recurso_precio'],2),0,0,'R',0);
$pdf->Cell(20,6,"",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'R',0);
$pdf->Cell(20,6,"",0,0,'R',0);
$pdf->Ln();
	
		     $totaLClase=$totaLClase+$total;
		     $totaLPresu=$totaLPresu+$total;
		     
		     ////////////////////////////////////PARTIDAS////////////////////////////////
		     
		      $sql="SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r.presupuestorecursos_recursocantidad,
		      	   r.recurso_precio 
		     	   FROM ".$prefijo."LOGPRE.partida AS pa 
		     	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		     	   WHERE r.cargo_id = '".$result['cargo_id']."' AND r.presupuesto_id = '$idPresupuesto' 
				   UNION 
				   SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON r.presupuestorecursos_id = r2.recurso_idpadre 
				   WHERE r2.cargo_id = '".$result['cargo_id']."' AND r.presupuesto_id = '$idPresupuesto' 
 				   UNION SELECT pa.* , u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r ON p.presupuestopartida_id = r.partida_codigo
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos3 AS r2 ON r.presupuestorecursos_id2 = r2.recurso_idpadre
				   WHERE r2.cargo_id = '".$result['cargo_id']."'  AND r.presupuesto_id = '$idPresupuesto'
		     	   ";
	 		 $results3= $base4->GetArray($sql);
		     //print $sql;
		     foreach ($results3 as $result3) {
		     	$cantid2 = $result3['presupuestopartida_partidacantidad'] * $result3['presupuestorecursos_recursocantidad'];
			    $precioFinal2 = $cantid2 * $result['recurso_precio'];

$pdf->SetFont("Arial","",6);
$pdf->Cell(23,6,$result3['partida_codigo'],0,0,'L',0);
$pdf->Cell(70,6,$result3['partida_nombre'],0,0,'L',0);
$pdf->Cell(10,6,$result3['umedida_corto'],0,0,'L',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($result3['presupuestopartida_partidacantidad'],2),0,0,'R',0);
$pdf->Cell(10,6,formatoNumero2($result3['presupuestorecursos_recursocantidad'],5),0,0,'R',0);
$pdf->Cell(15,6,formatoNumero2($cantid2,5),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinal2,0),0,0,'R',0);
$pdf->Ln();
				
		     	$cantidadTo2=$cantidadTo2+$cantid2;
		     	$precioFinalTo2=$precioFinalTo2+$precioFinal2;
		     }		
		     
$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(70,6,"TOTAL ".$result['cargos_nombre'],0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,"",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,formatoNumero2($cantidadTo2,5),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalTo2,0),0,0,'R',0);
$pdf->Ln();
		 	
		     $precioFinalToCla2=$precioFinalToCla2+$precioFinalTo2;
		     }		     

$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(70,6,"TOTAL ".$clase['clase_nombre'],0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,"$",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalToCla2,0),0,0,'R',0);
$pdf->Ln();

		     }
			
	
 	 }	    
 	 
 	 $totaLPresu=$precioFinalToCla3+$precioFinalToCla2;
 	 
$pdf->SetFont("Arial","B",6);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(70,6,"TOTAL INSUMOS",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(20,6,"$",0,0,'R',0);
$pdf->Cell(10,6,"",0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($totaLPresu,0),0,0,'R',0);
$pdf->Ln();

//$pdf -> WriteHTML();//Volcamos el HTML html en la variable $html para crear el html del PDF

$pdf -> Output('reportePresupuestoInsumoPartidas.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
