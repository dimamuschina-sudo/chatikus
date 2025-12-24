<? // автор -=ШАХТЕР=-  http://waphp.ruphp // автор -=ШАХТЕР=-  http://waphp.ru
// Настройки БД
define ('DBHOST', 'localhost');
define ('DBNAME', 'lic_ful');
define ('DBUSER', 'lic_ful');
define ('DBPASS', 'lic_ful');


include_once 'includes/start.php';

$set['dom'] = $_SERVER['HTTP_HOST']; // доменное имя (можно не имзменять)

$thema = 'go-wap';  // тема по умолчанию
$set['timesdvig'] = 0;  // временной сдвиг
$set['time_aut'] = 400; // время которое юзер считается онлайн

$set['moder_sms'] = 1; // модерация СМС

$set['kol_audio'] = 3; // кол-во загружаемой музыки
$set['kol_video'] = 3;  // кол-во загружаемых видео
$set['kol_foto'] = 10;   // кол-во загружаемых фото
$set['kol_albums'] = 5;   // кол-во альбомов
$set['kol_smiles'] = 5;   // кол-во личных смайлов
$set['size_smiles'] = 50; // Вес smiles

$set['rus'] = 1;
$set['size_photo'] = 150; // Вес фото в анкете
$set['size_foto'] = 150; // Вес фото в альбомах
$set['size_img_sten'] = 50; // Вес изобр на стене
$set['size_video'] = 1000; // Вес видео
$set['size_audio'] = 1000; // Вес музыки
$set['size_for'] = 500; // Вес файла на форуме
$set['s_gr_logo'] = 50; // Вес лого в группах
$set['path'] = 'files';// папка с файлами
$set['fo_size'] = 100;  // макс размер в мб



$set['eval_change'] = 1; // не меняем



// автор -=ШАХТЕР=-  http://waphp.ru ?>