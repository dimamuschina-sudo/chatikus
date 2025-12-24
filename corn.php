<? // автор -=ШАХТЕР=-  http://waphp.ru
require'includes.php';
$align='left';
$title='Развлечения чата';
aut();
head();
who_add(0,'enter');
echo '<br />';


echo menu.'<b>Обновочки</b>'.div;
echo '&#187; <a href="galery?mod=24">Фото в Анкетах за сутки</a> ('.mysql_result(query("select count(*) as num from users WHERE photo !='' and `time_photo` >'".($time-(3600*24*1))."'"),0).')<br/>';
echo '&#187; <a href="albums?mod=24">Фото в Альбомах за сутки</a> ('.mysql_result(query("select count(*) as num from `foto_add` WHERE `time` > '".($time-(3600*24*1))."'"),0).')<br/>';
echo '&#187; <a href="faq?mod=birthday">Именинники сегодня</a> ('.mysql_result(query("SELECT count(*) FROM users where day = '".date("d")."' and month = '".date("m")."';"), 0).')<br/>';
echo '&#187; <a href="faq?mod=newtoday">Новенькие сегодня</a> ('.mysql_result(query("SELECT count(*) FROM users WHERE date = '".date("d-m-Y")."';"), 0).')<br/>';
echo '&#187; <a href="faq?mod=last">Нас сегодня посетили</a> ('.mysql_result(query("SELECT count(*) FROM users WHERE visit>'".date("Y.m.d.")."';"), 0).')<br/>';
echo '&#187; <a href="audios?mod=24">Музыка за сутки</a> ('.mysql_result(query("select count(*) as num from `audio` WHERE `time` > '".($time-(3600*24*1))."'"),0).')<br/>';
echo '&#187; <a href="videos?mod=24">Видео за сутки</a> ('.mysql_result(query("select count(*) as num from `video` WHERE `time` > '".($time-(3600*24*1))."'"),0).')<br/>';
echo '&#187; <a href="diaries?mod=24">Дневники за сутки</a> ('.mysql_result(query("select count(*) as num from `diaries` WHERE `time` > '".($time-(3600*24*1))."'"),0).')<br/>';


echo menu.'<b>Игрушки</b>'.div;
echo '&#187; <a href="gorod/index">Онлайн город</a> '.menu_count('gorod/').'<br/>';
$tm = $time-300;
$res=query("SELECT * FROM maf1 WHERE id >'".$tm."' group by who order by id desc");
$kol = mysql_affected_rows();
echo '&#187; <a href="mafia">Мафия</a>('.$kol.')<br/>';
echo "&#187; <a href=\"gorod/fermer/\">Счастливый фермер</a><br/>";
echo "&#187; <a href=\"gorod/kosti.php\">Кости</a><br/>";
echo "&#187; <a href=\"gorod/777.php\">Бандит</a><br/>";
print "&#187; <a href=\"gorod/naperstki.php\">Напёрстки</a><br/>";
print "&#187; <a href=\"gorod/ugadaika.php\">Угадай число</a><br/>";


echo menu.'<b>Развлечения</b>'.div;
echo '&#187; <a href="audios">Музыка</a> ('.mysql_result(query("select count(*) as num from `audio` "),0).')<br/>';
echo '&#187; <a href="videos">Видео</a> ('.mysql_result(query("select count(*) as num from `video` "),0).')<br/>';
echo '&#187; <a href="total/index">Спорт-тотализатор</a> '.menu_count('total/index').'<br/>';
echo '&#187; <a href="albums">Фото-Альбомы</a> '.menu_count('albums').'<br/>';
echo '&#187; <a href="galery">Галерея чата</a> '.menu_count('galery').'<br/>';
echo '&#187; <a href="zhurnal/">Журнал чата</a> '.menu_count('zhurnal/').'<br/>';
echo '&#187; <a href="groups/">Группы</a> '.menu_count('groups/').'<br/>';
echo '&#187; <a href="diaries">Дневники</a> '.menu_count('diaries').'<br/>';
echo '&#187; <a href="votes">Голосования</a> '.menu_count('votes').'<br/>';
echo '&#187; <a href="articles">Полезные статьи</a> '.menu_count('articles').'<br/>';
echo '&#187; <a href="forum/index">Форум</a> '.menu_count('forum/index').'<br/>';
echo '&#187; <a href="fo/index">Файлообменник</a> '.menu_count('fo/index').'<br/>';
echo '&#187; <a href="bash/">СМС и Статусы</a> '.menu_count('bash/').'<br/>';
echo '&#187; <a href="oforum/index">Общий Форум</a> '.menu_count('oforum/index').'<br/>';




echo '<br />';
echo gb.'<a href="'.H.'enter">Прихожая</a>'.div;

foot();  // автор -=ШАХТЕР=-  http://waphp.ru
?>