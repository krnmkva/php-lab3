<?php

require 'vendor/autoload.php';

use App\MagicClass;

use App\Point;
use App\Vector;

echo "Magic methods:\n\n";

$object = new MagicClass();

$object->test();
MagicClass::testStatic();

$object->name = "Karina";
echo $object->name . "\n";

isset($object->name);
unset($object->name);

$serialized = serialize($object);
$restored = unserialize($serialized);

echo $object . "\n";

$object();

$export = var_export($object, true);
$exported = eval('return ' . $export . ';');

$copy = clone $object;

var_dump($object);

unset($object, $restored, $exported, $copy);

echo "\nGeometry:\n\n";

$T1 = new Point(2, 3);

$V1 = new Vector(3, 4);
$V2 = new Vector(0, 0);
$V3 = new Vector(-4, 3);

echo "T1: ($T1->x, $T1->y)\n";
echo "V1: ($V1->x, $V1->y)\n";
echo "V2: ($V2->x, $V2->y)\n";
echo "V3: ($V3->x, $V3->y)\n";

echo "\n";

echo "Length V1: " . $V1->length() . "\n";
echo "Length V2: " . $V2->length() . "\n";
echo "Length V3: " . $V3->length() . "\n";

echo "\n";

echo "V1 is zero: ";
echo $V1->isZero() ? "Yes\n" : "No\n";

echo "V2 is zero: ";
echo $V2->isZero() ? "Yes\n" : "No\n";

echo "V1 and V3 are perpendicular: ";
echo $V1->isPerpendicular($V3) ? "Yes\n" : "No\n";

$T1->move($V1->x, $V1->y);

echo "T1 after moving: ($T1->x, $T1->y)\n";