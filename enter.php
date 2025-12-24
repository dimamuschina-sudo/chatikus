<? // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';
$align=$set['alignpr'];
$title='Прихожая-'.date("H:i", $time);
aut();
head();
who_add(0,'enter'); // Занисываем Кто онлайн...
require'includes/calendar.php';
if(isset($_GET['intim']))unset($_SESSION['inps']);
if(isset($_SESSION['love']))unset($_SESSION['love']);
if ($v_us['level']>6)echo '<a href="admin/">Админка</a><br/><br />';

// Супер вывод меню :)
$m = query("SELECT * FROM `enter_menu` ORDER BY `pos` ASC");
while ($menu = mysql_fetch_assoc($m)) {
// Если это блок ссылок, но не блок с комнатами
if($menu['tip']==0&&$menu['link']!='rooms_b'&&$menu['link']!='osn_b'){echo menu.''.menu($menu['link'],'img').'<b>'.menu($menu['link']).'</b>'.div;
// Блок комнат
}else if($menu['tip']==0&&$menu['link']=='rooms_b'&&$menu['link']!='osn_b'){echo menu.''.menu($menu['link'],'img').'<b>'.menu($menu['link']).'</b>'.div;

$rooms = query("SELECT * FROM `rooms` WHERE tip = 0 ORDER BY `pos` ASC");
if(mysql_num_rows($rooms)!=0){
while($room = mysql_fetch_assoc($rooms)){

if ($room['sartir']==1)echo ''.menu('rooms','img').'<a href="room?rm='.$room['rm'].'&amp;sartir">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';
else if ($room['intim']==1)echo ''.menu('rooms','img').'<a href="room?rm='.$room['rm'].'&amp;intim">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';
else if ($room['level']<=$v_us['level'])echo ''.menu('rooms','img').'<a href="room?rm='.$room['rm'].'">'.$room['name'].'</a>('.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "room" and `rm` = "'.$room['rm'].'"'),0).')<br />';}

}else{
echo 'Комнат нет пока...<br />';
}
// Основное меню
}else if($menu['tip']==0&&$menu['link']=='osn_b'){
echo menu.''.menu($menu['link'],'img').'<b>'.menu($menu['link']).'</b>'.div;

$pr_n = mysql_result(query("select count(*) as num from privat where to_id = '".$v_us['id']."' and `readin` = '0'"),0);
if ($pr_n>0)echo '<img src="img/new.gif" alt="*"/> <b><a href="my/privat?mod=in">Сообщения('.$pr_n.')</a></b><br />';

}else if($menu['tip']==1&&$menu['link']!='rooms'&&$menu['link']!='love/index'&&$menu['link']!='oforum/index'){echo ''.menu($menu['link'],'img').'<a href="'.$menu['link'].'">'.menu($menu['link']).'</a> '.menu_count($menu['link']).'<br/>';
}else if($menu['tip']==1&&$menu['link']!='rooms'&&$menu['link']!='love/index'&&$menu['link']=='oforum/index'){
if($set['oforum']==1)echo ''.menu($menu['link'],'img').'<a href="'.$menu['link'].'">'.menu($menu['link']).'</a> '.menu_count($menu['link']).'<br/>';
}else if($menu['tip']==1&&$menu['link']=='love/index'){
echo ''.menu($menu['link'],'img').'<a href="'.$menu['link'].'">'.menu($menu['link']).'</a> '.menu_count($menu['link']).'<br/>';
$pr_n = mysql_result(query("select count(*) as num from love_msg where to_id = '".$v_us['id']."' and `readin` = '0'"),0);
if ($pr_n>0){
if ($pr_n==1)echo '<img src="/img/new.gif" alt="*"/> <b><a href="love/messages">'.$pr_n.' новое сообщение</a></b><br />';
else if ($pr_n>1&&$pr_n<5) echo '<img src="/img/new.gif" alt="*"/> <b><a href="love/messages">'.$pr_n.' новых сообщения</a></b><br />';
else if ($pr_n>5) echo '<img src="/img/new.gif" alt="*"/> <b><a href="love/messages">'.$pr_n.' новых сообщений</a></b><br />';
}
}
}



echo '<br /><b>В прихожей: <a href="in_enter">'.mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "enter"'),0).'</a></b><br/>';


echo gb.'<b><a href="exit">Выход из ника</a></b>'.div;
echo gb.'<a href="http://'.$set["link"].'">'.$set["link_name"].'</a>'.div;
echo '<br />';

foot();  // автор -=ШАХТЕР=-  http://waphp.ru

?>