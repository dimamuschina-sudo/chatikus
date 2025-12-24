<? // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';
$v_us['avr'] = 0;
$rm = intval($_GET['rm']);
if (empty($rm)) header ('Location: enter?'.SID);
$title='Меню Бара';
aut();
head();
who_add($rm,'room');
echo '<br />';

if (empty($act)){
echo '<br />';
if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from bar_cat"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from bar_cat order by pos LIMIT $start, $max");
if ($k_post == 0)echo 'Категорий нет<br />';
$post_k=$start+1;
while($a = mysql_fetch_assoc($r)){
$c = mysql_result(query("select count(*) from `barmen` where `cat`='".$a['id']."'"),0);
echo links.'<a href="?act=cat&amp;cat='.$a['id'].'&amp;rm='.$rm.'"><b>'.$a['name'].'</b></a> ('.$c.')'.div;
echo '<dl></dl>';

}

if ($k_page>1){
echo "<dl><dt></dt></dl>";
str('?&amp;rm='.$rm.'&amp;',$k_page,$page); // Вывод страниц
echo "<br /><dl><dt></dt></dl><br />";
}


}else if($act=='cat'){
$cat = check(intval($_GET['cat']));

if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from barmen WHERE `cat` = '$cat'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from barmen WHERE `cat` = '$cat' order by id LIMIT $start, $max");
if ($k_post == 0)echo 'Пусто<br />';
$post_k=$start+1;
while($a = mysql_fetch_assoc($r)){

echo links.'<img src="/bots/barmen/'.$a['img'].'" alt=""/> <b>'.$a['msg'].'</b> | '.$a['name'].' | '.$a['proc'].'% | '.($a['time']).' мин | '.$a['cena'].'постов'.div;
echo '<dl></dl>';

}

if ($k_page>1){
echo "<dl><dt></dt></dl>";
str('?act=cat&amp;cat='.$cat.'&amp;rm='.$rm.'&amp;',$k_page,$page); // Вывод страниц
echo "<br /><dl><dt></dt></dl><br />";
}

}


echo '<br />';
if($act)echo gb.'<a href="bar?rm='.$rm.'">Меню</a>'.div;
echo gb.'<a href="room?rm='.$rm.'">В чат </a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>