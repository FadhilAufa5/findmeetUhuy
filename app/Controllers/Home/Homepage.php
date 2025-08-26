<?php
namespace App\Controllers\Home;

use App\Controllers\BaseController;

class Homepage extends BaseController
{
    public function homepage()
    {
        return view('home/homepage'); // loads app/Views/home/homepage.php
    }
}
