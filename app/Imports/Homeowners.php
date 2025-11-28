<?php

namespace App\Imports;

use App\Models\Homeowner;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithProgressBar;

class Homeowners implements ToModel, WithProgressBar, WithHeadingRow
{
    use Importable;

    public function model(array $row): void
    {
        $namesSplit = collect(explode(' ', $row['homeowner']));

        if ($namesSplit->contains('&') || $namesSplit->contains('and')) {
            $this->processMultipleHomeowners($namesSplit);
        } else {
            $this->processSingleHomeowner($namesSplit);
        }
    }

    private function processSingleHomeowner($namesSplit): void
    {
        $homeowner = [
            'title' => $this->formatTitle($namesSplit->first()),
            'initial' => null,
            'first_name' => null,
            'last_name' => null,
        ];

        $secondWord = str_replace('.', '', $namesSplit->get(1));
        if (strlen($secondWord) == 1) {
            $homeowner['initial'] = $secondWord;
        } else {
            $homeowner['first_name'] = $secondWord;
        }

        $homeowner['last_name'] = $namesSplit->last();

        $this->saveHomeowner($homeowner);
    }

    private function processMultipleHomeowners(Collection $namesSplit): void
    {
        $homeowner1 = [
            'title' => $this->formatTitle($namesSplit->first()),
            'initial' => null,
            'first_name' => null,
            'last_name' => null,
        ];

        $homeowner2 = [
            'title' => null,
            'initial' => null,
            'first_name' => null,
            'last_name' => null,
        ];

        if (in_array($namesSplit->get(1), ['and', '&'])) {
            $homeowner2['title'] = $this->formatTitle($namesSplit->get(2));
            if ($namesSplit->count() == 5) {
                $homeowner1['first_name'] = $namesSplit->get(3);
            }
            $homeowner1['last_name'] = $homeowner2['last_name'] = $namesSplit->last();

        } else {
            $first = $namesSplit->slice(0, $namesSplit->search('and'));
            $second = $namesSplit->slice($namesSplit->search('and') + 1)->values();

            $homeowner1['first_name'] = $first->get(1);
            $homeowner1['last_name'] = $first->get(2);

            $homeowner2['title'] = $this->formatTitle($second->get(0));
            $homeowner2['first_name'] = $second->get(1);
            $homeowner2['last_name'] = $second->get(2);

        }

        $this->saveHomeowner($homeowner1);
        $this->saveHomeowner($homeowner2);
    }

    private function formatTitle($title): string
    {
        return ucfirst(str_replace(['mister'], ['mr'], strtolower($title)));
    }

    private function saveHomeowner(array $data): void
    {
        Homeowner::create($data);
    }
}
