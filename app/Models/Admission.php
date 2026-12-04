<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    public const DEPT_HIFZ = 'hifz';

    public const DEPT_DARS_NIZAMI = 'dars_nizami';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'father_name',
        'date_of_birth',
        'cnic',
        'phone',
        'address',
        'education',
        'department',
        'class_requested',
        'photo',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public static function departments(): array
    {
        return [
            self::DEPT_HIFZ => 'حفظ القرآن',
            self::DEPT_DARS_NIZAMI => 'درس نظامی',
        ];
    }

    /**
     * Dars-e-Nizami classes. Flip 'active' to open admission for a darja.
     *
     * @return array<string, array{label: string, active: bool}>
     */
    public static function darjat(): array
    {
        return [
            'awwal' => ['label' => 'درجہ اولیٰ', 'active' => true],
            'sania' => ['label' => 'درجہ ثانیہ', 'active' => false],
            'salisa' => ['label' => 'درجہ ثالثہ', 'active' => false],
            'rabia' => ['label' => 'درجہ رابعہ', 'active' => false],
            'khamisa' => ['label' => 'درجہ خامسہ', 'active' => false],
            'sadisa' => ['label' => 'درجہ سادسہ', 'active' => false],
            'sabia' => ['label' => 'درجہ سابعہ', 'active' => false],
            'samina' => ['label' => 'درجہ ثامنہ', 'active' => false],
        ];
    }

    /** @return list<string> */
    public static function activeDarjat(): array
    {
        return array_keys(array_filter(self::darjat(), fn (array $d) => $d['active']));
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function departmentLabel(): string
    {
        return self::departments()[$this->department] ?? (string) $this->department;
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }
}
