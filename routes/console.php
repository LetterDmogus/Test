<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\DataModel;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('Letter', function () {
    $this->comment(' _______  _______ __________________ _______  _        _______  _                   __       _______ 
(  ____ )(  ___  )\__   __/\__   __/(  ___  )( (    /|(  ___  )( \        |\     /|/  \     (  __   )
| (    )|| (   ) |   ) (      ) (   | (   ) ||  \  ( || (   ) || (        | )   ( |\/) )    | (  )  |
| (____)|| (___) |   | |      | |   | |   | ||   \ | || (___) || |        | |   | |  | |    | | /   |
|     __)|  ___  |   | |      | |   | |   | || (\ \) ||  ___  || |        ( (   ) )  | |    | (/ /) |
| (\ (   | (   ) |   | |      | |   | |   | || | \   || (   ) || |         \ \_/ /   | |    |   / | |
| ) \ \__| )   ( |   | |   ___) (___| (___) || )  \  || )   ( || (____/\    \   /  __) (_ _ |  (__) |
|/   \__/|/     \|   )_(   \_______/(_______)|/    )_)|/     \|(_______/     \_/   \____/(_)(_______)
                                                                                                     
List of command: show' );
})->purpose('Description of custom console command');

Artisan::command('show {table} {startId} {lastId}', function ($table,$startId,$lastId) {
    $model = new DataModel();
    $data = $model->getData($table);
    if (empty($data)) {
        $this->error("Table {$table} does not exist or has no data.");
        return;
    }
    if ($startId < 0 || $lastId < $startId) {
        $this->error("Invalid range specified.");
        return;
    }
    if ($lastId >= count($data)) {
        $lastId = count($data) - 1;
    }
    if (!$startId && !$lastId) {
        $startId = 0;
        $lastId = count($data) - 1;
    }
    foreach ($data as $record) {
        if ($record->id < $startId || $record->id > $lastId) {
            continue;
        }
        foreach ($record as $key => $value) {
            $this->line("{$key}: {$value}");
        }
        $this->line('-------------------');
    }
})->purpose('Display all records from the specified table');

Artisan::command('adduser {username} {password} {email}', function ($username, $password, $email) {
    $model = new DataModel();
    $data = [
        'username' => $username,
        'password' => $password,
        'email' => $email
    ];
    $model->insertData('amigos', $data);
    $this->info("User {$username} added successfully.");
})->purpose('Add a new user to the amigos table');

Artisan::command('deleteuser {username}', function ($username) {
    $model = new DataModel();
    $model->deleteData('amigos', 'username', $username);
    $this->info("User {$username} deleted successfully.");
})->purpose('Delete a user from the amigos table by username');

Artisan::command('updateuser {username} {field} {value}', function ($username, $field, $value) {
    $model = new DataModel();
    $data = [$field => $value];
    $model->updateData('amigos', 'username', $username, $data);
    $this->info("User {$username} updated successfully.");
})->purpose('Update a user\'s field in the amigos table by username');
