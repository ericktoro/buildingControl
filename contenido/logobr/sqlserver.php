<?php
//phpinfo();

$base11->debug= true;

$sql="SELECT DISTINCT
    cwcpbte.CpbAno, cwcpbte.CpbEst, cwmovim.AreaCod, cwmovim.PctCod, cwmovim.TtdCod, 
    cwmovim.NumDoc, cwmovim.CodAux, cwmovim.Cuota, cwmovim.MovFe, cwmovim.MovFv, 
    cwtauxi.ClaCli, cwtauxi.ClaPro, cwmovim.movnum,  
    sum(cwmovim.MOVDEBE) AS MovDEBE, sum(cwmovim.MOVHABER) AS MovHABER, 
    sum(cwmovim.MOVDEBEMA) AS MovDEBEMA, sum(cwmovim.MOVHABERMA) AS MovHABERMA, 
    SUM(DISTINCT CWDocSaldos.DEBE) AS DEBE, SUM(DISTINCT CWDocSaldos.HABER) AS HABER, 
    SUM(DISTINCT CWDocSaldos.DEBEMA) AS DEBEMA, SUM(DISTINCT CWDocSaldos.HABERMA) AS HABERMA,  
    cwmovim.MonCod, cwmovim.dlicoint_aperturas  
FROM 
    (((cwcpbte INNER JOIN cwmovim ON (cwcpbte.CpbNum = cwmovim.CpbNum) AND (cwcpbte.CpbAno = cwmovim.CpbAno)) 
    INNER JOIN cwparam ON cwcpbte.CpbAno >= cwparam.PpcAno) 
    INNER JOIN cwtauxi ON cwmovim.CodAux = cwtauxi.CodAux) 
    INNER JOIN CWDocSaldos ON (cwmovim.Cuota = CWDocSaldos.CuotaRef) AND (cwmovim.TtdCod = CWDocSaldos.MovTipDocRef) 
    AND (cwmovim.NumDoc = CWDocSaldos.MovNumDocRef) AND (cwmovim.CodAux = CWDocSaldos.CodAux) AND (cwmovim.PctCod = CWDocSaldos.PctCod) 
WHERE 
    (cwcpbte.CpbEst = 'V') 
    AND (cwmovim.TtdCod = cwmovim.MovTipDocRef) 
    AND (cwmovim.NumDoc = cwmovim.MovNumDocRef) 
    AND (cwmovim.Cuota = cwmovim.CuotaRef) 
    AND (cwmovim.TtdCod <> '00') 
    AND (cwmovim.TtdCod <> '') 
    AND (    (cwparam.PpcMes = '01') 
    OR  (cwparam.PpcMes > '01' 
    AND (  (cwcpbte.cpbnum = '00000000' 
    AND cwcpbte.CpbAno  = cwparam.PpcAno) 
    OR (
    (cwcpbte.CpbAno  = cwparam.PpcAno AND cwcpbte.CpbMes >= cwparam.PpcMes) OR (cwcpbte.CpbAno > cwparam.PpcAno 
    AND cwcpbte.CpbMes < cwparam.PpcMes) ))))
GROUP BY 
    cwmovim.CodAux, cwmovim.PctCod, cwmovim.TtdCod, cwmovim.NumDoc, 
    cwmovim.Cuota, cwmovim.MovFe, cwmovim.MovFv, 
    cwmovim.MonCod, cwcpbte.CpbAno, cwcpbte.CpbEst, cwmovim.AreaCod, 
    cwtauxi.ClaCli, cwtauxi.ClaPro, cwmovim.movnum, cwmovim.dlicoint_aperturas";

//print $sql;
//$resultado= $db->Execute($sql);	
//$cuenta_registros=$resultado->RecordCount();

$results= $base11->GetArray($sql);			 
 
			 
$contenido.='<table width="97%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse no-arrow rowstyle-alt colstyle-alt paginate-10 max-pages-7" >
               <thead>
               <tr>
				  <th class="sortable-text" width="25%" >Nombres</th>
                  <th class="sortable-text" width="30%">E-Mail</th>
				  <th class="sortable-text" width="15%">Usuario</th>
				  <th class="sortable-text" width="15%">Nivel</th>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$contenido.=' <tr class="alt" height="25">
                   <td class="sized1">'.$result['CodAux'].' </td>
                   <td class="sized1">'.$result['HABER'] .' </td>
				   <td class="sized1">'.$result['DEBE'].' </td>
				   <td class="sized1">'.$result['NumDoc'].' </td>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="4" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>';	

?>