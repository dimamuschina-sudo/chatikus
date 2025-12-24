<?
require'includes.php';
$align=$set['alignpr'];
$title='Посольства-'.date("H:i", $time);
aut();
head();
who_add(0,'enter'); // Занисываем Кто онлайн...

echo '<br />';

if(mysql_num_rows($rooms)!=0){
while($room = mysql_fetch_assoc($rooms)){if ($room['sartir']==1)echo '<a href="room?rm='.$room['rm'].'&amp;sartir">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';
else if ($room['intim']==1)echo '<a href="room?rm='.$room['rm'].'&amp;intim">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';
else if ($room['level']<=$v_us['level'])echo '<a href="room?rm='.$room['rm'].'">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';}

}else{
echo 'Посольств нет пока...<br />';
}


echo '<br />';
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru

?>