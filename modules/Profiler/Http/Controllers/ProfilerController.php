<?php

namespace Modules\Profiler\Http\Controllers;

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
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show(string $hash)
    {
        $content = Storage::get('profiler/' . $hash . '.json');
        return view('profiler::index', compact('content'));
    }
}
