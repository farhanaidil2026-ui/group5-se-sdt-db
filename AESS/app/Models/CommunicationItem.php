<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationItem extends Model
{
    protected $table = 'communication_items';
    protected $primaryKey = 'itemID';

    protected $fillable = [
        'iconName',
        'category',
        'labelText',
        'is_negative_emotion',
    ];

    public function getDisplayLabel(string $level): string
    {
        if (strtolower(trim($level)) === 'non-verbal') {
            return '';
        }

        if (strtolower(trim($level)) === 'words') {
            $parts = explode(' ', $this->labelText);
            return ucfirst(end($parts));
        }

        return $this->labelText;
    }

    public function isNegativeEmotion(): bool
    {
        if ($this->category !== 'I feel') {
            return false;
        }

        $negativeKeywords = ['angry', 'sad', 'scared'];
        $lower = strtolower($this->labelText);

        foreach ($negativeKeywords as $word) {
            if (str_contains($lower, $word)) {
                return true;
            }
        }

        return (bool) $this->is_negative_emotion;
    }
}
