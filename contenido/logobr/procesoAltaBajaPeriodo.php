<?
    include("../../lib/config.php");

    $sql="SELECT altabaja_folio, proyecto_codigo FROM altabajaproyecto WHERE periodo_codigo = '01-2010'";
    $altasBajas = $base3->GetArray($sql);

      //$sql="UPDATE altabajaproyecto SET periodo_codigo = '01-2010'";
     // $base3->Execute($sql);
	 
	 $inicio=array("06-2009","07-2009","08-2009","09-2009","10-2009","11-2009","12-2009");
	 
	 foreach($altasBajas as $altabaja){
     	for($x=0;$x < 7;$x++){	 
	    
			 $sql="INSERT INTO altabajaproyecto VALUES(".$altabaja['altabaja_folio'].",".$altabaja['proyecto_codigo'].",'".$inicio[$x]."')";
			 $base3->Execute($sql);
		 	print '<br>'.$sql;
		}
     }
?>
