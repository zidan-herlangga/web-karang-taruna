<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\KasTransaction;
use App\Models\Loan;
use App\Models\Member;
use App\Models\MemberApplication;
use App\Models\Message;
use App\Models\Program;

class DashboardController extends Controller
{
    public function index()
    {
        $user = request()->user();

        $data = [
            'programCount' => Program::count(),
            'galleryCount' => Gallery::count(),
            'memberCount' => Member::count(),
            'faqCount' => Faq::count(),
            'categoryCount' => Category::count(),
            'unreadCount' => Message::unread()->count(),
            'recentMessages' => Message::latest()->limit(5)->get(),
            'upcomingAgendas' => Agenda::whereDate('event_date', '>=', today())->orderBy('event_date')->limit(5)->get(),
            'upcomingAgendaCount' => Agenda::whereDate('event_date', '>=', today())->count(),
            'pendingApplicationCount' => MemberApplication::pending()->count(),
            'recentApplications' => MemberApplication::with('category')->latest()->limit(5)->get(),
        ];

        if ($user->can('akses-kas')) {
            $data += [
                'kasMasuk' => KasTransaction::masuk()->sum('amount'),
                'kasKeluar' => KasTransaction::keluar()->sum('amount'),
                'recentKas' => KasTransaction::query()->orderByDesc('transaction_date')->orderByDesc('id')->limit(5)->get(),
            ];
        }

        if ($user->can('akses-peminjaman')) {
            $data += [
                'loanActive' => Loan::dipinjam()->count(),
                'loanOverdue' => Loan::terlambat()->count(),
                'recentLoans' => Loan::query()->orderByDesc('loan_date')->orderByDesc('id')->limit(5)->get(),
            ];
        }

        return view('admin.dashboard', $data);
    }
}
