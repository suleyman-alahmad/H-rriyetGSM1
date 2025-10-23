<?php

public function index()
{
    $stats = [
        'total_users' => User::count(),
        'total_repairs' => Repair::count(),
        'total_sales' => Sale::count(),
        'pending_repairs' => Repair::where('status', 'pending')->count(),
    ];

    $showNewsBar = true; // Show news bar on dashboard

    return view('dashboard.index', compact('stats', 'showNewsBar'));
}