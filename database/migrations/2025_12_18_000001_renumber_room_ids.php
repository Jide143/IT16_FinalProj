<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            // Get all rooms ordered by ID
            $rooms = DB::table('rooms')->orderBy('id')->get();

            if ($rooms->isNotEmpty()) {
                $newId = 1;
                $idMapping = [];

                // Create mapping of old ID to new ID
                foreach ($rooms as $room) {
                    $idMapping[$room->id] = $newId;
                    $newId++;
                }

                // Update rooms with new sequential IDs
                foreach ($idMapping as $oldId => $newId) {
                    DB::table('rooms')
                        ->where('id', $oldId)
                        ->update(['id' => $newId]);
                }

                // Update reservations table
                foreach ($idMapping as $oldId => $newId) {
                    DB::table('reservations')
                        ->where('room_id', $oldId)
                        ->update(['room_id' => $newId]);
                }

                // Update maintenance_requests table
                foreach ($idMapping as $oldId => $newId) {
                    DB::table('maintenance_requests')
                        ->where('room_id', $oldId)
                        ->update(['room_id' => $newId]);
                }

                // Reset auto-increment to the next available ID
                $maxId = DB::table('rooms')->max('id');
                DB::statement('ALTER TABLE rooms AUTO_INCREMENT = ' . ($maxId + 1));
            }

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        } catch (\Exception $e) {
            // Re-enable foreign key checks even if there's an error
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            throw $e;
        }
    }

    public function down(): void
    {
        // Rollback is not safe for this operation as we cannot determine
        // the original ID numbers. This is a data normalization operation.
        throw new \Exception('Cannot rollback room ID renumbering. This is irreversible.');
    }
};
