<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = \App\Models\Table::orderBy('floor')->orderBy('table_number')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|unique:tables,table_number',
            'floor' => 'required|string'
        ]);

        \App\Models\Table::create([
            'table_number' => $request->table_number,
            'floor' => $request->floor,
            'status' => 'empty'
        ]);

        return back()->with('success', 'Table created successfully');
    }

    public function destroy(string $id)
    {
        \App\Models\Table::destroy($id);
        return back()->with('success', 'Table deleted');
    }
}
