<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ResultsExport implements FromView, ShouldAutoSize
{
    public function __construct(
        private array $data,
        private string $title
    ) {}

    public function view(): View
    {
        return view('exports.results_excel', [
            'attempts' => $this->data,
            'title' => $this->title,
        ]);
    }
}