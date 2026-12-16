<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bk extends Model
{
    use HasFactory;

    protected $table = 'bks';
    protected $fillable = ['kode', 'nama', 'kelas', 'sandi'];

    /**
     * Return assigned classes as a clean array of class names.
     */
    public function getKelasListAttribute(): array
    {
        if (empty($this->kelas)) {
            return [];
        }

        $parts = preg_split('/[;,|]+/', (string) $this->kelas);
        return array_values(array_filter(array_map('trim', $parts), fn ($v) => $v !== ''));
    }
}
