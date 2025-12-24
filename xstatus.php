<?
require'includes.php';

aut();
if (!ctype_digit($_GET['nk'])){header('Location: index?'.SID);die;}
$nk = intval($_GET['nk']);


$select = @query ("Select * from users WHERE  id='".$nk."'");
$inf = mysql_fetch_assoc ($select);

if ($inf['id']!=$v_us['id'])query ("INSERT INTO oko (user_id,who_id,msg,time) VALUES ('$inf[id]','$v_us[id]','".check('Смотрит ваше X-Статус сообщение')."','$time')");

$xs = @query("SELECT * FROM `xstatus` WHERE `stat`='".$inf['xstatus']."' and user='".$nk."';");
$xstat = @mysql_fetch_assoc($xs);

$tyu="left";
$title="X-Статус ".$inf['user']."";
head();

if ($ver=='xhtml')echo '<div style="margin-left:2%">';

echo "<br />";
if ($xstat['name']==""){
$tm = time()-300;
$query = query("select * from users WHERE  id = '".$nk."';");
$onl = @mysql_fetch_assoc($query);
if ($onl['onl']>$tm)
{

if ($inf['xstatus']==0)echo "<b>Онлайн</b><br />";
else if ($inf['xstatus']==1)echo "<b>Готов болтать</b><br/>";
else if ($inf['xstatus']==2)echo "<b>Не беспокоить</b><br/>";
else if ($inf['xstatus']==3)echo "<b>Болею</b><br/>";
else if ($inf['xstatus']==4)echo "<b>Депрессия</b><br/>";
else if ($inf['xstatus']==5)echo "<b>Думаю</b><br/>";
else if ($inf['xstatus']==6)echo "<b>Курю</b><br/>";
else if ($inf['xstatus']==7)echo "<b>Кушаю</b><br/>";
else if ($inf['xstatus']==8)echo "<b>Люблю</b><br/>";
else if ($inf['xstatus']==9)echo "<b>Смотрю тв</b><br/>";
else if ($inf['xstatus']==10)echo "<b>Слушаю музыку</b><br/>";
else if ($inf['xstatus']==11)echo "<b>В ванной</b><br/>";
else if ($inf['xstatus']==12)echo "<b>В туалете</b><br/>";
else if ($inf['xstatus']==13)echo "Занимаюсь сексом<br/>";
else if ($inf['xstatus']==14)echo "<b>Играю в игру</b><br/>";
else if ($inf['xstatus']==15)echo "<b>Пью пиво</b><br/>";
else if ($inf['xstatus']==16)echo "<b>Сонный</b><br/>";
}else{echo "<b>Оффлайн</b><br />";
}

}else{
echo "<b>".text($xstat['name'])."</b><br />"; }
echo "<br />";
if ($xstat['content']=="")echo "Описания нет...<br />";
else
echo "".text($xstat['content'])."<br />";
if ($ver=='xhtml')echo '</div>';
echo '<br />';
echo gb.'<a href="'.H.'my/index">Личный кабинет</a>'.div;
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>
