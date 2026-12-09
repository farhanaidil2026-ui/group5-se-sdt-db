<?php

namespace App\DAO;

use App\Models\CommunicationItem;
use App\Models\VoiceClip;
use App\Models\CommunicationLog;
use Illuminate\Support\Collection;

class CommunicationDAO
{
    public function findItemsByCategory(string $category): Collection
    {
        return CommunicationItem::where('category', $category)
            ->orderBy('itemID', 'asc')
            ->limit(6)
            ->get();
    }

    public function findItemsByID(int $itemID): ?CommunicationItem
    {
        return CommunicationItem::find($itemID);
    }

    public function findVoiceClipByItem(int $childID, int $itemID): ?VoiceClip
    {
        return VoiceClip::where('childID', $childID)
            ->where('itemID', $itemID)
            ->latest('clipID')
            ->first();
    }

    public function insertLog(int $childID, int $itemID): bool
    {
        $log = CommunicationLog::create([
            'childID' => $childID,
            'itemID' => $itemID,
            'timestamp' => now(),
        ]);

        return (bool) $log;
    }
}
