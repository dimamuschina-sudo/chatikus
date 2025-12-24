<? // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';
$v_us['avr'] = 0;
$align='left';
$title='Сказать';
head();
aut();

if (!ctype_digit($_GET['rm'])){header('Location: index?'.SID);die;}
if (!ctype_digit($_GET['nk'])){header('Location: index?'.SID);die;}
$rm = intval($_GET['rm']);
$nk = intval($_GET['nk']);
who_add($rm,'room'); // Занисываем Кто онлайн...
query ("Select rm from rooms WHERE  rm='".$rm."';");
if (mysql_affected_rows() == 0){echo "Такой комнаты не существует!";foot();  // автор -=ШАХТЕР=-  http://waphp.ruexit;}


$select = @query ("Select * from users WHERE  id='".intval($nk)."'");



if (mysql_affected_rows() == 0){
echo "Юзер не найден. Возможно ник удалён.<br/>";
echo gb.'<a href="room?rm='.$rm.'">В чат </a>'.div;
foot();
exit;
}
$inf = mysql_fetch_assoc ($select);

if (ignor(user_inf($inf['id']),$v_us['id'])==1){echo 'Пользователь <b>'.$inf['user'].'</b> отправил вас в игнор!<br />';
echo gb.'<a href="room?rm='.$rm.'">В чат </a>'.div;
foot();
exit;
}

$usid = $inf["id"];
$nick = $inf["user"];
$usname = $inf["name"];
$birth = $inf["birth"];
$sex = $inf["sex"];
$city = $inf["city"];
$mail = $inf["mail"];
$site = $inf["site"];
$infa = $inf["infa"];
$icq = $inf["icq"];
$posts = $inf["posts"];
$credits = $inf["credits"];
$gposts = $inf["gposts"];
$status = $inf["status"];
$date = $inf["date"];
$op = $inf["op"];
$onl = $inf["onl"];
$mob = $inf["mob"];
$us_ip = $inf["user_ip"];
$us_soft = $inf["user_soft"];
$img = $inf["img"];
$nastroi = $inf["nastroi"];
$visit = $inf["visit"];
$room = $inf["room"];
$byeotv = $inf["byeotv"];
$number = $inf["number"];
$level = $inf["level"];
$fr = $inf["friends"];
$mysmile = $inf["mysmile"];
$votefoto = $inf["votefoto"];
$ign = $inf["ignor"];
$bee = $inf["site"];
$myavatar = $inf["myavatar"];
$version = $inf["version"];
$postmag = $inf["postmag"];
$alltraf = $inf["alltraf"];
$postsf = $inf["postsf"];
$idpass = $inf["pass"];
$rating = $inf["rating"];
$clan = $inf["clan"];
$myblogs = $inf["myblogs"];
$monets = $inf["money"];
$presentset = $inf["presentset"];



if ($credits>=0 && $credits<100) $victstatus="Ученик";
if ($credits>=100 && $credits<500) $victstatus="Студент";
if ($credits>=500 && $credits<1000) $victstatus="Бакалавр";
if ($credits>=1000 && $credits<2000) $victstatus="Магистр";
if ($credits>=2000 && $credits<5000) $victstatus="Кандидат в доктора";
if ($credits>=5000 && $credits<7000) $victstatus="Доктор наук";
if ($credits>=7000) $victstatus="Учитель НеЗнайки =)";


$levelselect = @query ("Select * from levels WHERE  level='".$level."'");
$levels = @mysql_fetch_assoc($levelselect);
$levname = $levels["name"];


echo "Сообщение для <b>".$nick."</b><br/>";



if ($ver!='wml')echo '<form action="tell?rm='.$rm.'&amp;act=add&amp;nk='.$nk.'&amp;'.SID.'" method="post">';
if ($ver=='wml')echo '<br/><input name="msg'.$ref.'" maxlength="512" title="Text"/><br/>';
else echo '<br/><input type="text" name="msg" maxlength="512" title="Text"/><br/>';

echo "<select name=\"prvt\">";
echo "<option value=\"0\">Всем</option>";
echo "<option value=\"1\">Приватно</option>";
echo "</select><br/>";

if ($v_us['dd']!=0){
if ($v_us['level']>=4){
echo '<select name="dd">
<option value="0" selected="selected">Шрифт</option>
<option value="1">Наклонный</option>';
if ($v_us['level']>=5) echo '<option value="2">Подчёркнутый</option>';
if ($v_us['level']>=6) echo '<option value="3">Накл. и подч.</option>';
if ($v_us['level']>=6) echo '<option value="4">Жирный</option>';
if ($v_us['level']>=7) echo '<option value="5">Жирн. и подч.</option>';
if ($v_us['level']>=7) echo '<option value="6">Огромный</option>';
echo '</select><br />';
}
}
if ($v_us['emo']!=0){
echo '<select name="emo">
<option value="0" selected="selected">Эмоции</option>
<option value="1">Радостно</option>
<option value="2">Печально</option>
<option value="3">Удивленно</option>
<option value="4">Ласково</option>
<option value="5">Смущенно</option>
<option value="6">Кокетливо</option>
<option value="7">Обиженно</option>
<option value="8">Настойчиво</option>
<option value="9">Шепотом</option>
<option value="10">Задумчиво</option>
<option value="11">Злобно</option>
</select><br />';
}
if ($v_us['color']!=0){
echo '<select name="color">
<option value="0" selected="selected">Цвет</option>
<option value="1">Красный</option>
<option value="2">Синий</option>
<option value="3">Сереневый</option>
<option value="4">Зеленый</option>
</select><br />';

}
if ($v_us['posts']>=1000){
echo '<select name="grad">
<option value="" selected="selected">Градиент</option>
<option value="#FF0000-#00FF00">Красно-зеленый</option>
<option value="#FF0000-#000000">Красно-черный</option>
<option value="#808080-#0000FF">Серо-синий</option>
<option value="#FFFF00-#0000FF">Желто-синий</option>
<option value="#000000-#00FF00">Черно-зеленый</option>
<option value="#FF8080-#FFFFFF">Розово-белый</option>
<option value="#000000-#808080">Черно-серый</option>
<option value="#0000FF-#FF0000">Сине-красный</option>
<option value="#FF0000-#FFFF00">Красно-желтый</option>
<option value="#00FF00-#0000FF">Зелено-синий</option>
<option value="#000000-#FFFF00">Черно-желтый</option>
<option value="#FF0000-#808080">Красно-серый</option>
<option value="#0080FF-#FF8000">Голубо-оранжевый</option>
<option value="#FF00FF-#0000FF">Фиолетово-синий</option>
<option value="#00FF00-#0080FF">Зелено-голубой</option>
<option value="#FF8000-#000000">Оранжево-чёрный</option>
<option value="#000000-#FFFFFF">Черно-белый</option>
<option value="#FF00FF-#808080">Фиолетово-серый</option>
</select><br />';
}

if ($ver=='wml'){
echo '<anchor title="go">Сказать<go href="tell?rm='.$rm.'&amp;act=add&amp;nk='.$nk.'&amp;'.SID.'" method="post">';
echo '<postfield name="msg" value="$msg'.$ref.'"/>
<postfield name="dd" value="$dd"/>
<postfield name="emo" value="$emo"/>
<postfield name="color" value="$color"/>
<postfield name="prvt" value="$prvt"/>
<postfield name="grad" value="$grad"/>
</go></anchor><br />';

}else{
echo '<input type="submit" class="ibutton" value="Сказать"/></form><br />';
}
echo '<br />';


query ("Select * from bannlist WHERE  (ip = '".$inf[user_ip]."')and(soft = '".$inf[user_soft]."') LIMIT 1;");
if ((mysql_affected_rows()!=0)||($inf[bann]>$time)){
echo "<font color=\"red\"><b>Пользователь в бане!</b></font><br />";
}



echo "<br />&#187; <u>Ник</u>: <b>".nik($nick)."</b><br/>";

echo "&#187; <u>ID</u>: $inf[id]<br/>";
echo '&#187; <u>Имя</u>: '.$inf[name].'<br/>';
echo '&#187; <u>Фамилия</u>: '.$inf[surname].'<br/>';
echo '&#187; <u>Статус</u>: <b>'.$inf[status].'</b><br/>';

if(($inf[level]<4))echo "&#187; <u>Уровень</u>: <b>$levname</b><br/>";
if(($inf[level]>3)) echo "&#187; <u>Должность</u>: <b>$levname</b><br/>";

if ($v_us['anketa']!=0){

if($inf[nastroi]!='') echo "&#187; <u>Hacтpoeниe</u>: $inf[nastroi]<br/>";

if($inf[day]!=0||$inf[month]!=0||$inf[year]!=0){

$god=date("Y")-$inf['year'];

if (date("n")<$inf['month'])$god=$god-1;
elseif (date("n")==$inf['month']&& date("j")<$inf['day'])$god=$god-1;

if ($god == 21 || $god == 31 || $god == 41 || $god == 51 || $god == 61)$years = 'год';
else if ($god == 22 || $god == 23 || $god == 24 || $god == 32 || $god == 33 || $god == 34 || $god == 42 or $god == 43 || $god == 44 || $god == 52 || $god == 53 || $god == 54 || $god == 62 || $god == 63 || $god == 64)$years = 'года';
else $years = 'лет';

echo "&#187; <u>Возраст</u>: $god $years<br />\n";
echo "&#187; <u>День рождения</u>: $inf[day]-$inf[month]-$inf[year] ".zodiak($inf['id'])."<br/>";
}
if ($inf[sex]==1)echo "&#187; <u>Пол</u>: Мужской<br/>";
else if ($inf[sex]==0)echo "&#187; <u>Пол</u>: Женский<br/>";
if($inf['sex']==1&&$inf['para']!='') echo '&#187; <u>Женат на</u> '.user($inf['para'],1).'<br />';
else if($inf['sex']==0&&$inf['para']!='')echo '&#187; <u>Эамужем за</u> '.user($inf['para'],1).'<br />';
if($inf[country]!='')echo "&#187; <u>Страна</u>: $inf[country]<br/>";
if($inf[city]!='')echo "&#187; <u>Город</u>: $inf[city]<br/>";

echo "&#187; <u>Постов</u>: $posts (сегодня: ".$inf['dayp'].")";
if ($gposts<0){
$vyig = " <u>Проиграл постов</u>";
}elseif ($gposts>=0){
$vyig = " <u>Выиграл постов</u>";
}
$gposts = strtr($gposts, array ('-' => ''));
echo "<br />&#187;$vyig: $gposts<br/>";
echo "&#187; <u>Постов</u> в <a href=\"forum/index\">Форумe</a>: $postsf<br />";
echo "&#187; <u>Денег</u>: ".$inf['rur']."<br/>";

echo "&#187; <u>Ответов</u>: $credits (сегодня: ".$inf['daya'].")<br />";
if ($byeotv>0)echo "&#187; <u>Куплено</u>: $byeotv<br/>";

echo "&#187; <u>Ученая степень</u>: $victstatus<br/>";


echo "&#187; <u>О себе</u>: $infa<br/>";
echo "&#187; <u>Дата регистраци</u>и: $date<br/>";
echo "&#187; <u>Потрачено трафика</u>: $alltraf Кб<br/>";
}
echo '<br />';
echo links.'&#187; <a href="'.H.'id'.$inf[id].'">Полная Анкета</a>'.div;
echo links.'&#187; <a href="my/privat?mod=add&amp;to='.$inf[id].'">Личное сообщение</a>'.div;

if($v_us["level"]>=7)echo links.'&#187; <a href="admin/users?mod=view&amp;nick='.$inf['id'].'"><b>Апдейт юзера</b></a>'.div;
else{
if($v_us["level"]>=5)echo links.'&#187; <a href="admin/users?mod=kik&amp;nick='.$inf['id'].'">Пнуть</a>'.div;
if($v_us["level"]>=6)echo links.'&#187; <a href="admin/users?mod=ban&amp;nick='.$inf['id'].'">Забанить ник</a>'.div;
if($v_us["level"]>=6)echo links.'&#187; <a href="admin/users?mod=ban_ip_soft&amp;nick='.$inf[id].'">Банн ip+soft</a>'.div;
}


if($v_us["level"]>5){
if(($inf["level"]<7)||($v_us["level"]>6)){
echo $div5;
echo "<b>IP:</b> ".$us_ip."<br/>";
echo "<b>Soft:</b> ".$us_soft."<br/>";
if ($inf['ver']==wml) echo "<b>Версия сайта:</b> WML<br/>";
else echo "<b>Версия сайта:</b> xHTML<br/>";
echo $div5;
}
}







echo gb.'<a href="room?rm='.$rm.'">В чат </a>'.div;
foot();
?>