<?

if (!isset($_GET['r'])){exit;}

$r=intval($_GET['r']);

if ($r<0)$r=0;
if ($r>100)$r=100;


$img=imagecreatefromgif("img/voice0.gif");
$img2=imagecreatefromgif("img/voice1.gif");
imagecopy($img, $img2, 0, 0, 0, 0, $r, 5);


header("Content-type: image/gif");
imagegif($img);
?>
