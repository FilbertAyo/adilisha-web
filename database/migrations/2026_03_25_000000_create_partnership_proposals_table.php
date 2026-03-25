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
        Schema::create('partnership_proposals', function (Blueprint $table) {
            $table->id();

            // Personal information
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('alternate_phone')->nullable();

            // Organization information
            $table->string('organization_name');
            $table->string('position_title');
            $table->string('organization_type');
            $table->string('organization_website')->nullable();

            // Address information
            $table->string('street_address');
            $table->string('city');
            $table->string('region_state');
            $table->string('postal_code')->nullable();
            $table->string('country');

            // Partnership details
            $table->string('partnership_area');
            $table->string('partnership_duration');
            $table->string('estimated_budget_value')->nullable();
            $table->string('target_geographic_area')->nullable();

            // Additional information
            $table->string('heard_about_us');
            $table->string('preferred_contact_method');
            $table->longText('proposal_message');
            $table->longText('additional_comments')->nullable();

            // Uploaded document metadata
            $table->string('proposal_document_path')->nullable();
            $table->string('proposal_document_original_name')->nullable();
            $table->string('proposal_document_mime')->nullable();
            $table->unsignedBigInteger('proposal_document_size')->nullable();

            // Processing fields
            $table->boolean('consent_given')->default(false);
            $table->timestamp('consent_at')->nullable();
            $table->string('status')->default('submitted');
            $table->timestamp('reviewed_at')->nullable();
            $table->longText('internal_notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('email');
            $table->index('organization_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partnership_proposals');
    }
};
