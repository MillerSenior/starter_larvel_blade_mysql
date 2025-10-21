<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\MessageService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected MessageService $messageService
    ) {}

    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $userStats = $this->userService->getStatistics();
        $unreadMessages = $this->messageService->getUnreadCount(auth()->id());

        return view('pages.admin.dashboard', compact('userStats', 'unreadMessages'));
    }
}
