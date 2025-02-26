<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\ApiResponse;
use App\Models\User;
use App\Service\Auth\AuthService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;

final class IndexController
{
    /**
     * @return RedirectResponse
     */
    public function index(): RedirectResponse
    {
        if (!auth()->check()) {
            return redirect()->route('web.login');
        }

        return redirect('/app');
    }

    /**
     * @return Application|Factory|View
     */
    public function app(): View|Factory|Application
    {
        return view('app.index');
    }

    /**
     * @return Application|Factory|View
     */
    public function analytics(): View|Factory|Application
    {
        return view('analytics.index');
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function login(): View|Factory|RedirectResponse|Application
    {
        if (auth()->check() && !auth()->user()->is_blocked) {
            return redirect('/app');
        }
        return view('auth.login');
    }

    /**
     * @param string      $token
     * @param AuthService $authService
     *
     * @return Application|\Illuminate\Foundation\Application|JsonResponse|RedirectResponse|Redirector
     */
    public function token(string $token, AuthService $authService): \Illuminate\Foundation\Application|JsonResponse|Redirector|RedirectResponse|Application
    {
        $userId = $authService->getUserIdByHash($token);
        if (empty($userId)) {
            return ApiResponse::notFound();
        }
        $user = User::where('id', $userId)->first();
        if ($user->is_blocked) {
            return ApiResponse::notFound();
        }
        Auth::loginUsingId($userId);
        return redirect('/');
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function reset(): View|Factory|RedirectResponse|Application
    {
        return view('auth.reset');
    }
}
