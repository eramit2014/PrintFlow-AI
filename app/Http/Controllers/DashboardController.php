<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'leads' => 154,
            'orders' => 86,
            'revenue' => '£24,560',
            'profit' => '32%'
        ];

        $activities = [
            'Peter approved Artwork',
            'Invoice #1005 Paid',
            'ABC Ltd placed new order',
            'Quote sent to Holland Ltd'
        ];

        $recentLeads = [
            ['company'=>'ABC Ltd','country'=>'UK','status'=>'New'],
            ['company'=>'Print Hub','country'=>'UK','status'=>'Follow Up'],
            ['company'=>'Label Pro','country'=>'Germany','status'=>'Quoted'],
        ];

        return view('dashboard.index', compact(
            'stats',
            'activities',
            'recentLeads'
        ));
    }
}