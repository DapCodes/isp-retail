<?php

namespace App\Http\Controllers;

use App\Models\Radacct;

class NetworkController extends Controller
{
    public function index()
    {
        $onlineSessions = Radacct::whereNull('acctstoptime')->latest('acctstarttime')->get();
        $recentSessions = Radacct::whereNotNull('acctstoptime')->latest('acctstoptime')->paginate(15);

        return view('network.index', compact('onlineSessions', 'recentSessions'));
    }

    public function disconnect(Radacct $radacct)
    {
        $radacct->update(['acctstoptime' => now(), 'acctterminatecause' => 'Admin-Reset']);

        return redirect()->route('network.index')->with('success', 'Sesi pelanggan berhasil diputus.');
    }
}
