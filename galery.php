<? // автор -=ШАХТЕР=-  http://waphp.ru

require'includes.php';
$align='left';
$title='Фотогалерея чата';
aut();
head();
who_add(0,'enter');


if($_GET['desc']=='') $desc = 'desc';
else $desc = check($_GET['desc']);

if($_GET['sex']=='') $sex = '';
else $sex = check($_GET['sex']);

if($sex=='')echo 'Все|<a href="?sex=1">Парни</a>|<a href="?sex=0">Девушки</a>';
else if($sex==1)echo '<a href="?">Все</a>|Парни|<a href="?sex=0">Девушки</a>';
else if($sex==0)echo '<a href="?">Все</a>|<a href="?sex=1">Парни</a>|Девушки';

echo '<br />Порядок:';

$ar = array('asc-123','desc-321');
foreach($ar as $d){
list ($d,$n) = explode('-',$d);
if($desc!=$d)echo '<a href="?desc='.$d.'">'.$n.'</a>|';
else echo ''.$n.'|';
}
echo '<br />';

if($sex!='')$sexi = 'where sex = "'.$sex.'" and photo !=""';
else $sexi = 'where photo !=""';

if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from users ".$sexi.""),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from users ".$sexi." order by vote_photo ".$desc."  LIMIT $start, $max");
if ($k_post == 0)echo '<br />Список пуст...<br />';
else{
if (($max*$page)<$k_post) $maxi = $max*$page; else $maxi = $k_post;
echo 'показаны '.($start+1).'-'.$maxi.' из '.$k_post.'<br /><br />';
}
$post_k=$start+1;
while($a = @mysql_fetch_assoc($r)){

echo links.'<a href="'.H.'photo'.$a['id'].'"><img src="'.H.'photo_img?nk='.$a['id'].'&amp;W=50&amp;H=50" alt="Фото"/></a> '.user($a[id],1).' ('.$a['vote_photo'].' голосов)'.div;
echo '» <a href="'.H.'photo'.$a['id'].'">Голосовать</a><br />';
echo '<dl></dl>';

}

if ($k_page>1){
echo "<dl><dt></dt></dl>";
str('?desc='.$desc.'&amp;sex='.$sex.'&amp;',$k_page,$page); // Вывод страниц
echo "<br /><dl><dt></dt></dl><br />";
}

echo '<br />';
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>