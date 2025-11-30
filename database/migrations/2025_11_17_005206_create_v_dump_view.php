<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE VIEW v_dump AS
            SELECT
                SC.id AS sc_id,
                SC.cluster AS cluster,
                SC.subcell AS subcell,
                SC.cellname AS cellname,
                SC.place AS place,
                WL.status AS status,
                WL.id AS wl_id,
                WL.`lead` AS lead_name,
                WL.slot AS slot,
                WL.grouplink AS grouplink
            FROM subcells SC
            JOIN walks WL ON SC.id = WL.subcell_id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_dump");
    }
};
