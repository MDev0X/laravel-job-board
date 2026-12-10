<?php

namespace App\Models;



class Job {
    public static function all(){
        return [
            ['job'=>'software engineer','salary'=>'10000'],
            ['job'=>'Ai engineer','salary'=>'5000']
        ];
    }
}
