<? // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';


$align='center';
$title='Лучший чат!';
$head = text($set['head']);
head();


if($set['logo']!=''){if(file_exists($set['logo']))echo '<img src="/'.$set['logo'].'" alt="logo"/> <br />';
else echo '<img src="/img/1.gif" alt="logo"/> <br />';
}

if (isset($v_us['id']))header("Location: ".H."enter?");

if($set['foto_index'] == '1'){
$resu = mysql_fetch_assoc(query("Select * from users WHERE and photo!='' and sex = '1' order by vote_photo desc limit 1;"));
if($resu['id']){
echo ''.$resu['user'].'<br /><img src="'.H.'index_img?'.$resu['id'].'" alt="'.$resu['user'].'"/><br />';
}
} else if($set['foto_index'] == '2'){
$resu = mysql_fetch_assoc(query("Select * from users WHERE and photo!='' and sex = '0' order by vote_photo desc limit 1;"));
if($resu['id']){
echo ''.$resu['user'].'<br /><img src="'.H.'index_img?'.$resu['id'].'" alt="'.$resu['user'].'"/><br />';
}
}else if($set['foto_index'] == '3'){
$resu1 = mysql_fetch_assoc(query("Select * from users WHERE and photo!='' and sex = '1' order by vote_photo desc limit 1;"));
$resu2 = mysql_fetch_assoc(query("Select * from users WHERE and photo!='' and sex = '0' order by vote_photo desc limit 1;"));
if($resu1['id']&&!$resu2['id']){
echo ''.$resu1['user'].'<br /><img src="'.H.'index_img?'.$resu1['id'].'" alt="'.$resu1['user'].'"/>';
}
if($resu2['id']&&!$resu1['id']){
echo ''.$resu2['user'].'<br /><img src="'.H.'index_img?'.$resu2['id'].'" alt="'.$resu2['user'].'"/><br />';
}
if($resu2['id']&&$resu1['id']){
echo ''.$resu1['user'].'&#160;|&#160;'.$resu2['user'].'<br /><img src="'.H.'index_img?'.$resu1['id'].'" alt="'.$resu1['user'].'"/>&#160;|&#160;<img src="'.H.'index_img?'.$resu2['id'].'" alt="'.$resu2['user'].'"/><br />';
}
}

$akcyi = mysql_result(query("select count(*) as num from akcyi"),0);
if($akcyi>0)echo '<dl></dl><a href="akcyi"><b>Акции чата</b></a>('.$akcyi.')<br/>';

$kol = mysql_result(query('SELECT COUNT(*) FROM `who`'),0);
$chl = 'человек';
if ((($kol%10==2)||($kol%10==3)||($kol%10==4))&&($kol/10)!=1)$chl = 'человека';
echo '<br />В Чате: <b>'.$kol.'</b> '.$chl.'<br/>';

$kol = mysql_result(query('SELECT COUNT(*) FROM `who` WHERE `room` = "love"'),0);
$chl = 'человек';
if ((($kol%10==2)||($kol%10==3)||($kol%10==4))&&($kol/10)!=1)$chl = 'человека';
echo 'В Знакомствах: <b>'.$kol.'</b> '.$chl.'<br/>';

if ($ver=='xhtml') echo '<form method="post" action="in?" name="auth">';
echo '<br />Ваш ник или id:<br/>';
echo '<input name="id" title="nick"/><br/>';
echo 'Ваш пароль:<br/>';
echo '<input type="password" name="ps" maxlength="20" title="password"/><br/>';



if ($ver=='wml'){

echo '<br /><anchor title="go">Вход<go href="in?'.SID.'" method="post">';
echo '<postfield name="id" value="$(id)"/>';
echo '<postfield name="ps" value="$(ps)"/>';
echo '<postfield name="trun" value="$(trun)"/>';
echo '</go></anchor><br /><br />';
}else {
echo '<br /><input type="submit"  class="ibutton" value="Вход" name="enter"/></form><br /><br />';
}

echo gb.'<a href="ustav">Регистрация</a>'.div;
echo '<dl></dl>';
echo gb.'<a href="lost_pass">Забыли пароль?</a>'.div;


$num = mysql_result(query("select count(id) as num from users"),0);
$ndate=date("d-m-Y");
$new = mysql_result(query("SELECT COUNT(id) FROM users where date = '".$ndate."'"),0);


echo '<br/>Нас уже стало: <b>'.$num.'</b><br/>

Парней: <b>'.mysql_result(query("SELECT count(*) FROM users where sex='1';"), 0).'</b><br />
Девушек: <b>'.mysql_result(query("SELECT count(*) FROM users where sex='0';"), 0).'</b><br />
Именинников сегодня: <b>'.mysql_result(query("SELECT count(*) FROM users where day = '".date("d")."' and month = '".date("m")."';"), 0).'</b><br />
Нас сегодня посетили: <b>'.mysql_result(query("SELECT count(*) FROM users WHERE visit>'".date("Y.m.d.")."';"), 0).'</b><br />
Сегодня присоединилось: <b>'.$new.'</b><br/>';

foot();  // автор -=ШАХТЕР=-  http://waphp.ru

?>