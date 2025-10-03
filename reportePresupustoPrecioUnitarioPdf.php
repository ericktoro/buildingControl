<?
include ("lib/config.php");
//$base4->debug=true;
$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];
     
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
	 
	 $sql="SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, p.presupuestopartida_partidacantidad, 
	 	   r.presupuestorecursos_recursocantidad, r.recurso_precio
	   	   FROM ".$prefijo."LOGPRE.partida AS pa 
	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
	   	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
	   	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r.presupuesto_id = pres.presupuesto_id
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers' GROUP BY pa.partida_codigo 
		   
		   UNION 
		   SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, 
		   r2.presupuestorecursos_partidacantidad AS presupuestopartida_partidacantidad, 
		   r2.presupuestorecursos_recursocantidad, r2.recurso_precio
		   FROM ".$prefijo."LOGPRE.partida AS pa 
		   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r2 ON pa.partida_codigo = r2.recurso_id
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r2.presupuesto_id = pres.presupuesto_id 
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers'  GROUP BY pa.partida_codigo 
		   
 		   UNION 
		   SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, 
		   r2.presupuestorecursos_partidacantidad AS presupuestopartida_partidacantidad, 
		   r2.presupuestorecursos_recursocantidad, r2.recurso_precio 
		   FROM ".$prefijo."LOGPRE.partida AS pa 
		   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON pa.partida_codigo = r2.recurso_id
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r2.presupuesto_id = pres.presupuesto_id
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers' GROUP BY pa.partida_codigo
	   	   ";
	$results= $base4->GetArray($sql);
	
	 $sql="SELECT clase_id, clase_nombre FROM clase";
	 $clases= $base2->GetArray($sql);
	 
$pdf = new HTML2FPDF('L','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	 
$pdf->SetTopMargin(20); 
$pdf->AddPage(); // Creamos una pagina
$pdf->SetFont("Arial","U",10);

//titulo
$pdf->Cell(260,6,"PRECIOS UNITARIOS",0,0,'C',0);
$pdf->Ln();
//cuerpo

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Proyecto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(150,6,strtoupper($nombrePresupuesto['proyecto_nombre']),0,0,'L',0);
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
$pdf->Cell(150,6,strtoupper($nombrePresupuesto['proyecto_direccionobra']),0,0,'L',0);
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
$pdf->Cell(150,6,"",0,0,'L',0);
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

	 $X=1;	 
	 $n=0;
	 foreach($results as $result){
	 
	 		$totales[$n] = array( 'partida_nombre'=> $result['partida_nombre'],
			   					  'partida_codigo'=> $result['partida_codigo'],
               					  'umedida_corto'=> $result['umedida_corto'],
               					  'presupuestopartida_partidacantidad'=> $result['presupuestopartida_partidacantidad']		         	 					   
            				);
         	$n++;  
	 }	 
	 sort($totales);

	 foreach($totales as $result)
 	 {
	 	 $totaLClase=0;
	 	 $precioFinalToCla=0;
	 	 $cantidadToCla=0;

///////////////////////////////////////

$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,$X,1,0,'C',0);
$pdf->Cell(100,6,$result['partida_nombre'],1,0,'L',0);
$pdf->Cell(25,6,$result['umedida_corto'],1,0,'C',0);
$pdf->Cell(25,6,formatoNumero2($result['presupuestopartida_partidacantidad'],2),1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Ln();	 	 

$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"CODIGO",1,0,'C',0);
$pdf->Cell(100,6,"RESUMEN",1,0,'C',0);
$pdf->Cell(25,6,"UM",1,0,'C',0);
$pdf->Cell(25,6,"RENDIMIENTO",1,0,'C',0);
$pdf->Cell(25,6,"CANTIDAD TOTAL",1,0,'R',0);
$pdf->Cell(20,6,"P. UNITARIO",1,0,'R',0);
$pdf->Cell(20,6,"TOTAL $",1,0,'R',0);
$pdf->Cell(20,6,"V. TOTAL ($)",1,0,'R',0);
$pdf->Ln();

//////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	$sql="SELECT presupuestopartida_id FROM presupuestopartida 
		WHERE partida_id = '".$result['partida_codigo']."' AND presupuesto_id = '$idPresupuesto'";
	$idPartida=$base4->GetOne($sql);
		
		foreach($clases as $clase){
			$precioFinal=0;
			$precioFinalTo=0;
			$cantidadTo=0;
			
$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,$clase['clase_nombre'],1,0,'L',0);
$pdf->Cell(100,6,"",1,0,'C',0);
$pdf->Cell(25,6,"",1,0,'C',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Ln();	 
		 
		if($clase['clase_id'] != 4){
			$sql="SELECT pr.*, r.recurso_nombre, um.umedida_corto 
				  FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
				  JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id
				  JOIN ".$prefijo."LOGABA.recursoumedida AS rum ON r.recurso_id = rum.recurso_id
				  JOIN ".$prefijo."LOGABA.umedida AS um ON rum.umedida_id = um.umedida_id
				  JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id
				  JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id
				  WHERE pr.partida_codigo = '$idPartida' AND c.clase_id = '".$clase['clase_id']."' AND 
  				  rum.recursoumedida_tipo = 'P'";
			$results2=$base4->GetArray($sql);
			//print $sql;
			}
			if($clase['clase_id'] == 4){
			$sql="SELECT pr.*, r.recurso_nombre, um.umedida_corto 
				  FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
				  JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id
				  JOIN ".$prefijo."LOGABA.recursoumedida AS rum ON r.recurso_id = rum.recurso_id
				  JOIN ".$prefijo."LOGABA.umedida AS um ON rum.umedida_id = um.umedida_id
				  JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id
				  JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id
				  WHERE pr.partida_codigo = '$idPartidas' AND c.clase_id = '".$clase['clase_id']."' AND 
  				  rum.recursoumedida_tipo = 'P' ";
			$results2=$base4->GetArray($sql);
			
		     }
		     foreach ($results2 as $result2) {
		     	
		     	$cantid = $result['presupuestopartida_partidacantidad'] * $result2['presupuestorecursos_recursocantidad'];
			    $precioFinal = $cantid * $result2['recurso_precio'];				
				
$pdf->SetFont("Arial","",7);
$pdf->Cell(23,6,"",1,0,'C',0);
$pdf->Cell(100,6,$result2['recurso_nombre'],1,0,'L',0);
$pdf->Cell(25,6,$result2['umedida_corto'],1,0,'C',0);
$pdf->Cell(25,6,$result2['presupuestorecursos_recursocantidad'],1,0,'R',0);
$pdf->Cell(25,6,formatoNumero2($cantid,2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($result2['recurso_precio'],2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($cantid,2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinal,2),1,0,'R',0);
$pdf->Ln();	 

		     	$cantidadTo=$cantidadTo+$cantid;
		     	$precioFinalTo=$precioFinalTo+$precioFinal;

		     }		    
  
$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"",1,0,'C',0);
$pdf->Cell(100,6,"TOTAL ".$clase['clase_nombre'],1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'C',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($cantidadTo,2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalTo,2),1,0,'R',0);
$pdf->Ln();	 

	$cantidadToCla=$cantidadToCla+$cantidadTo;
		     $precioFinalToCla=$precioFinalToCla+$precioFinalTo;
		     }	///fin clase
		        $X++;
		        
$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"",1,0,'C',0);
$pdf->Cell(100,6,"PRECIO UNITARIO",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'C',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($cantidadToCla,2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalToCla,2),1,0,'R',0);
$pdf->Ln();	 	

$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"",1,0,'C',0);
$pdf->Cell(100,6,"TOTAL PARTIDA",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'C',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(25,6,"",1,0,'R',0);
$pdf->Cell(20,6,"",1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalToCla,2),1,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($precioFinalToCla,2),1,0,'R',0);
$pdf->Ln();	 		        

 	 $precioFinalToCla3=$precioFinalToCla3+$precioFinalToCla;
 	 		}

		

$pdf -> Output('reportePresupuestoPreciosUnitarios.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
