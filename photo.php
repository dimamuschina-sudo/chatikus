<?php // автор -=ШАХТЕР=-  http://waphp.ru

require'includes.php';
$align='left';

if (!ctype_digit($_GET['nk'])){header('Location: index?'.SID);die;}
$nk = intval($_GET['nk']);
$inf = mysql_fetch_assoc (query ("Select * from users WHERE   id='".$nk."'"));

if (mysql_affected_rows() == 0){
$align='left';
$title='Анкета Знакомств';
head();
echo "Юзер не найден. Возможно пользователь не участвует в знакомствах или удалён.<br/>";
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
}
if ($inf['id']!=$v_us['id'])query ("INSERT INTO oko (user_id,who_id,msg,time) VALUES ('$inf[id]','$v_us[id]','".check('Смотрит ваше Фото')."','$time')");

$title='Фото '.$inf[user];
aut();
head();
who_add(0,'enter');

echo '<a href="'.H.$inf['photo'].'"><img src="'.H.'photo_img?'.$inf['id'].'" alt="Фото"/></a><br /><a href="'.H.$inf['photo'].'">Скачать фото</a><br />';

if (isset($_GET['vote'])){
if ($v_us['posts']<$set['posts_vph'])echo '<b>Голосовать можно с '.$set['posts_vph'].' постов!</b><br />';
else{
if ($inf[id]==$v_us[id])echo '<b>За своё фото вы не можете голосовать!</b><br />';
else{
query ("Select * from vote_photo WHERE  user_id='".$inf[id]."' and vote_id='".$v_us[id]."'");
if (mysql_affected_rows()!=0){
echo $fs1;
echo "Вы уже голосовали за <b>".$inf[user]."</b>! Голос не принят.<br/>";
echo $fs2;
} else {
query ("INSERT INTO vote_photo (user_id,vote_id,znak) VALUES ('$inf[id]','$v_us[id]','".intval($_GET['vote'])."')");
header ('Location: photo'.$inf['id'].'?'.SID);
}
}
}
}


$v0=mysql_result(query("select count(*) as num from vote_photo WHERE  user_id = '".$inf[id]."'"),0);
$v1=mysql_result(query("select count(*) as num from vote_photo WHERE  user_id = '".$inf[id]."' and znak = '1'"),0);
$v2=mysql_result(query("select count(*) as num from vote_photo WHERE  user_id = '".$inf[id]."' and znak = '0'"),0);
query('UPDATE `users` SET `vote_photo` = "'.($v1-$v2).'" WHERE  `id` = "'.$inf[id].'" LIMIT 1');

echo '&#160;Рестинг фото: <b>'.($v1-$v2).'</b><br />
&#160;Голосов: <b>'.$v0.'</b><br />
&#160;Положительных: <b>'.$v1.'</b> ('.@round(100-(100/($v0/$v2))).' %)<br />
&#160;Отрицательных: <b>'.$v2.'</b> ('.@round(100-(100/($v0/$v1))).' %)<br />';

if ($v_us['posts']<$set['posts_vph'])echo '&#160;<b>Голосовать можно с '.$set['posts_vph'].' постов!</b><br />';
else{
if ($inf[id]!=$v_us[id])echo '&#160;&#160;&#160;&#160;&#160;<a href="'.H.'photo'.$inf['id'].'?vote=1"><img src="'.H.'img/plus.gif" alt="*"/> Плюс</a> | <a href="'.H.'photo'.$inf['id'].'?vote=0"> Минус<img src="'.H.'img/minus.gif" alt="*"/></a><br />';}


if ($err==1)echo '<b>Сообщение должно быть длиннее 3 символов!</b>';
if ($err==2)echo '<b>Вы не можете оставлять комментарии, т.к. находитесь в черном списке '.$inf[user].'.</b>';
echo '<br />';
if (empty($v_us['max'])) $v_us['max']=10;
$max = $v_us['max'];
$k_post=mysql_result(query("select count(*) as num from komm_photo WHERE  user_id = '".$inf['id']."'"),0);
$k_page=k_page($k_post,$max);
$page=page($k_page);
$start=$max*$page-$max;

$r = query ("Select * from komm_photo WHERE  user_id = '".$inf['id']."' order by time desc LIMIT $start, $max");
echo '<br />';
if (($max*$page)<$k_post) $maxi = $max*$page; else $maxi = $k_post;
echo menu.'<b>Комментарии к фото:</b>'.div.'показаны записи '.($start+1).'-'.$maxi.' из '.$k_post.'<br /><br />';
if ($k_post == 0)echo 'Комментариев пока нет...<br />';

$post_k=$start+1;
while($a = @mysql_fetch_assoc($r)){if($inf[id]==$v_us[id] || $v_us[level]>=5)$delk = '<a href="'.H.'photo'.$inf['id'].'?delk='.$a['id'].'">[X]</a>';
echo links.'<b>'.nik($a['mgs_id']).'</b> '.$delk.' ('.times($a['time']).')'.div;
echo '&#160;'.smiles(antir(antim(bbcode(br($a['msg'])))))."<br/>";
echo '<dl></dl>';
}
if ($k_page>1){
echo "<dl><dt></dt></dl>";
str(H.'photo'.$inf['id'].'?',$k_page,$page); // Вывод страниц
echo "<dl><dt></dt></dl>";
}

if (user_inf($inf[id],'pp_f_s')==2){echo '<br /><b>'.$inf['user'].'</b> запретил оставлять комментарии к его фото!<br />';
}else{
if (user_inf($inf[id],'pp_f_s')!=1 || friends($inf[id],$v_us['id'])==1){

if ($ver!='wml')echo '<form action="photo'.$inf['id'].'?'.SID.'" method="post">';
if ($ver=='wml')echo 'Ваш комментарий:<br /><input name="msg'.$ref.'" title="Text"/><br/>';
else echo 'Ваш комментарий:<br /><textarea cols="'.$v_us['pole2'].'" rows="'.$v_us['pole1'].'" name="msg" ></textarea><br/><br />';
if ($ver=='wml'){
echo '<anchor title="go">Добавить<go href="photo'.$inf['id'].'?'.SID.'" method="post">';
echo '<postfield name="msg" value="$msg'.$ref.'"/>
</go></anchor><br /><br />';
;
}else{
echo '<input type="submit" class="ibutton" value="Добавить"/></form><br /><br />';
}

}else{echo '<br />Писать комментарии могут только его друзья!<br />';}
}

if (isset($_POST['msg'])){if (strlen2($_POST['msg'])<3){header ('Location: photo'.$inf['id'].'?err=1&'.SID); exit;}
if (ignor(user_inf($inf[id]),$v_us['id'])==1){header ('Location: photo'.$inf['id'].'?err=2&'.SID);  exit;}

if (user_inf($inf['id'],'ph_notify')==1){if ($v_us['sex']==1)$sex = 'оставил'; else $sex = 'оставила';
$msg = 'Пользователь [b]'.$v_us['user'].'[/b] '.$sex.' комментарий к вашему [url=/photo'.$inf['id'].']фото[/url].';
query ("INSERT INTO privat (user,user_id,to_user,to_id,time,msg) VALUES ('$v_us_system','0','".user($inf['id'])."','".user_inf($inf['id'])."','$time','$msg')");


$msgmail = "".$v_us['user']." ".$sex." комментарий к вашему фото.\n Просмотреть запись можно на Вашей странице:\n http://".$_SERVER['HTTP_HOST']."/photo".$inf['id']." \n\n С уважением,
Администрация ".$_SERVER['HTTP_HOST']."\n_ _ _ _ _\n
Вы можете поменять настройки e-mail оповещений на странице:
http://".$_SERVER['HTTP_HOST']."/my/setting?mod=notify";
$mail=explode('|',user_inf($inf['id'],'mail'));
addmail($mail[0], $v_us['user'].' '.$sex.' комментарий к вашему фото', $msgmail);
}
if ($v_us['translit']==1)$_POST['msg'] = translit($_POST['msg']);query ("INSERT INTO komm_photo (user_id,mgs_id,msg,time) VALUES ('$inf[id]','$v_us[id]','".check($_POST['msg'])."','$time')");
posts_add();
header ('Location: photo'.$inf['id'].'?'.SID);

}

if (isset($_GET['delk'])){
if ($v_us[level]>=5){
query("DELETE FROM `komm_photo` WHERE  `id` = '".intval($_GET['delk'])."'");
}else{query("DELETE FROM `komm_photo` WHERE  `id` = '".intval($_GET['delk'])."' and user_id = '$v_us[id]'");
}
header ('Location: photo'.$inf['id'].'?'.SID);

}

echo '<br />';
echo gb.'<a href="'.H.'id'.$inf[id].'">В анкету</a>'.div;
echo gb.'<a href="'.H.'enter?">Прихожая</a>'.div;
foot();
?>