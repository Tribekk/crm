<?php

namespace Modules\Profiler\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

/**
 *
 */
class ProfilerController extends Controller
{
    /**
     * Создание клиента в АБС Алеф.
     *
     * @param string $hash
     *
     * @return Application|Factory|View
     */
    public function show(string $hash)
    {
        $content = Storage::get('profiler/' . $hash . '.json');
        return view('profiler::index', compact('content'));
    }
}
