<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMarqueColumnInProduitsTable extends Migration
{
    public function up()
    {
        Schema::table('produits', function (Blueprint $table) {
            // Renommer la colonne existante 'marque' en 'marque_id'
            $table->renameColumn('marque', 'marque_id');
        });

        Schema::table('produits', function (Blueprint $table) {
            // S'assurer que le type est correct et ajouter la contrainte
            $table->unsignedBigInteger('marque_id')->change();

            $table->foreign('marque_id')
                  ->references('id')
                  ->on('marques')
                  ->onDelete('cascade'); // supprime les produits si la marque est supprimée
        });
    }

    public function down()
    {
        Schema::table('produits', function (Blueprint $table) {
            // Supprimer la contrainte
            $table->dropForeign(['marque_id']);

            // Revenir au nom original
            $table->renameColumn('marque_id', 'marque');
        });
    }
}
