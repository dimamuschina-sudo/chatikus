<?

require'includes.php';
$v_us['avr'] = 0;
$align='left';
$title='Сказать';
aut();
head();
if (!isset($v_us['user'])) { exit('Ошибка!Вам надо авторизоваться');}

$rm = intval($_GET['rm']);

if (empty($rm)) header ('Location: enter?'.SID);
$rooms = mysql_fetch_assoc(query("SELECT * FROM `rooms` WHERE  `rm` = '$rm'"));

if ($rooms['intim']==1){
if(!isset($_POST['inps']) && isset($_SESSION['inps']))$inps = check(intval($_SESSION['inps']));
else $inps = check(intval($_POST['inps']));
$_SESSION['inps'] = $inps;
}
if(empty($inps)) $inps = 0;


if (($rooms['sartir']!=1) && ($v_us['kik']>$time)){
echo '<b>'.user($v_us['whokik']).'</b> выпнул вас из чата на <b>'.kikt($v_us['kik']).'</b> <br />Причина: <b>'.$v_us['whykik'].'</b><br />';
$rooms = query("SELECT * FROM `rooms` WHERE  sartir = '1' ORDER BY `pos` ASC");
if(mysql_num_rows($rooms)!=0)echo 'Вам разрешен доступ только в<br />';
while($room = mysql_fetch_assoc($rooms)){
if ($room['level']<=$v_us['level'])echo '<a href="room?rm='.$room['rm'].'">'.$room['name'].'</a><br />';}
echo '<br />';
echo gbinroom.'<a href="enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
}

if (empty($act)){

if ($ver!='wml')echo '<form action="tell?rm='.$rm.'&amp;act=add&amp;'.SID.'" method="post">';
if ($ver=='wml')echo '<br/><input name="msg'.$ref.'" maxlength="512" title="Text"/><br/>';
else echo '<br/><input name="msg" maxlength="512" title="Text"/><br/>';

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
echo '<br /><anchor title="go">Сказать<go href="tell?rm='.$rm.'&amp;act=add&amp;'.SID.'" method="post">';
echo '<postfield name="msg" value="$msg'.$ref.'"/>
<postfield name="dd" value="$dd"/>
<postfield name="emo" value="$emo"/>
<postfield name="color" value="$color"/>
<postfield name="grad" value="$grad"/>
</go></anchor>';
echo '<br/><br />';
}else{
echo '<br /><input type="submit" class="ibutton" value="Сказать"/></form><br /><br />';
}



}else{
$msg = check($_POST['msg']);
if(!empty($_POST['msg2']))$msg = check($_POST['msg2']);
$dd = check($_POST['dd']);
$emo = check($_POST['emo']);
$color = check($_POST['color']);
$prvt = check($_POST['prvt']);
$grad = check($_POST['grad']);

if(isset($_GET['nk'])) $nk = intval($_GET['nk']);
else $nk = 0;

if($prvt!=0){
if(isset($_POST['prvt']) && isset($_GET['nk'])) $privat = intval($_GET['nk']);
}else $privat = 0;

if (strlen2($msg)<2){header ('Location: room?rm='.$rm.'&'.SID); exit;}

$msg = iconv('utf-8', 'windows-1251', $msg);
$msg = substr($msg,0,512);
$msg = iconv('windows-1251', 'utf-8', $msg);
if ($v_us['translit']==1)$msg = translit($msg);

$mess=mysql_result(query("select COUNT(*) from message WHERE `user_id` = '$v_us[id]'  and `time`>'".($time - $rooms['flyd'])."';"),0);
if ($mess > 0){ header ('Location: room?rm='.$rm.'&err=t&'.SID.''); exit;}

if ($rooms['inkog']!=0){
query ("INSERT INTO message (user,user_id,time,msg,rm,emo,bb,color,komu,privat,grad) VALUES ('Инкогнито','0','$time','$msg','$rm','$emo','$dd','$color','$nk','$privat','$grad')");
}else{
query ("INSERT INTO message (user,user_id,time,msg,rm,emo,bb,color,komu,privat,inps,grad) VALUES ('$v_us[user]','$v_us[id]','$time','$msg','$rm','$emo','$dd','$color','$nk','$privat','$inps','$grad')");
}
$idmsg = mysql_insert_id();
posts_add();


if ($rooms['barmen']!=0)require H.'bots/barmen1.php';
if ($rooms['svaisch']!=0) require H.'bots/svaisch2.php';
if ($rooms['umnik']!=0) require H.'bots/umnik3.php';
if ($rooms['tupica']!=0) require H.'bots/umnikmat2.php';
if ($rooms['tupica']!=0) require H.'bots/tupica2.php';
if ($rooms['flyder']!=0) require H.'bots/flyder.php';

header ('Location: room?rm='.$rm.'&'.SID);exit;

}


echo gb.'<a href="room?rm='.$rm.'">В чат </a>'.div;

foot();
?>