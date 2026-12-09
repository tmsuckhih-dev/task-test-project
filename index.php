<?php

require_once 'vendor/autoload.php';

use Tatjana\TaskManager\Project;
use Tatjana\TaskManager\Task;
use Tatjana\TaskManager\Employee;

$project = new Project("Веб-сайт", "Разработка нового сайта");

$startAt = new DateTimeImmutable('2023-10-01');
$deadline = new DateTimeImmutable('2023-10-10');
$task = new Task($project, "разработка макета", $startAt, $deadline);

$employee = new Employee("Иван");
$employee->addTask($task);

echo $employee->getInfo();

$checkDate = new DateTimeImmutable('2023-10-15');
echo "\nПросрочена ли задача на 15 октября? ";
var_dump($task->isOverdue($checkDate));

$task->postpone(5);
echo "\nПосле переноса на 5 дней: ";
var_dump($task->isOverdue($checkDate));

$employee->removeTask($task);
echo "\nПосле удаления задачи информация:\n";
echo $employee->getInfo();