<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        
        // Update model_has_permissions table
        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($columnNames) {
            $table->dropIndex('model_has_permissions_model_id_model_type_index');
            $table->string($columnNames['model_morph_key'], 36)->change();
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');
        });
        
        // Update model_has_roles table
        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($columnNames) {
            $table->dropIndex('model_has_roles_model_id_model_type_index');
            $table->string($columnNames['model_morph_key'], 36)->change();
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        
        // Revert model_has_permissions table
        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($columnNames) {
            $table->dropIndex('model_has_permissions_model_id_model_type_index');
            $table->dropForeign([$columnNames['model_morph_key']]);
            
            $table->unsignedBigInteger($columnNames['model_morph_key'])->change();
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');
        });
        
        // Revert model_has_roles table
        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($columnNames) {
            $table->dropIndex('model_has_roles_model_id_model_type_index');
            $table->dropForeign([$columnNames['model_morph_key']]);
            
            $table->unsignedBigInteger($columnNames['model_morph_key'])->change();
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');
        });
    }
};
