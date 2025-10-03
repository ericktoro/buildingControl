<?

include("../../lib/config.php");

$fechaActualEng = '2012-05-31';
$fechaComprobante=date("M j Y ");	
$mesComprobante=date("m");
	

$sql="  SELECT 
		  movimientobodega.movimientobodega_id,
		  movimientobodega.tipomovimiento_id,
		  movimientobodega.movimientobodega_digitacion,
		  movimientobodega.movimientobodega_fecha,
		  movimientobodega.documento_id,
		  movimientobodega.movimientobodega_foliodoc,
		  movimientobodega.usuario_id,
		  movimientobodega.ordencompra_id,
		  movimientobodega.proyecto_id,
		  movimientobodega.proyecto_obraid,
		  movimientobodega.movimientobodega_estado,
		  movimientobodegadetalle.movimientobodegadetalle_id,
		  movimientobodegadetalle.movimientobodega_id,
		  movimientobodegadetalle.recurso_id,
		  movimientobodegadetalle.umedida_idbase,
		  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
		  movimientobodegadetalle.umedida_id,
		  movimientobodegadetalle.movimientobodegadetalle_cantidad,
		  movimientobodegadetalle.movimientobodegadetalle_punitario,
		  movimientobodegadetalle.moneda_id,
		  movimientobodegadetalle.movimientobodegadetalle_estado,
		  movimientobodegadetalle.partida_id,
		  movimientobodegadetalle.movimientobodegadetalle_equivalencia,
		  movimientobodega.proveedor_id,
		  movimientobodega.proyecto_destinoid,
		  GESPRO.proyecto.proyecto_basesoftland,
		  `logistica`.`proveedor`.proveedor_nombre,
		  logistica.proveedor.proveedor_rut
		FROM
		  movimientobodegadetalle
		  INNER JOIN movimientobodega ON (movimientobodegadetalle.movimientobodega_id = movimientobodega.movimientobodega_id)
		  INNER JOIN GESPRO.proyecto ON (movimientobodega.proyecto_id = GESPRO.proyecto.proyecto_codigo)
		  LEFT OUTER JOIN `logistica`.`proveedor` ON (movimientobodega.proveedor_id = `logistica`.`proveedor`.proveedor_id)
		WHERE
		  movimientobodega.movimientobodega_estado = 3 AND
		  movimientobodega.ordencompra_id > 0 ";
$resultados = $base8->GetArray($sql);
//$base8->debug=true;
//print $sql;
foreach($resultados as $resultado){
	    print 'ddd'.$resultado["movimientobodega_id"];
	/*
		$base13->StartTrans();
			
	   // $baseDatosSoftland=$base6->GetOne("SELECT proyecto_basesoftland FROM proyecto WHERE proyectocodigo= ".$resultado["proyecto_id"]);
		$baseDatosSoftland='MAECONPRUEBA';
		$base13->Execute("USE ".$baseDatosSoftland);	
	
		print $base13;
	    $anoActual=$base13->GetOne("SELECT ppcano FROM softland.cwparam");
		$ultimoComprobante= str_pad(($base13->GetOne("SELECT MAX(CpbNum) FROM softland.cwcpbte WHERE CpbAno=$anoActual ")+1), 8, "0", STR_PAD_LEFT); 

        ////////////////////////////////////////////////////////////COMPROBANTE///////////////////////////////////////////////////////////////
	
		$query="INSERT INTO  softland.cwcpbte  (CpbAno,CpbNum,AreaCod,CpbFec,CpbMes,CpbEst,CpbTip,CpbNui,CpbImp,CpbCon,Sistema,Proceso,Usuario,CpbNormaIFRS,CpbNormaTrib,CPBGLO) 
				VALUES ('$anoActual','$ultimoComprobante','001','$fechaComprobante','$mesComprobante','V','T','$ultimoComprobante','N','S','CW','Comprobante','SyS','S','S','ING. MAT. A BODEGA GD N° ".$resultado["movimientobodega_foliodoc"]." OC N° ".$resultado["ordencompra_id"]." PROVEEDOR ".$resultado["proveedor_nombre"]."');";
		$base13->Execute($query);
		
		$ultimoMovimientoComprobante=$base13->GetOne("SELECT MAX(MovNum) FROM softland.cwmovim WHERE CpbAno=$anoActual and CpbNum=$ultimoComprobante");
		$ultimoMovimientoComprobante=($ultimoMovimientoComprobante>0)? $ultimoMovimientoComprobante+1: 0;
		
		
		//////////////////////////////////////////////////////////// MOVIMIENTOS //////////////////////////////////////////////////////////////		
		
		$query="INSERT INTO  softland.cwmovim (CpbAno,CpbNum,MovNum,AreaCod,PctCod,CpbFec,CpbMes,CvCod,VendCod,UbicCod,CajCod,IfCod,MovIfCant,DgaCod,MovDgCant,CcCod,TipDocCb,NumDocCb,CodAux,TtdCod,NumDoc,MovFe,MovFv,MovTipDocRef,MovNumDocRef,MonCod,FecPag,CpbNormaIFRS,CpbNormaTrib,MovDebe,MovDebeMa,MovHaber,MovHaberMa,MovAEquiv,MovEquiv,MovGlosa) 
				VALUES ('$anoActual','$ultimoComprobante',$ultimoMovimientoComprobante,'001','".$resultado["movimientobodega_foliodoc"]."','$fechaComprobante','$mesComprobante','000','0000','000','0000000000','000',0.000000000000000e+000,'00000000',0.000000000000000e+000,'168','1-1-08-010','','','CC','','$fechaComprobante','$fechaComprobante',','','01','$fechaComprobante','S','S',".round(500000).",".round(500000).",0,0,'S',1.000000000000000e+000, 'ING. MAT. A BOD GD N° ".$resultado["movimientobodega_foliodoc"]." NOMBRE ".$resultado["proveedor_nombre"]."');";	
		$base13->Execute($query);
	//	print $query;
	//	print '<br>'.$query;
		if ($base13->HasFailedTrans()) $errores.='- La cuenta contable 1-1-08-010 no existe para esta empresa <br>';
		
		$ultimoMovimientoComprobante=$base13->GetOne("SELECT MAX(MovNum) FROM softland.cwmovim WHERE CpbAno=$anoActual and CpbNum=$ultimoComprobante")+1;
		
		$query="INSERT INTO  softland.cwmovim (CpbAno,CpbNum,MovNum,AreaCod,PctCod,CpbFec,CpbMes,CvCod,VendCod,UbicCod,CajCod,IfCod,MovIfCant,DgaCod,MovDgCant,CcCod,TipDocCb,NumDocCb,CodAux,TtdCod,NumDoc,MovFe,MovFv,MovTipDocRef,MovNumDocRef,MonCod,FecPag,CpbNormaIFRS,CpbNormaTrib,MovDebe,MovDebeMa,MovHaber,MovHaberMa,MovAEquiv,MovEquiv,MovGlosa) 
				VALUES ('$anoActual','$ultimoComprobante',$ultimoMovimientoComprobante,'001','".$resultado["movimientobodega_foliodoc"]."','$fechaComprobante','$mesComprobante','000','0000','000','0000000000','000',0.000000000000000e+000,'00000000',0.000000000000000e+000,'168','1-1-08-010','00',0.000000000000000e+000,'".$resultado["proveedor_rut"]."','OC','$periodo','$fechaComprobante','$fechaComprobante','OC','".$resultado["ordencompra_id"]."','01','$fechaComprobante','S','S',0,0,".round(500000).",".round(500000).",'S',1.000000000000000e+000, 'ING. MAT. A BOD GD N° ".$resultado["movimientobodega_foliodoc"]." NOMBRE ".$resultado["proveedor_nombre"]."');";	
		$base13->Execute($query);
		//print '<br>'.$query;
		if ($base13->HasFailedTrans()) $errores.='- La cuenta contable 1-1-08-010 no existe para esta empresa <br>';

		$comprobantesCreados.="- ".$ultimoComprobante."<br>";
		$base13->CompleteTrans();	
		$x++;



 $sql="UPDATE movimientobodega SET movimientobodega_estado= 5 where movimientobodega_id = $idMovimientoBodega";
 //$base8->Execute($sql);
	*/
}

if($errores) echo '<center><h3>'.$errores.'';
else echo "<center><h3>Proceso terminado con exito se crearon los siguientes comprobantes<br>$comprobantesCreados</h3></center>";
		
?>