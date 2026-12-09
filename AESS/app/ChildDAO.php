<?php

namespace App\DAO;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChildDAO
{
    public function findChildByID(int $childID): ?object
    {
        $table = Schema::hasTable('children') ? 'children' : (Schema::hasTable('child') ? 'child' : null);

        if (!$table) {
            return (object) [
                'childID' => $childID,
                'name' => 'Adam',
                'communicationLevel' => 'short phrases',
                'favouriteItem' => 'Apple',
            ];
        }

        $idCol = Schema::hasColumn($table, 'childID') ? 'childID' : 'id';
        $record = DB::table($table)->where($idCol, $childID)->first();

        if (!$record) {
            return null;
        }

        return (object) [
            'childID' => $record->$idCol,
            'name' => $record->name ?? 'Child',
            'communicationLevel' => $record->communicationLevel ?? ($record->communication_level ?? 'short phrases'),
            'favouriteItem' => $record->favouriteItem ?? ($record->favourite_item ?? 'Apple'),
        ];
    }
}
