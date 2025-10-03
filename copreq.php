<?
include ("lib/config.php");
//require('../sueldos/incluidos/fpdf.php');
//$base4->debug=true;

$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];
$idProyecto = 1040;
$vers = 2;
$periodoantes=$_GET['fecha']-1;
$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
copreqperiodo.copreqperiodo_tipo
FROM copreqperiodo
WHERE copreqperiodo.copreqperiodo_id = ".$periodoantes; 
$vFECx= $base8->GetRow($sql);
$fec_dmax = $vFECx['fecdmy'];
$fecx = $vFECx['fecymd'];
$_SESSION['info_copreq']['fechax']=$vFECx['fecdmy'];

$sql="SELECT DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%d-%m-%Y') AS fecdmy,
DATE_FORMAT(copreqperiodo.copreqperiodo_fecha,'%Y-%m-%d') AS fecymd,
copreqperiodo.copreqperiodo_tipo
FROM copreqperiodo
WHERE copreqperiodo.copreqperiodo_id = ".$_GET['fecha']; 
$vFEC= $base8->GetRow($sql);
$fec_dma = $vFEC['fecdmy'];
$fec = $vFEC['fecymd'];
$_SESSION['info_copreq']['fecha']=$vFEC['fecdmy'];



// REPROCESO DE MANO DE OBRA //

if($vFEC['copreqperiodo_tipo']==1) // si el copreq de fin de mes se reprocesan los costos de MO
{
  // periodo de remuneraciones
  $periodo_remuneracion=substr($fec_dma,3,7);
  $sql="SELECT `periodoproyecto`.periodoproyecto_estado FROM `periodoproyecto`
  WHERE `periodoproyecto`.proyecto_codigo = $idProyecto AND `periodoproyecto`.periodo_codigo = '".$periodo_remuneracion."'";
  $periodo_remuneracion_estado=$base3->GetOne($sql);

  // se obtiene la fechas del periodo
  $sql="SELECT  `remuneracion`.`tramo`.tramo_mesini,
                `remuneracion`.`tramo`.tramo_diaini,
                `remuneracion`.`tramo`.tramo_mester,
                `remuneracion`.`tramo`.tramo_diater
        FROM    `GESPRO`.`proyecto`
        INNER JOIN `remuneracion`.`tramo` ON (`GESPRO`.`proyecto`.tramo_id = `remuneracion`.`tramo`.tramo_id)
        WHERE `GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
  $vTRA= $base8->GetRow($sql);

  $ano=substr($vFEC['fecymd'],0,4);$mes=intval(substr($vFEC['fecymd'],5,2))+$vTRA['tramo_mesini'];
  if($mes==0){$mes=12;$ano=$ano-1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
  $fec_desde=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diaini']),2,'0',STR_PAD_LEFT );

  $ano=substr($vFEC['fecymd'],0,4);$mes=intval(substr($vFEC['fecymd'],5,2))+$vTRA['tramo_mester'];
  if($mes>12){$mes=1;$ano=$ano+1;};$mes=str_pad($mes,2,'0',STR_PAD_LEFT );
  $fec_hasta=$ano.'-'.$mes.'-'.str_pad(intval($vTRA['tramo_diater']),2,'0',STR_PAD_LEFT );
  
  //comienza a recalcular cada NIF del periodo
  $sql="SELECT manoobra.personal_nif,SUM(`turno`.turno_factor) AS dias
  FROM manoobra
  INNER JOIN `turno` ON (manoobra.turno_id = `turno`.turno_id)
  WHERE
  manoobra.proyecto_codigo = $idProyecto AND 
  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta'
  GROUP BY manoobra.personal_nif";
  $vNIF = $base8->GetArray($sql);
  foreach($vNIF AS $dNIF)
  {	
     // calcula costo empresa 
	 
	 if($periodo_remuneracion_estado=='C') // si el proceso esta cerrado saca datos del libro
	 {
	    $estado=1;
	    $sql="SELECT
		(
		SELECT SUM(variableperiodo.variableperiodo_valor)
		FROM variableperiodo
			 INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			 altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			 altabaja.proyecto_codigo)
		WHERE (variableperiodo.periodo_codigo = '".$periodo_remuneracion."') AND
			  (variableperiodo.proyecto_codigo = $idProyecto) AND
			  ((variableperiodo.variable_codigo = 'H022') OR
			  (variableperiodo.variable_codigo = 'D024') OR
			  (variableperiodo.variable_codigo = 'P021')) AND
			  (variableperiodo.personal_codigo = ".$dNIF['personal_nif'].")
			  
		)
		+
		(
		SELECT `empresa`.empresa_tasa/100
		FROM `empresa`
			 INNER JOIN GESPRO.proyecto ON (`empresa`.empresa_codigo =
			 GESPRO.proyecto.empresa_codigo)
		WHERE (GESPRO.proyecto.proyecto_codigo = $idProyecto)
		)
		*
		(
		SELECT SUM(variableperiodo.variableperiodo_valor) AS XX
		FROM variableperiodo
			 INNER JOIN altabaja ON (variableperiodo.personal_codigo =
			 altabaja.personal_nif) AND (variableperiodo.proyecto_codigo =
			 altabaja.proyecto_codigo)
		WHERE (variableperiodo.periodo_codigo = '".$periodo_remuneracion."') AND
			  (variableperiodo.proyecto_codigo = $idProyecto) AND
			  (variableperiodo.variable_codigo = 'H023') AND
			  (variableperiodo.personal_codigo = ".$dNIF['personal_nif'].")
		) AS ctomes";
		
	 }
	 else  // si el proceso esta abierto (no cerrado), 
	 {
	    $estado=0;	 
	    $sql="SELECT `variableperiodo`.variableperiodo_valor
        FROM `variableperiodo`
        WHERE `variableperiodo`.personal_codigo = ".$dNIF['personal_nif']." AND `variableperiodo`.proyecto_codigo = $idProyecto AND 
        `variableperiodo`.variable_codigo = 'H001'
        ORDER BY `variableperiodo`.variableperiodo_valor DESC LIMIT 1";
	 }	
     $costo=$base3->GetOne($sql);
		
     $costodiario_obra=$costo/$dNIF['dias'];
		
	 // busca cada digitacion y actualiza costo dia
	 $sql="UPDATE manoobra SET manoobra.manoobra_valor=$costodiario_obra*( IF(manoobra.turno_id=3,1,0.5)),
	              manoobra.manoobra_estado=$estado          
            WHERE manoobra.proyecto_codigo = $idProyecto AND 
                  manoobra.manoobra_fecha BETWEEN '$fec_desde' AND '$fec_hasta' AND 
                  manoobra.personal_nif = ".$dNIF['personal_nif'];
	 $grabacion= $base8->Execute($sql);			
  
  

  }



}







// 

$hora=date('H:m:s');
$fecha=date('d/m/Y');



     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 $sql="SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
  	 
	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);
	 
class PDF extends FPDF
{
    
	function Header()
	{
	$posactY=$this->GetY();
	$posactX=$this->GetX();
	$this->SetY(-100);$this->SetX(-800);
	$ruta=IMAGENES_DIR."TEST.jpg";$this->Image($ruta,$this->SetY(-100),$this->SetX(-800));
	$this->SetY($posactY);
	$this->SetX($posactX);
	$this->SetFont("Arial","B",6);
	$this->Cell( 6,4,"","LTR",0,'C',0);
	$this->Cell(60,4,"","LTR",0,'C',0);
	$this->Cell(51,4,"Presupuesto Original",1,0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(120,4,"Real a la fecha de Control",1,0,'C',0);
	
	
	
	$this->Ln();
	
	
	$this->Cell( 6,4,"","LR",0,'C',0);
	$this->Cell(60,4,$_SESSION['info_copreq']['fechadesde'],"LR",0,'C',0);
	$this->Cell( 6,4,"","LR",0,'C',0);
	$this->Cell(12,4,"","LR",0,'C',0);
	$this->Cell(15,4,"Precio","LR",0,'C',0);
	$this->Cell(18,4,"","LR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(16,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Mano de","LR",0,'C',0);
	$this->Cell(16,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Arriendos y","LR",0,'C',0);
	$this->Cell(16,4,"Costo Real","LR",0,'C',0);
	$this->Cell(12,4,"","LR",0,'C',0);
	$this->Cell(16,4,"Precio","LR",0,'C',0);
	$this->Cell(12,4,"Avance","LR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(19,4,"Presupuestado","LTR",0,'C',0);
	$this->Cell(17,4,"Diferencia","LTR",0,'C',0);
	$this->Cell(17,4,"Proyectado al","LTR",0,'C',0);
	$this->Cell(17,4,"Proyectado al","LTR",0,'C',0);
	$this->Cell(17,4,"","LTR",0,'C',0);
	
	$this->Ln();
	
	$this->Cell( 6,4,"Item","LBR",0,'C',0);
	$this->Cell(60,4,"Descripcion de Partida","LBR",0,'C',0);
	$this->Cell( 6,4,"UM","LBR",0,'C',0);
	$this->Cell(12,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(15,4,"Unitario","LBR",0,'C',0);
	$this->Cell(18,4,"TOTAL $","LBR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);
	
	$this->Cell(16,4,"Materiales","LBR",0,'C',0);
	$this->Cell(16,4,"Obra","LBR",0,'C',0);
	$this->Cell(16,4,"SubContrato","LBR",0,'C',0);
	$this->Cell(16,4,"Otros Gastos","LBR",0,'C',0);
	$this->Cell(16,4,"Actual","LBR",0,'C',0);
	$this->Cell(12,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(16,4,"Unitario","LBR",0,'C',0);
	$this->Cell(12,4,"Actual(%)","LBR",0,'C',0);
	
	$this->Cell( 1,4,"",0,0,'C',0);

	$this->Cell(19,4,"segun avance","LBR",0,'C',0);
	$this->Cell(17,4,"Actual","LBR",0,'C',0);
	$this->Cell(17,4,$_SESSION['info_copreq']['fecha'],"LBR",0,'C',0);
	$this->Cell(17,4,$_SESSION['info_copreq']['fechax'],"LBR",0,'C',0);
	$this->Cell(17,4,"Diferencia","LBR",0,'C',0);
	$this->Ln(7);
    //$ruta=IMAGENES_DIR."copia.jpg";$this->Image($ruta,30,50);$this->SetY(-260);
    
	}
}
	 
	 
$pdf = new PDF('L','mm','Legal'); // Creamos una instancia de la clase HTML2FPDF	 

$pdf->AddPage(); // Creamos una pagina
$pdf->SetFont("Arial","U",10);


			
			
//$pdf->SetY(-260);
//echo "xx".$periodo_remuneracion;

// OCULTO MOMENTANEO
/*

//titulo
$pdf->Cell(190,6,"PRESUPUESTO DESGLOSADO",0,0,'C',0);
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
$pdf->Cell(32,6,"Fec. Presup.",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$press['presupuesto_fecha'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"",0,0,'L',0);
$pdf->Cell(3,6,"",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->Ln();

FIN OCULTO MOMENTANEO
*/   


///////////////////////////////////////

$pdf->Ln();

///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;

$pdf->SetFont("Arial","B",6);
//$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell( 6,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell(60,6,$result['capitulo_nombre'],0,0,'L',0);
$pdf->Ln();
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto 
			 FROM LOGPRE.presupuestopartida AS pr 
			 JOIN LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
			 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' ORDER BY p.partida_nombre";
			 $resultsS= $base4->GetArray($sql);
			 //print $sql;
			 
			 $y=1;
		     foreach($resultsS AS $resultS)
		     {	 
		     	$valorUnitario=0;
			    $sumaManoObra=0;
			    $sumaManoObra1=0;
			    $sumaManoObra2=0;
			    $sumaManoObra3=0;
			    $sumaManoObra4=0;
			    $sumaManoObra5=0;
			    $valorUnitario1=0;
			    $valorUnitario2=0;
			    $valorUnitario3=0;
			    $valorUnitario4=0;
			    $valorUnitario5=0;
			    $valorUnitario6=0;	
		     	$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$resultS['presupuestopartida_id']."'";
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{
							if($cuenta_registros0 > 0){			 		
				     			$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				 				$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
										$valorUnitario7=0;
										$valorUnitario2=0;
										$valorUnitario5=0;
										$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		     			
				     						$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
					 								foreach($results3 AS $result3) 
				     								{		     				
				     									$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 				
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
													$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     						
				     					}	
				     					$valorUnitario7=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     					$valorUnitario7=$valorUnitario7*$result0['presupuestorecursos_recursocantidad'];
				     					$valorUnitario6=$valorUnitario6+$valorUnitario7;	     			
								 }
							else{
													$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				}	
						 // print $sumaManoObra1;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinal=$resultS['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;         	 
			         	 //print $result['recurso_precio'];
			         	 //print $valorUnitario;


						 $pdf->SetFont("Arial","",6);
 						 $pdf->Cell( 6,4,$X.'.'.$y,1,0,'L',0);
						 $pdf->Cell(60,4,$resultS['partida_nombre'],1,0,'L',0);
 						 $pdf->Cell( 6,4,$resultS['umedida_corto'],1,0,'C',0);
						 $pdf->Cell(12,4,formatoNumero2($resultS['presupuestopartida_partidacantidad'],1),1,0,'R',0);
						 $pdf->Cell(15,4,formatoNumero2($valorUnitario,0),1,0,'R',0);
						 $pdf->Cell(18,4,formatoNumero2($sumaFinal,0),1,0,'R',0);
						 
	                     $pdf->Cell( 1,4,"",0,0,'C',0);
						 
						 
	                     // CLASE MATERIALES (moneda peso)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
						`movimientobodegadetalle`.moneda_id = 1 AND
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fec."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $vMT_1= $base8->GetOne($sql);
                         // CLASE MATERIALES (moneda UF)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*(`movimientobodegadetalle`.movimientobodegadetalle_punitario*".$press['presupuesto_uf'].")) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
						`movimientobodegadetalle`.moneda_id = 2 AND
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fec."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $vMT_2= $base8->GetOne($sql);
						 $vMT=$vMT_1+$vMT_2;
						 
	                     $pdf->Cell(16,4,formatoNumero2($vMT,0),1,0,'R',0);
						 $TC_vMT=$TC_vMT+$vMT;
						 $TG_vMT=$TG_vMT+$vMT;
						 
						 // para copreq anterior
	                     // CLASE MATERIALES (moneda peso)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*`movimientobodegadetalle`.movimientobodegadetalle_punitario) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
						`movimientobodegadetalle`.moneda_id = 1 AND
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fecx."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $wMT_1= $base8->GetOne($sql);
                         // CLASE MATERIALES (moneda UF)
						 $sql="SELECT SUM(`movimientobodegadetalle`.movimientobodegadetalle_cantidad*(`movimientobodegadetalle`.movimientobodegadetalle_punitario*".$press['presupuesto_uf'].")) as valorMat
                         FROM `movimientobodega`
                         INNER JOIN `movimientobodegadetalle` ON (`movimientobodega`.movimientobodega_id = `movimientobodegadetalle`.movimientobodega_id)
                         WHERE
						`movimientobodegadetalle`.moneda_id = 2 AND
                        `movimientobodega`.tipomovimiento_id = 'SCON' AND 
                        `movimientobodega`.proyecto_id = $idProyecto AND 
                        `movimientobodega`.movimientobodega_fecha <= '".$fecx."'	AND					
                        `movimientobodegadetalle`.partida_id = ".$resultS['presupuestopartida_id'];  
						 $wMT_2= $base8->GetOne($sql);
						 $wMT=$wMT_1+$wMT_2;
						 
                      

						 // CLASE MANO DE OBRA
						 $sql="SELECT SUM((manoobra.manoobra_valor + manoobra.manoobra_prov1 + manoobra.manoobra_prov2 + manoobra.manoobra_prov3)) AS FIELD_1
                         FROM manoobra
                         WHERE manoobra.proyecto_codigo = $idProyecto AND manoobra.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND 
                         manoobra.manoobra_fecha <= '".$fec."'";
						 $vMO = $base8->GetOne($sql);

						 $wMO=0;
	                     $pdf->Cell(16,4,formatoNumero2($vMO,0),1,0,'R',0);
						 $TC_vMO=$TC_vMO+$vMO;
						 $TG_vMO=$TG_vMO+$vMO;
						 // CLASE SUBCONTRATO
						 $vSC=0;
						 $wSC=0;
	                     $pdf->Cell(16,4,formatoNumero2($vSC,0),1,0,'R',0);
						 $TC_vSC=$TC_vSC+$vSC;
						 $TG_vSC=$TG_vSC+$vSC;
						 // CLASE OTROS
						 $vOT=0;
						 $wOT=0;
	                     $pdf->Cell(16,4,formatoNumero2($vOT,0),1,0,'R',0);
						 $TC_vOT=$TC_vOT+$vOT;
						 $TG_vOT=$TG_vOT+$vOT;
						 // COSTO REAL ACTUAL
						 $costoRealActual=$vMT+$vMO+$vSC+$vOT;
						 $wcostoRealActual=$wMT+$wMO+$wSC+$wOT;
	                     $pdf->Cell(16,4,formatoNumero2($costoRealActual,0),1,0,'R',0);
                         $TC_costoRealActual=$TC_costoRealActual+$costoRealActual;
						 $TG_costoRealActual=$TG_costoRealActual+$costoRealActual;
						 
                         // CANTIDAD 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fec."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $vCAN= $base8->GetRow($sql);
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_cantidad'],1),1,0,'R',0);
                         // CANTIDAD COPREQ ANTERIOR 
						 $sql="SELECT avance.avance_id,avance.avance_porcentaje,avance.avance_cantidad
                         FROM avance
                         WHERE avance.proyecto_codigo = $idProyecto AND 
                         avance.presupuestopartida_id = ".$resultS['presupuestopartida_id']." AND
                         avance.avance_fecha<='".$fecx."'
                         ORDER BY avance.avance_id DESC LIMIT 1";
 						 $wCAN= $base8->GetRow($sql);
						 
						 
						 
						 // PRECIO UNITARIO
						 if($vCAN['avance_cantidad']>0)
						 {
						   $PrecioUnitario=$costoRealActual/$vCAN['avance_cantidad'];
						 }
						 else
						 {
						   $PrecioUnitario=0;
						 }
	                     $pdf->Cell(16,4,formatoNumero2($PrecioUnitario,0),1,0,'R',0);
						 
						 // PRECIO UNITARIO COPREQ ANTERIOR
						 if($wCAN['avance_cantidad']>0)
						 {
						   $wPrecioUnitario=$wcostoRealActual/$wCAN['avance_cantidad'];
						 }
						 else
						 {
						   $wPrecioUnitario=0;
						 }
						 
						 // AVANCE ACTUAL (%)
	                     $pdf->Cell(12,4,formatoNumero2($vCAN['avance_porcentaje'],1),1,0,'C',0);
	
	                     $pdf->Cell( 1,4,"",0,0,'C',0);

	                     // PRESUPUESTADO SEGUN AVANCE
						 $PresupuestadoSegunAvance=($sumaFinal*$vCAN['avance_porcentaje'])/100;
	                     // PRESUPUESTADO SEGUN AVANCE COPREQ ANTERIOR
						 $wPresupuestadoSegunAvance=($sumaFinal*$wCAN['avance_porcentaje'])/100;
						 
						 $pdf->Cell(19,4,formatoNumero2($PresupuestadoSegunAvance,0),1,0,'R',0);
						 $TC_PresupuestadoSegunAvance=$TC_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 $TG_PresupuestadoSegunAvance=$TG_PresupuestadoSegunAvance+$PresupuestadoSegunAvance;
						 
						 // DIFERENCIA ACTUAL
						 $DiferenciaActual=$costoRealActual-$PresupuestadoSegunAvance;
						 // DIFERENCIA ACTUAL COPREQ ANTERIOR
						 $wDiferenciaActual=$wcostoRealActual-$wPresupuestadoSegunAvance;
						 
						 $pdf->Cell(17,4,formatoNumero2($DiferenciaActual,0),1,0,'R',0);
						 $TC_DiferenciaActual=$TC_DiferenciaActual+$DiferenciaActual;
						 $TG_DiferenciaActual=$TG_DiferenciaActual+$DiferenciaActual;
						 
						 // PROYECTADO AL (1)
						 if($vCAN['avance_cantidad']>0)
						 {
						   if($costoRealActual>0){$Proyectado1=($PrecioUnitario*$vCAN['avance_cantidad']*100)/$vCAN['avance_porcentaje'];}else{$Proyectado1=$sumaFinal;}
						 }
						 else
						 {
						    if($costoRealActual==0){$Proyectado1=$sumaFinal;}else{$Proyectado1=0;}
						 }
						 $TC_Proyectado1=$TC_Proyectado1+$Proyectado1;
						 $TG_Proyectado1=$TG_Proyectado1+$Proyectado1;
						 $pdf->Cell(17,4,formatoNumero2($Proyectado1,0),1,0,'R',0);


						 // PROYECTADO AL (2)
						 if($wCAN['avance_cantidad']>0)
						 {
						   if($wcostoRealActual>0){$Proyectado2=($wPrecioUnitario*$wCAN['avance_cantidad']*100)/$wCAN['avance_porcentaje'];}else{$Proyectado2=$sumaFinal;}
						 }
						 else
						 {
						    if($wcostoRealActual==0){$Proyectado2=$sumaFinal;}else{$Proyectado2=0;}
						 }
						 $TC_Proyectado2=$TC_Proyectado2+$Proyectado2;
						 $TG_Proyectado2=$TG_Proyectado2+$Proyectado2;
						 $pdf->Cell(17,4,formatoNumero2($Proyectado2,0),1,0,'R',0);
						 
						 $Diferencia=$Proyectado2-$Proyectado1;
						 $TC_Diferencia=$TC_Diferencia+$Diferencia;
						 $TG_Diferencia=$TG_Diferencia+$Diferencia;
						 
						 $pdf->Cell(17,4,formatoNumero2($Diferencia,0),1,0,'R',0);
						 
						 $pdf->Ln();

		                 //cambio de colores de las filas
		
						 $y++;
						 $finales=$finales+$valorUnitario;
						 $sumasfinales=$sumasfinales+$sumaFinal;
						 $sumasfinales2=$sumasfinales2+$sumaFinal;		
		     }
     				
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
 
$pdf->SetFont("Arial","B",6);
$pdf->Ln(2);

// TOTALES DE CAPITULO
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL CAPITULO",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales,0),1,0,'R',0);

$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vMO,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vSC,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_vOT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TC_costoRealActual,0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);

$TC_AvanceActual=($TC_PresupuestadoSegunAvance/$sumasfinales)*100;

$pdf->Cell(12,4,formatoNumero2($TC_AvanceActual,1),1,0,'C',0);

$pdf->Cell( 1,4,"",0,0,'C',0);

$pdf->Cell(19,4,formatoNumero2($TC_PresupuestadoSegunAvance,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_DiferenciaActual,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado1,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Proyectado2,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TC_Diferencia,0),1,0,'R',0);



$TC_vMT=0;$TC_vMO=0;$TC_vSC=0;$TC_vOT=0;$TC_costoRealActual=0;$TC_PresupuestadoSegunAvance=0;
$TC_DiferenciaActual=0;$TC_Proyectado1=0;$TC_Proyectado2=0;$TC_Diferencia=0;


$pdf->Ln();
    
}

$pdf->Ln(2);
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL GENERAL",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales2,2),1,0,'R',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMO,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vSC,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vOT,0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_costoRealActual,0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);
$TG_AvanceActual=($TG_PresupuestadoSegunAvance/$sumasfinales2)*100;

$pdf->Cell(12,4,formatoNumero2($TG_AvanceActual,1),1,0,'C',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(19,4,formatoNumero2($TG_PresupuestadoSegunAvance,0),1,0,'R',0);
$pdf->Cell(17,4,"",0,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado1,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado2,0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Diferencia,0),1,0,'R',0);
$pdf->Ln(8);
$pdf->Cell( 6,4,"",0,0,'L',0);$pdf->Cell(60,4,"TOTAL GENERAL EN U.F. (".$press['presupuesto_uf'].")",1,0,'R',0);
$pdf->Cell( 6,4,"",0,0,'C',0);
$pdf->Cell(12,4,"",0,0,'R',0);
$pdf->Cell(33,4,formatoNumero2($sumasfinales2/$press['presupuesto_uf'],2),1,0,'R',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMT/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vMO/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vSC/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_vOT/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(16,4,formatoNumero2($TG_costoRealActual/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(28,4,"",0,0,'R',0);
$pdf->Cell(12,4,formatoNumero2($TG_AvanceActual,1),1,0,'C',0);
$pdf->Cell( 1,4,"",0,0,'C',0);
$pdf->Cell(19,4,formatoNumero2($TG_PresupuestadoSegunAvance/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,"",0,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado1/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Proyectado2/$press['presupuesto_uf'],0),1,0,'R',0);
$pdf->Cell(17,4,formatoNumero2($TG_Diferencia/$press['presupuesto_uf'],0),1,0,'R',0);

$pdf->Ln();   

$pdf -> Output('COPREQ.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
