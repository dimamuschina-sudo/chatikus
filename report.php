<?
require'includes.php';
$align='center';
$title='Сообщение об ошибке';
aut();
head();



if (isset($_POST['msg'])&&isset($_POST['code'])){if($_SESSION['code'] == $_POST['code']){
if (strlen2($_POST['msg'])>10){
if ($v_us['translit']==1)$_POST['msg'] = translit($_POST['msg']);
if (query ("INSERT INTO report (user_id,time,msg) VALUES ('$v_us[id]','$time','".check($_POST['msg'])."')")){
echo '<b>Спасибо, администрация рассмотрит ваше сообщение в ближайшее время.</b><br />';
}else echo 'Ошибка!<br />';


}else echo '<b>Короткое сообщение!</b><br />';
}else echo '<b>Проверочный код неверен!</b><br />';
}


echo '<br />Постарайтесь как можно подробнее описать суть проблемы/ошибки.
При каких обстоятельствах она возникает, на каком разделе сайта. Можете так же указать свои контактные данные для обратной связи.<br />';
if ($ver!='wml')echo '<form action="?'.SID.'" method="post">';
if ($ver=='wml')echo '<input name="msg'.$ref.'" title="Text"/><br/>';
else echo '<textarea cols="'.$v_us['pole2'].'" rows="'.$v_us['pole1'].'" name="msg"></textarea><br/>';
echo '<img src="/code.php?r='.rand(1000, 9999).'" alt="Проверочный код"/><br />';
echo 'Код с картинки:<br/>
<input type="text" name="code" size="4" maxlength="4" title="code"/><br/><br />';

if ($ver=='wml'){
echo '<anchor title="go">Отправить<go href="?'.SID.'" method="post">';
echo '<postfield name="msg" value="$msg'.$ref.'"/>
<postfield name="code" value="$code"/>
</go></anchor><br /><br />';
;
}else{
echo '<input type="submit" class="ibutton" value="Отправить"/></form><br /><br />';
}



echo '<br />';
if(isset($v_us['id']))echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;
else echo gb.'<a href="'.H.'servis">На главную</a>'.div;
foot();  // автор -=ШАХТЕР=-  http://waphp.ru

?>