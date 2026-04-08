<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Laramin\Utility\Onumoti;

abstract class Controller {
    use ValidatesRequests;
    public function __construct() {
        $className = get_called_class();
        Onumoti::mySite($this, $className);
    }

    public static function middleware() {
        return [];
    }

}
