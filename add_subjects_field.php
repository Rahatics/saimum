<?php
require_once 'vendor/autoload.php';

use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

// Create a service container
$container = new Container();
$capsule = new Capsule($container);
$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => 'database/database.sqlite',
    'prefix'    => '',
]);
$capsule->setEventDispatcher(new Dispatcher($container));
$capsule->setAsGlobal();
$capsule->bootEloquent();

// Add the field
$field = new App\Models\FormField();
$field->form_id = 1;
$field->name = 'subjects_of_interest';
$field->label = 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ';
$field->type = 'checkbox';
$field->required = 0;
$field->visible = 1;
$field->editable = 1;
$field->sort_order = 35;

// Get subjects from the database
$subjects = App\Models\Subject::pluck('name')->toArray();
$field->options = json_encode($subjects);

if ($field->save()) {
    echo "Field added successfully!\n";
} else {
    echo "Failed to add field.\n";
}
