<? // автор -=ШАХТЕР=-  http://waphp.ru

require'includes.php';
$align='left';
$title='В прихожей-'.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "enter"'),0);
aut();
head();

who_add(0,'enter'); // Занисываем Кто онлайн...


echo '<br />';
if ($ver=='xhtml')echo '<div style="margin-left:2%">';

$whos = query("SELECT * FROM `who` WHERE `room` = 'enter' ORDER BY `time` DESC");
if(mysql_num_rows($whos)>1) $zp = ', '; else $zp = '';
while($who = mysql_fetch_assoc($whos)){
echo nik($who['user']).$zp;
}
if(mysql_num_rows($whos)>0)echo '<br />';
if ($ver=='xhtml')echo '</div>';
echo '<br />';
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>