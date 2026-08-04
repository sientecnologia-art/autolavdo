<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $config = DB::table('backups_config')->first();
        return view('admin.backups', compact('config'));
    }

    public function configure(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
            'frequency' => 'required|in:daily,weekly,monthly',
            'time' => 'required',
        ]);

        DB::table('backups_config')->updateOrInsert(
            ['id' => 1],
            [
                'path' => $request->path,
                'frequency' => $request->frequency,
                'time' => $request->time,
                'updated_at' => now(),
            ]
        );

        return redirect()->route('backups.index')->with('success', 'Configuración guardada correctamente.');
    }
}
