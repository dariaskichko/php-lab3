<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

echo "<h3>Демонстрация магических методов</h3>";

$obj = new MagicClass();
$obj->name = "PHP";
echo "Получено свойство: " . $obj->name . "<br>\n";
var_dump(isset($obj->name));
unset($obj->name);
$obj->nonExistentMethod();
MagicClass::nonExistentStaticMethod();
echo $obj . "<br>\n";
$obj("тестовый аргумент");
$clone = clone $obj;
$serialized = serialize($obj);
$unserialized = unserialize($serialized);
$exported = var_export($obj, true);
eval('$restored = ' . $exported . ';');
var_dump($obj);

echo "<hr><h3>Геометрия в ООП</h3>";

$T1 = new Point(2, 3);
echo "Точка T1: ({$T1->x}, {$T1->y})<br>\n";

$V1 = new Vector(3, 4);
echo "Вектор V1: ({$V1->x}, {$V1->y})<br>\n";

$V2 = new Vector(0, 0);
echo "Вектор V2: ({$V2->x}, {$V2->y})<br>\n";

$V3 = new Vector(-$V1->y, $V1->x);
echo "Вектор V3 (перпендикулярен V1): ({$V3->x}, {$V3->y})<br>\n";

echo "<br><b>Длины векторов:</b><br>\n";
echo "Длина V1 = " . $V1->length() . "<br>\n";
echo "Длина V2 = " . $V2->length() . "<br>\n";
echo "Длина V3 = " . $V3->length() . "<br>\n";

echo "Вектор V2 нулевой? " . ($V2->isZero() ? "Да" : "Нет") . "<br>\n";

echo "Векторы V1 и V3 перпендикулярны? "
    . ($V1->isPerpendicularTo($V3) ? "Да" : "Нет") . "<br>\n";

$T1->move($V1->x, $V1->y);
echo "Точка T1 после переноса на вектор V1: ({$T1->x}, {$T1->y})<br>\n";