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

// Check if there's an active form
$form = App\Models\Form::where('is_active', 1)->with('fields')->first();

if ($form) {
    echo "Active form found: " . $form->name . "\n";
    echo "Number of fields: " . $form->fields->count() . "\n";
} else {
    echo "No active form found\n";
}
