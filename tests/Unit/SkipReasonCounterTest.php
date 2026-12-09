<?php

namespace Tests\Unit;

use App\Support\SkipReasonCounter;
use PHPUnit\Framework\TestCase;

class SkipReasonCounterTest extends TestCase
{
    public function test_it_counts_reasons_and_orders_them_by_frequency(): void
    {
        $counter = new SkipReasonCounter();
        $callback = $counter->callback();

        $callback('editorial_filter', ['title' => 'a']);
        $callback('publication_older_than_60_days', []);
        $callback('editorial_filter');
        $callback('editorial_filter', []);
        $callback('publication_older_than_60_days', []);
        $callback('missing_required_field', []);

        $this->assertSame(6, $counter->total());
        $this->assertSame(
            [
                ['editorial_filter', 3],
                ['publication_older_than_60_days', 2],
                ['missing_required_field', 1],
            ],
            $counter->rows()
        );
        $this->assertSame(
            ['editorial_filter' => 3, 'publication_older_than_60_days' => 2, 'missing_required_field' => 1],
            $counter->toArray()
        );
    }

    public function test_it_is_empty_when_nothing_was_skipped(): void
    {
        $counter = new SkipReasonCounter();

        $this->assertSame(0, $counter->total());
        $this->assertSame([], $counter->rows());
    }

    public function test_it_keeps_a_few_sample_titles_per_reason(): void
    {
        $counter = new SkipReasonCounter();
        $callback = $counter->callback();

        foreach (range(1, 8) as $n) {
            $callback('editorial_filter:seniority_in_title', ['title' => "Dev $n"]);
        }

        $this->assertSame(8, $counter->total());
        $this->assertSame(['Dev 1', 'Dev 2', 'Dev 3', 'Dev 4', 'Dev 5'], $counter->samples()['editorial_filter:seniority_in_title']);
    }
}
