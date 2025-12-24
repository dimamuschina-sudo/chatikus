<? // автор -=ШАХТЕР=-  http://waphp.ru

require'includes.php';
$align='left';
aut();
who_add(0,'enter');

switch($mod) {
default:
$title='Музыка пользователей';
head();

echo '<a href="'.H.'audio'.$v_us['id'].'">Моя музыка</a><dt></dt><br/>';

$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from audio "),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from audio  order by time desc LIMIT $start, $max");
if ($k_post == 0)echo 'Музыки пока нет...<br />';
$post_k=$start+1;


while($a = @mysql_fetch_assoc($r)){
echo '<img src="/img/enter/file_mp3.gif" alt=""> <a href="'.H.'audio'.$a['user_id'].'_'.$a['id'].'">'.$a['name'].'</a>
<br />'.$a['kom'].'<br />
<small>Добавлен: '.times($a['time']).'</small><br/>';
echo '<dt></dt>';
}

if ($k_page>1){
echo '<dl><dt></dt></dl>';
str(''.H.'audios?',$k_page,$page);
echo '<br /><dl><dt></dt></dl><br />';
}

break;

case '24':
$title='Музыка за сутки';
head();

echo '<a href="'.H.'audio'.$v_us['id'].'">Моя музыка</a><dt></dt><br/>';

$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from `audio` WHERE `time` > '".($time-(3600*24*1))."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from audio WHERE `time` > '".($time-(3600*24*1))."' order by time desc LIMIT $start, $max");
if ($k_post == 0)echo '<br />За сутки не добавлено ни одной мелодии.<br />';
$post_k=$start+1;

while($a = @mysql_fetch_assoc($r)){
echo '<img src="/img/enter/file_mp3.gif" alt=""> <a href="'.H.'audio'.$a['user_id'].'_'.$a['id'].'">'.$a['name'].'</a>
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
if ($mod)echo gb.'<a href="?">Музыка</a>'.div;
else echo gb.'<a href="?mod=24">Музыка за сутки</a>'.div;
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>