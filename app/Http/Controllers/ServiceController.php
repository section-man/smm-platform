<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->get();
        
        // Group services by type
        $groupedServices = $services->groupBy('type');
        
        return view('services.index', compact('groupedServices'));
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }
}