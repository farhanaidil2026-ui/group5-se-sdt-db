<?php

namespace App\Http\Controllers;

use App\DAO\ChildDAO;
use App\DAO\CommunicationDAO;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CommunicationController extends Controller
{
    protected ChildDAO $childDAO;
    protected CommunicationDAO $communicationDAO;

    public function __construct(ChildDAO $childDAO, CommunicationDAO $communicationDAO)
    {
        $this->childDAO = $childDAO;
        $this->communicationDAO = $communicationDAO;
    }

    public function loadBoard(Request $request, ?int $childID = null): View
    {
        $resolvedChildID = $childID
            ?? $request->query('child_id')
            ?? session('selected_child_id', 1);

        session(['selected_child_id' => $resolvedChildID]);

        $child = $this->childDAO->findChildByID((int) $resolvedChildID);

        if (!$child) {
            return view('communication.hub', [
                'error' => 'Child profile could not be loaded.',
                'childID' => $resolvedChildID,
                'favouriteItem' => 'Apple',
                'communicationLevel' => 'short phrases',
                'childName' => 'Child',
            ]);
        }

        return view('communication.hub', [
            'error' => null,
            'childID' => $child->childID,
            'favouriteItem' => $child->favouriteItem ?: 'Apple',
            'communicationLevel' => $child->communicationLevel ?: 'short phrases',
            'childName' => $child->name,
        ]);
    }

    public function getCategoryItems(Request $request, string $category): View
    {
        $normalizedCategory = strtolower($category) === 'feel' || $category === 'I feel'
            ? 'I feel'
            : 'I want';

        $childID = (int) ($request->query('child_id') ?? session('selected_child_id', 1));
        $child = $this->childDAO->findChildByID($childID);

        $level = $child ? $child->communicationLevel : 'short phrases';
        $rawItems = $this->communicationDAO->findItemsByCategory($normalizedCategory);

        $items = $rawItems->map(function ($item) use ($level) {
            return [
                'itemID' => $item->itemID,
                'iconName' => $item->iconName,
                'category' => $item->category,
                'displayLabel' => $item->getDisplayLabel($level),
                'speechText' => $item->labelText,
                'isNegative' => $item->isNegativeEmotion(),
            ];
        });

        return view('communication.submenu', [
            'childID' => $childID,
            'category' => $normalizedCategory,
            'communicationLevel' => $level,
            'items' => $items,
        ]);
    }

    public function requestAudio(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'childID' => 'required|integer',
            'itemID' => 'required|integer',
        ]);

        $childID = (int) $validated['childID'];
        $itemID = (int) $validated['itemID'];

        $item = $this->communicationDAO->findItemsByID($itemID);

        if (!$item) {
            return response()->json(['error' => 'Communication item not found.'], 404);
        }

        $voiceClip = $this->communicationDAO->findVoiceClipByItem($childID, $itemID);

        if ($voiceClip && !empty($voiceClip->audioPath)) {
            $audioSource = asset($voiceClip->audioPath);
            $playbackMode = 'Recorded';
        } else {
            $audioSource = $item->labelText;
            $playbackMode = 'TTS';
        }

        $breathingFlag = $item->isNegativeEmotion();

        $this->communicationDAO->insertLog($childID, $itemID);

        return response()->json([
            'audioSource' => $audioSource,
            'playbackMode' => $playbackMode,
            'breathingFlag' => $breathingFlag,
            'labelText' => $item->labelText,
        ]);
    }
}
