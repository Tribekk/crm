<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\ActivityEvents\UserEvent;
use App\Http\ApiResponse;
use App\Models\User;
use App\Notifications\Events\AgentRegisteredNotification;
use App\Service\Auth\AuthService;
use App\Service\User\UserAdminService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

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
     * @return Application|Factory|View|RedirectResponse
     */
    public function login(): View|Factory|RedirectResponse|Application
    {
        if (auth()->check()) {
            return redirect('/app');
        }
        return view('auth.login');
    }

    /**
     * @param string      $hash
     * @param AuthService $authService
     *
     * @return Application|\Illuminate\Foundation\Application|JsonResponse|RedirectResponse|Redirector
     */
    public function token(string $token, AuthService $authService)
    {
        // http://localhost/auth/token/nuDS4IFKb0E4wap7
        $userId = $authService->getUserIdByHash($token);
        if ($userId !== null) {
            Auth::loginUsingId($userId);
            return redirect('/');
        }
        return ApiResponse::notFound();
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function reset(): View|Factory|RedirectResponse|Application
    {
        return view('auth.reset');
    }
}
