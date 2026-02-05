<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class TestDB extends Controller
{
    public function index()
    {
        $db = Database::connect();

if (@$db->query("SELECT 1")) {
    echo "✅ Database connected successfully!";
} else {
    echo "❌ Failed to connect to database";
}

    }
}
