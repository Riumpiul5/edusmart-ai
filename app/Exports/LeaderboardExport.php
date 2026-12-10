<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LeaderboardExport implements FromView, ShouldAutoSize
{
    public function __construct(
        private array $data,
        private string $title
    ) {}

    public function view(): View
    {
        return view('exports.leaderboard_excel', [
            'items' => $this->data,
            'title' => $this->title,
        ]);
    }
}