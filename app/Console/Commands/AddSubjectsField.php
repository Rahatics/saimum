<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FormField;
use App\Models\Subject;

class AddSubjectsField extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'field:add-subjects';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add subjects of interest field to the registration form';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $field = new FormField();
        $field->form_id = 1;
        $field->name = 'subjects_of_interest';
        $field->label = 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ';
        $field->type = 'checkbox';
        $field->required = 0;
        $field->visible = 1;
        $field->editable = 1;
        $field->sort_order = 35;

        // Get subjects from the database
        $subjects = Subject::pluck('name')->toArray();
        $field->options = json_encode($subjects);

        if ($field->save()) {
            $this->info('Field added successfully!');
            return Command::SUCCESS;
        } else {
            $this->error('Failed to add field.');
            return Command::FAILURE;
        }
    }
}
