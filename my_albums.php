<?

require'includes.php';
$align='left';
$title="Фотоальбомы";
aut();
head();
who_add(0,'enter'); // Занисываем Кто онлайн...

$deler = isset ($_REQUEST['deler']) ? abs(intval(check($_REQUEST['deler']))) : false;
if($deler){
@query("delete from `foto_albom` WHERE  id='".$deler."' and user_id='".$v_us['id']."';");
$q = @query("SELECT * FROM `foto_add` WHERE  album='".$deler."' and user_id='".$v_us['id']."';");
while($d = mysql_fetch_assoc($q)){
$flag = unlink (H.'files/album/album_'.$d['album'].'_'.$d['id'].$d['format']);

}
@query("delete from `foto_add` WHERE  album='".$deler."' and user_id='".$v_us['id']."';");
}




echo '<a href="'.H.'new_album">Добавить альбом</a> | ';
echo '<a href="'.H.'add_foto">Добавить фото</a><br/>';

echo "<dl><dt></dt></dl>";

if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from foto_albom WHERE  user_id = '".$v_us['id']."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from foto_albom WHERE  user_id = '".$v_us['id']."' order by time_izm desc LIMIT $start, $max");
if ($k_post == 0)echo '<br />Албомов пока нет...<br />';
$post_k=$start+1;
while($a = @mysql_fetch_assoc($r)){


$foto=mysql_result(query("select count(*) as num from foto_add WHERE  album = '".$a['id']."'"),0);

echo '<img src="'.H.'img/foto.gif" alt=""/>
<a href="'.H.'album'.$v_us['id'].'_'.$a['id'].'">'.$a['name'].'</a>
[<a href="'.H.'new_album?album='.$a['id'].'">Изм.</a>]
[<a href="?deler='.$a['id'].'&amp;page='.$page.'">Удал.</a>]
<br />'.$a['kom'].'<br />
<small>файлов: '.$foto.' | просмотров: '.$a['prosm'].'<br />Создан: '.times($a['time_s']).' | Изменен: '.times($a['time_izm']).'</small><br/>';
echo '<dt></dt>';

}

if ($k_page>1){
echo '<dl><dt></dt></dl>';
str('my_albums?',$k_page,$page);
echo '<br /><dl><dt></dt></dl><br />';
}

echo '<br />';
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>