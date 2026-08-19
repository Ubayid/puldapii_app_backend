<?php

namespace App\Http\Services;

use App\Models\Hadits;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class HaditsService
{
    protected array $allowedTables = [
        'musnad_ahmad',
        'muwatho_malik',
        'shahih_bukhari',
        'shahih_muslim',
        'sunan_abu_daud',
        'sunan_ibnu_majah',
        'sunan_nasai',
        'sunan_tirmidzi',
    ];

    public function getAllowedTables(): array
    {
        return $this->allowedTables;
    }

    public function isValidTable(string $table): bool
    {
        return in_array($table, $this->allowedTables, true);
    }

    protected function query(string $table): Builder
    {
        if (!$this->isValidTable($table)) {
            abort(404, 'Kitab tidak ditemukan');
        }

        $model = new Hadits();
        $model->setTable($table);

        return $model->newQuery();
    }

    public function getList(string $table, int $limit = 20): Collection
    {
        return $this->query($table)
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function getPaginated(string $table, int $perPage = 20)
    {
        return $this->query($table)
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function getDetail(string $table, int $id)
    {
        return $this->query($table)
            ->findOrFail($id);
    }

    public function search(string $table, string $keyword, int $perPage = 20)
    {
        return $this->query($table)
            ->where(function ($q) use ($keyword) {
                $q->where('kitab', 'like', "%{$keyword}%")
                  ->orWhere('arab', 'like', "%{$keyword}%")
                  ->orWhere('terjemah', 'like', "%{$keyword}%");
            })
            ->orderBy('id')
            ->paginate($perPage);
    }
}