<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use CmsBuilder\Services\Models\Service;
use CmsBuilder\Services\Models\ServicePackage;











class ServicesDemoController extends Controller
{
    public function index()
    {
        return view('services-demo.index');
    }

    public function show(Service $service)
    {
        return view('services-demo.show', compact('service'));
    }

    public function checkout(Service $service, ServicePackage $package)
    {
        return view('services-demo.checkout', compact('service', 'package'));
    }

    public function success()
    {
        return view('services-demo.success');
    }
}
