<?php
// Name: Agyekum Ohene Daniel | Student ID: 22443951 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22443951', '  Ama Mensah  ');
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . "\n";
}

show('Add DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('Add DCIT 203 = 72.5', $record->addScore('DCIT 203', 72.5));
show('Add MATH 223 = 44', $record->addScore('MATH 223', 44));
show('Add DCIT 205 = 101', $record->addScore('DCIT 205', 101));
show('Add DCIT 201 again', $record->addScore('DCIT 201', 90));
show('Add dcit201 (bad format)', $record->addScore('dcit201', 60));

echo "Courses: {$record->getCourseCount()}\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
