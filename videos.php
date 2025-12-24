<?

require'includes.php';
$align='left';
aut();
who_add(0,'enter');

switch($mod) {
default:
$title='Видео пользователей';
head();

echo '<a href="'.H.'video'.$v_us['id'].'">Моё видео</a><dt></dt><br/>';

$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from video "),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from video  order by time desc LIMIT $start, $max");
if ($k_post == 0)echo 'Видео пока нет...<br />';
$post_k=$start+1;


while($a = @mysql_fetch_assoc($r)){
echo '<img src="/fo/ext/3gp.png" alt=""> <a href="'.H.'video'.$a['user_id'].'_'.$a['id'].'">'.$a['name'].'</a>
<br />'.$a['kom'].'<br />
<small>Добавлен: '.times($a['time']).'</small><br/>';
echo '<dt></dt>';
}

if ($k_page>1){
echo '<dl><dt></dt></dl>';
str(''.H.'videos?',$k_page,$page);
echo '<br /><dl><dt></dt></dl><br />';
}

break;

case '24':
$title='Видео за сутки';
head();

echo '<a href="'.H.'video'.$v_us['id'].'">Моё видео</a><dt></dt><br/>';


$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from `video` WHERE `time` > '".($time-(3600*24*1))."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from video WHERE `time` > '".($time-(3600*24*1))."' order by time desc LIMIT $start, $max");
if ($k_post == 0)echo '<br />За сутки не добавлено ни одного видео.<br />';
$post_k=$start+1;

while($a = @mysql_fetch_assoc($r)){
echo '<img src="/fo/ext/3gp.png" alt=""> <a href="'.H.'video'.$a['user_id'].'_'.$a['id'].'">'.$a['name'].'</a>
<br />'.$a['kom'].'<br />
<small>Добавлен: '.times($a['time']).'</small><br/>';
echo '<dt></dt>';
}

if ($k_page>1){
echo '<dl><dt></dt></dl>';
str('?mod=24&amp;',$k_page,$page);
echo '<br /><dl><dt></dt></dl><br />';
}
break;
}

echo '<br />';
if ($mod)echo gb.'<a href="?">Видео</a>'.div;
else echo gb.'<a href="?mod=24">Видео за сутки</a>'.div;
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>