<?

require 'configuracoes.php';
require 'config/config.php';

// create link string that will be attached to each vehicle link
$linkstring = "&startitem=$startitem&startpage=$startpage&endpage=$endpage&RevendAuto=$RevendAuto&categoria=$categoria&marca=$marca&model=$model&condicao=$condicao";

// get info from database
$link = mysql_connect($dbhost, $dbuser, $dbpass);

$query = "SELECT updated FROM $dbvin ORDER BY updated DESC";
$result = mysql_db_query($dbname, $query, $link);
$result = mysql_fetch_array($result);
$date = date(' d \d\e M \d\e Y \à\s g:i a', $result[updated]);

$query = "SELECT COUNT(*) FROM $dbvin";
$result = mysql_db_query($dbname, $query, $link);
$result = mysql_fetch_array($result);
$count = $result[0];

$result = mysql_db_query($dbname, "SELECT email, phone FROM $dbcfg", $link);
$contact = mysql_fetch_array($result);

mysql_close($link);

// build search query string if neccessary
if($categoria || $marca || $model || $condicao) {
	// build query string
	$query = "SELECT * FROM $dbvin WHERE";
	if($categoria) { $query .= " categoria='$categoria' AND"; }
	if($marca) { $query .= " marca='$marca' AND"; }
	if($model) { $query .= " model LIKE '%$model%' AND"; }
	if($condicao) { $query .= " condicao='$condicao'"; }
	// trim extra AND if neccessary
	if(substr($query, strlen($query)-4, 4) == ' AND') {	$query = substr($query, 0, strlen($query)-4); }
} else {
	$query = "SELECT * FROM $dbvin";
}

// get number of results
$link = mysql_connect($dbhost, $dbuser, $dbpass);
$result = mysql_db_query($dbname, $query, $link);
if(mysql_num_rows($result)) { $numitems = mysql_num_rows($result); }
else { $numitems = 0; }
mysql_close($link);
?>
<?php
	if(isset($_POST["enviar"])){
		$nome = $_POST["nome"];
		$cidade = $_POST["cidade"];
		$estado = $_POST["estado"];
		$telefone = "(".$_POST["ddd"].") - ".$_POST["telres"];
		$email = $_POST["email"];
		$select = $_POST["select"];
		$mesn = $_POST["mesn"];
		
		$texto = '
E-mail enviado pelo cadastro do site Pimentel Motos
__________________________________________

Data: '.date("d/m/Y").'
Hora: '.date("H:i:s").'
__________________________________________

DADOS PESSOAIS

Nome completo: '.$nome.'
Email: '.$email.'
Cidade: '.$cidade.'
Estado: '.$estado.'
Telefone: '.$telefone.'

FALE SOBRE
Selecionado: '.$select.'

MENSAGEM
'.$mesn;

			if(mail("jujuh_jc@hotmail.com","Contato Paladar",$texto,"From:$email")){
				echo "<script>alert(\"Cadastro efetuado com sucesso.\");</script>";
			}				
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<style type="text/css">
<!--
body {
	background-color: #802A14;
}
.style3 {color: #FFFFFF}
.style5 {
	font-family: Verdana;
	font-size: 10px;
}
.style6 {font-size: 12px}
.style7 {
	font-family: Verdana;
	font-size: 12px;
}
-->
</style></head>

<body style="text-align:center; top:0; vertical-align:top;"> 
	<table style="text-align:center; vertical-align:top; top:0;" cellpadding="0" cellspacing="0" border="0" width="780">
	<tr>
	<td>


  <embed src="Topo.swf" quality="high" pluginspage="http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash" type="application/x-shockwave-flash" width="780" height="290"></embed>
<!-- Tabela do Flash -->
            
            
          
    </td>
	</tr>


    <tr>
	<td width="100%">
<!-- MENU LATERAL-->
        <table width="776" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffe2c8" style="padding-top:10px;"> 
	  	<tr>
	    <td style="width:250px; background-image:url(empresa.gif); padding-top: 12px; background-position:top; background-repeat:no-repeat; vertical-align:top; border-right: solid 1px #802a14;">
        	<p style="font-family:Verdana; font-size: 22px; font-weight:bold; color:#fdc800; text-align:left; padding-left: 40px;">Empresa</p><br />
            <p style="font-family:Verdana; font-size: 13px; color:#000000; text-align:left; padding-left: 45px; padding-right: 45px;">A Paladar, por ser uma empresa familiar, se orgulha de trazer mais qualidade de vida aos seus clientes oferecendo um produto com a qualidade que você merece e o sabor que você nunca mais vai esquecer.<br/><b>Irresistível à sua mesa.</b></p>
            <br />
          <hr width="80%" />
          <div align="center"><img src="faleconosco.gif" width="221" height="120" />
              <br />
          </div></td>
        <TD style="vertical-align:top;">
        
        
        	<table border="0" cellpadding="0" cellspacing="0">
        	<tr>
            <td style=" top:0px; vertical-align:top; left:0px; padding-left:10px; padding-top:10px; text-align:left;">

<!-- FORMULÁRIO PARA ENVIO -->

                  <table width="400" height="248" border="0" align="center">
                    <tr>
                      <td width="18%" height="20" class="text"><span class="style30 style5 style6">Nome:</span></td>
                      <td valign="top"><input name="nome" type="text" class="buscador" size="58" maxlength="80">
                      </td>
                    </tr>
                    <tr>
                      <td height="20" class="text"><span class="style30 style7">Cidade:</span></td>
                      <td valign="top"><input name="cidade" type="text" class="buscador" size="58" maxlength="25"></td>
                    </tr>
                    <tr>
                      <td height="21" class="text"><span class="style30 style7">Estado:</span></td>
                      <td valign="top"><font face="Arial, Helvetica, sans-serif"><b><font size="2" color="#000099">
                        <select class="style7" name="estado">
                          <option value="">
                          <option value='AC'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">AC </font></b>
                          <option value='AL'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">AL </font></b>
                          <option value='AP'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">AP </font></b>
                          <option value='AM'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">AM </font></b>
                          <option value='BA'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">BA </font></b>
                          <option value='CE'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">CE </font></b>
                          <option value='DF'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">DF </font></b>
                          <option value='ES'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">ES </font></b>
                          <option value='GO'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">GO </font></b>
                          <option value='MT'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">MT </font></b>
                          <option value='MS'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">MS </font></b>
                          <option value='MA'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">MA </font></b>
                          <option value='MG'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">MG </font></b>
                          <option value='PA'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">PA </font></b>
                          <option value='PB'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">PB </font></b>
                          <option value='PR'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">PR </font></b>
                          <option value='PE'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">PE </font></b>
                          <option value='PI'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">PI </font></b>
                          <option value='RJ'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">RJ </font></b>
                          <option value='RN'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">RN </font></b>
                          <option value='RS'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">RS </font></b>
                          <option value='RD'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">RD </font></b>
                          <option value='RR'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">RR </font></b>
                          <option value='SC'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">SC </font></b>
                          <option value='SP'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">SP </font></b>
                          <option value='SE'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">SE </font></b>
                          <option value='TO'><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">TO </font></b>
                        </select>
                      </font></b></font> </td>
                    </tr>
                    <tr>
                      <td height="20" class="text"><span class="style30 style7">Telefone:</span></td>
                      <td valign="top"><b><font face="Arial, Helvetica, sans-serif" size="2" color="#003399">
                        <input name="ddd" type="text" class="buscador" size="2" maxlength="2">
                        <font color="#FFFFFF">- </font>
                        <input name="telres" type="text" class="buscador" size="8" maxlength="8">
                      </font></b></td>
                    </tr>
                    <tr>
                      <td height="20" class="text"><span class="style30 style7">E 
                        mail:</span></td>
                      <td valign="top"><input name="email" type="text" class="buscador" size="58" maxlength="50"></td>
                    </tr>
                    <tr>
                      <td height="21" class="text"><span class="style30 style7">Fale 
                        sobre:</span></td>
                      <td valign="top"><font color="#FFFFFF" size="1" face="Verdana, Arial, Helvetica, sans-serif">
                        <select name="select" class="style7">
                          <option value="Coment&aacute;rios">Coment&aacute;rios</option>
                          <option value="Reclama&ccedil;&otilde;es">Reclama&ccedil;&otilde;es</option>
                          <option value="Sugest&otilde;es">Sugest&otilde;es</option>
                          <option value="Or&ccedil;amento">Or&ccedil;amento</option>
                        </select>
                      </font></td>
                    </tr>
                    <tr>
                      <td height="53" class="text"><span class="style30"><span class="style7">Menssagem</span>:</span></td>
                      <td valign="top"><textarea name="mesn" cols="43" rows="3" wrap="PHYSICAL" class="input1"></textarea>
                      </td>
                    </tr>
                    <tr>
                      <td height="23"><!--DWLayoutEmptyCell-->&nbsp;</td>
                      <td valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                      <input name="enviar" type="submit" class="buscador" id="enviar" value="Enviar">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input name="Submit2" type="reset" class="buscador" value="Limpar"></td>
                    </tr>
                    <tr>
                      <td height="30" colspan="2" align="center"><span class="text"><span class="style30"><strong><br>
                              <span class="style5">Produtos Paladar</span></strong></span><span class="style5"><br>
                        </span></span></td>
                    </tr>
                  </table>
              </form></td>
            </tr>
          </table>

<!-- FIM DO FORMULÁRIO -->

            </td>
            </tr>
            </table>  

        </tr>
		</table>
	</td>
	</tr>


    <tr> 
    <td style="background-image:url(rodape.gif); width:776px; height:80px; background-position:bottom; vertical-align:middle;">
      <table style=" font-family:Verdana; font-size:9px; height:80px; width:100%; vertical-align:middle;"><tr><td width="33%"></td><td width="33%"><div align="center" class="style3">Todos os direitos reservados.</div></td>
      <td width="33%"> <div align="right"><span class="style3">Site criado por: Êxito Publicidade</span>.</div></td></tr></table>
      </td>
    </tr>
            
</table>
	
</body>
</html>
 