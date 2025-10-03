<?
include ("lib/config.php");
//$base4->debug=true;
$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];
     
   	 session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];     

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
$pdf->Cell(190,6,"LISTADO DE INSUMOS",0,0,'C',0);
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
$pdf->Cell(23,6,"ITEM",1,0,'C',0);
$pdf->Cell(84,6,"DESCRIPCION",1,0,'C',0);
$pdf->Cell(15,6,"UM",1,0,'C',0);
$pdf->Cell(23,6,"CANTIDAD",1,0,'R',0);
$pdf->Cell(25,6,"UNITARIO",1,0,'R',0);
$pdf->Cell(20,6,"TOTAL $",1,0,'R',0);
$pdf->Ln();

//////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
 	 
 	 foreach($clases as $clase)
 	 {
 	 $cantidadZ = 0; 
	 $totalZ = 0;
	 $sql="SELECT * FROM reporteTemp WHERE usuario_id = '$nombreUsuario' AND clase_id = '".$clase['clase_id']."' ORDER BY descripcion";
	 $results2=$base4->GetArray($sql);
 	 
		     foreach($results2 AS $result)
		     {	
		    
$pdf->SetFont("Arial","",7);
$pdf->Cell(23,6,$result['item'],0,0,'L',0);
$pdf->Cell(84,6,$result['descripcion'],0,0,'L',0);
$pdf->Cell(15,6,$result['um'],0,0,'C',0);
$pdf->Cell(23,6,formatoNumero2($result['cantidad'],5),0,0,'R',0);
$pdf->Cell(25,6,formatoNumero2($result['punitario'],0),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($result['total'],0),0,0,'R',0);
$pdf->Ln();

		     $cantidadZ= $cantidadZ + $result['cantidad'];
			 $totalZ= $totalZ + $result['total'];
			 if($result['clase_id'] == 4){ $totalMO= $totalMO + $result['total']; }
		     }
 	 if($result['clase_id'] == 4){ $totalMO = $totalMO * 0.35; $totalZ = $totalMO + $totalZ; }

$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(84,6,"TOTAL ".$clase['clase_nombre'],0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'C',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(25,6,"$",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($totalZ,0),0,0,'R',0);
$pdf->Ln();
	$totaLPresu = $totaLPresu +	$totalZ;
 	 }
 	 
$pdf->SetFont("Arial","B",7);
$pdf->Cell(23,6,"",0,0,'L',0);
$pdf->Cell(84,6,"TOTAL INSUMOS",0,0,'R',0);
$pdf->Cell(15,6,"",0,0,'C',0);
$pdf->Cell(23,6,"",0,0,'R',0);
$pdf->Cell(25,6,"$",0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($totaLPresu,0),0,0,'R',0);
$pdf->Ln();
 	 

$pdf -> Output('reportePresupuestoListadoInsumo.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
