<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TableSessionController extends Controller
{
    public function scan($table_number)
    {
        $table = \App\Models\Table::where('table_number', $table_number)->firstOrFail();
        
        // Store table in session
        session([
            'table_id' => $table->id,
            'table_number' => $table->table_number
        ]);

        return redirect()->route('customer.menu')->with('success', 'Welcome! You are at Table ' . $table->table_number);
    }
}
