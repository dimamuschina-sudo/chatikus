<?php // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';
$align='left';

$title='Поиск';
aut();
head();
who_add(0,'enter');
echo '<br />';



if (empty($act)){
if ($ver!='wml')echo '<form action="search?act=search&amp;'.SID.'" method="post">';

echo 'Кого ищем?:<br /><input type="text" name="nick" title="Text"/><br/>';

echo 'Искать по:<br/>
<select name="mode">
<option value="nick">Нику/ID</option>
<option value="name">Имени</option>
<option value="surname">Фамилии</option>
<option value="country">Стране</option>
<option value="city">Городу</option>
<option value="school">Школе</option>
<option value="val">Месту работы</option>
<option value="info">О себе</option>
<option value="year">Год рождения</option>
</select><br/><br />';

if ($ver=='wml'){
echo '<anchor title="go">Искать<go href="search?act=search&amp;'.SID.'" method="post">';
echo '<postfield name="nick" value="$nick"/>
<postfield name="mode" value="$mode"/>
</go></anchor><br />';
;
}else{
echo '<input type="submit" class="ibutton" value="Искать"/></form><br /><br />';
}

}else{
$nick = check($_POST['nick']);
$mode = check($_POST['mode']);


if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];


if ($mode==nick) {
if (!ctype_digit($nick)) {
$ruser = rus_to_k($nick);

$k_post=mysql_result(query("select count(*) as num from users WHERE  ruser = '".$ruser."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from users WHERE  ruser = '".$ruser."' order by id LIMIT $start, $max");

} else {

$k_post=mysql_result(query("select count(*) as num from users WHERE  id = '".$nick."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from users WHERE  id = '".$nick."' order by id LIMIT $start, $max");

}

}else{$select = query("select * from users WHERE  `".$mode."` LIKE '%$nick%'");

$k_post=mysql_result(query("select count(*) as num from users WHERE  `".$mode."` LIKE '%$nick%'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from users WHERE  `".$mode."` LIKE '%$nick%' order by id LIMIT $start, $max");

}

if ($k_post == 0)echo 'Совпадений не нйдено...<br />';
$post_k=$start+1;
if ($k_post != 0)echo 'Найдено: '.$k_post.'';
echo "<dt></dt><br />";

while($a = @mysql_fetch_assoc($r)){
echo links.'<b>'.nik($a['id']).'</b>'.div;

echo '<dl></dl>';
}

if ($k_page>1){
echo "<dl><dt></dt></dl>";
str('perevod?mod='.$mod.'&amp;act=posts&amp;',$k_page,$page); // Вывод страниц
echo "<br /><dl><dt></dt></dl><br />";
}

}


echo '<br />';
echo gb.'<a href="index">Личный кабинет</a>'.div;
echo gb.'<a href="'.H.'enter?">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>