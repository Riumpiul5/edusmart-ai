<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Subject;
use Illuminate\Support\Collection;

class LeaderboardService
{
    /**
     * Leaderboard untuk satu quiz.
     */
    public function forQuiz(Quiz $quiz, ?string $search = null): Collection
    {
        $attempts = QuizAttempt::with(['student:id,name,nis'])
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', ['graded', 'expired'])
            ->whereNotNull('score')
            ->orderByDesc('score')
            ->orderBy('duration_seconds', 'asc')
            ->get()
            ->unique('student_id') // Ambil attempt terbaik per siswa
            ->values();

        return $this->assignRanking($this->filterBySearch($attempts, $search));
    }

    /**
     * Leaderboard untuk satu mata pelajaran.
     */
    public function forSubject(Subject $subject, ?string $search = null): Collection
    {
        $attempts = QuizAttempt::with(['student:id,name,nis'])
            ->whereHas('quiz', fn ($q) => $q->where('subject_id', $subject->id))
            ->whereIn('status', ['graded', 'expired'])
            ->whereNotNull('score')
            ->get();

        $aggregated = $attempts->groupBy('student_id')->map(function ($studentAttempts) {
            $bestAttempt = $studentAttempts->sortByDesc('score')->first();
            $avgScore = round($studentAttempts->avg('score'), 2);
            
            // Timpa score dengan rata-rata
            $bestAttempt->score = $avgScore;
            return $bestAttempt;
        })
        // PERBAIKAN: Gunakan array untuk multiple sort criteria
        ->sortBy([
            ['score', 'desc'],
            ['duration_seconds', 'asc']
        ])
        ->values();

        return $this->assignRanking($this->filterBySearch($aggregated, $search));
    }

    /**
     * Terapkan competition ranking (1, 2, 2, 4).
     */
    private function assignRanking(Collection $items): Collection
    {
        $rank = 1;
        $prevScore = null;

        return $items->map(function ($item, $index) use (&$rank, &$prevScore) {
            $currentScore = (float) $item->score;

            // Jika skor berbeda dari sebelumnya, peringkat melompat ke urutan index + 1
            if ($index > 0 && $currentScore !== $prevScore) {
                $rank = $index + 1;
            }

            $item->rank = $rank;
            $prevScore = $currentScore;

            return $item;
        });
    }

    private function filterBySearch(Collection $items, ?string $search): Collection
    {
        if (empty($search)) {
            return $items;
        }

        return $items->filter(function ($item) use ($search) {
            return stripos($item->student->name, $search) !== false;
        })->values();
    }

    /**
     * Statistik ringkas dari leaderboard.
     */
    public function getStats(Collection $items): array
    {
        if ($items->isEmpty()) {
            return ['avg' => 0, 'highest' => 0, 'lowest' => 0, 'total' => 0];
        }

        return [
            'avg' => round($items->avg('score'), 2),
            'highest' => $items->max('score'),
            'lowest' => $items->min('score'),
            'total' => $items->count(),
        ];
    }

    /**
     * Sensor nama untuk tampilan siswa (misal: Andi Pratama -> Andi P.)
     */
    public function maskName(string $name): string
    {
        $parts = explode(' ', trim($name));
        if (count($parts) === 1) {
            return $parts[0];
        }
        $first = $parts[0];
        $lastInitial = mb_substr(end($parts), 0, 1);
        return "{$first} {$lastInitial}.";
    }
}