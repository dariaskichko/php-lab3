<?php
require 'vendor/autoload.php';

use App\MagicClass;

echo "<h3>Демонстрация магических методов</h3>";

// 1. __construct
$obj = new MagicClass();

// 2. __set и __get
$obj->name = "PHP";
echo "Получено свойство: " . $obj->name . "<br>\n";

// 3. __isset и __unset
var_dump(isset($obj->name));
unset($obj->name);

// 4. __call
$obj->nonExistentMethod();

// 5. __callStatic
MagicClass::nonExistentStaticMethod();

// 6. __toString
echo $obj . "<br>\n";

// 7. __invoke
$obj("тестовый аргумент");

// 8. __clone
$clone = clone $obj;

// 9. __sleep и __wakeup
$serialized = serialize($obj);
$unserialized = unserialize($serialized);

// 10. __set_state
$exported = var_export($obj, true);
eval('$restored = ' . $exported . ';');

// 11. __debugInfo
var_dump($obj);

echo "<br><b>Пояснения:</b><br>";
echo "• __construct / __destruct — при создании и удалении объекта.<br>";
echo "• __call / __callStatic — при вызове несуществующего метода.<br>";
echo "• __get / __set / __isset / __unset — при работе с недоступными свойствами.<br>";
echo "• __toString — при приведении объекта к строке.<br>";
echo "• __invoke — при вызове объекта как функции.<br>";
echo "• __clone — при клонировании.<br>";
echo "• __sleep / __wakeup — при сериализации/десериализации.<br>";
echo "• __set_state — при восстановлении через var_export/eval.<br>";
echo "• __debugInfo — при отладочном выводе var_dump.<br>";
// __destruct вызовется автоматически в конце скрипта