<?php

namespace App\Controllers;

class TransportController extends BaseController
{
    public function index()
    {
        // Redirect to dashboard
        return redirect()->to(base_url('transport/dashboard'));
    }

    public function dashboard()
    {
        // Dashboard data
        $data = [
            'page_title' => 'Dashboard - Smart Transport System',
            'active_section' => 'dashboard'
        ];
        
        return view('transport/dashboard', $data);
    }

    public function routes()
    {
        $data = [
            'page_title' => 'Route Management - Smart Transport System',
            'active_section' => 'routes'
        ];
        
        return view('transport/routes', $data);
    }

    public function drivers()
    {
        $data = [
            'page_title' => 'Driver Management - Smart Transport System',
            'active_section' => 'drivers'
        ];
        
        return view('transport/drivers', $data);
    }

    public function buses()
    {
        $data = [
            'page_title' => 'Bus Management - Smart Transport System',
            'active_section' => 'buses'
        ];
        
        return view('transport/buses', $data);
    }

    public function fuel()
    {
        $data = [
            'page_title' => 'Fuel Management - Smart Transport System',
            'active_section' => 'fuel'
        ];
        
        return view('transport/fuel', $data);
    }

    public function liveMap()
    {
        $data = [
            'page_title' => 'Live Bus Tracking - Smart Transport System',
            'active_section' => 'live-map'
        ];
        
        return view('transport/live_map', $data);
    }

    public function test()
    {
        return 'TransportController is working!';
    }
}
