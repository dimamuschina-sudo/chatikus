<?
require'includes.php';
$v_us['avr'] = 0;

$title='Кто в '.$set['oroom_name'].'?';
aut();
head();
who_add(0,'oroom');


echo '<br />';
if ($ver=='xhtml')echo '<div style="margin-left:2%">';

$whos = query("SELECT * FROM `who` WHERE `room` = 'oroom' ORDER BY `time` DESC");
if(mysql_num_rows($whos)>1) $zp = ', '; else $zp = '';
while($who = mysql_fetch_assoc($whos)){
echo nik2($who['user']).$zp;
}
if(mysql_num_rows($whos)>0)echo '<br />';
if ($ver=='xhtml')echo '</div>';
echo '<br />';
echo gb.'<a href="oroom?">В чат </a>'.div;


foot();  // автор -=ШАХТЕР=-  http://waphp.ru
ob_end_flush();
?>